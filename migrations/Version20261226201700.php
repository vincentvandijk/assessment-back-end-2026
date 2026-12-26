<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;
use Symfony\Component\Uid\Uuid;

final class Version20261226201700 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Split decision budgets by calendar year and link each ride to its funding budget.';
    }

    public function up(Schema $schema): void
    {
        $this->abortIf(
            (bool) $this->connection->fetchOne(<<<'SQL'
                SELECT 1 FROM decision d
                WHERE d.committed_budget <> (
                    SELECT COALESCE(SUM(r.amount), 0) FROM ride r
                    WHERE r.decision_id = d.id AND r.status <> 'cancelled'
                ) LIMIT 1
                SQL),
            'Reconcile decision commitments with non-cancelled rides before splitting budgets by year.'
        );

        $this->addSql('CREATE TABLE decision_budget (
            id CHAR(36) NOT NULL,
            decision_id CHAR(36) NOT NULL,
            year INT NOT NULL,
            budget INT NOT NULL CHECK (budget > 0),
            committed_budget INT DEFAULT 0 NOT NULL,
            PRIMARY KEY (id),
            UNIQUE INDEX UNIQ_DECISION_BUDGET_YEAR (decision_id, year),
            CONSTRAINT FK_A090A18BDEE7539 FOREIGN KEY (decision_id) REFERENCES decision (id),
            CONSTRAINT CHK_ANNUAL_COMMITTED CHECK (committed_budget BETWEEN 0 AND budget)
        ) DEFAULT CHARACTER SET utf8mb4');

        // Cancelled rides still need a funding reference, but consume no allowance.
        $years = $this->connection->iterateAssociative(<<<'SQL'
            SELECT d.id, d.budget, YEAR(r.booked_at) AS booking_year,
                   SUM(CASE WHEN r.status = 'cancelled' THEN 0 ELSE r.amount END) AS committed
            FROM decision d JOIN ride r ON r.decision_id = d.id
            GROUP BY d.id, d.budget, YEAR(r.booked_at)
            SQL);
        foreach ($years as $year) {
            $this->addSql(
                'INSERT INTO decision_budget (id, decision_id, year, budget, committed_budget) VALUES (?, ?, ?, ?, ?)',
                [(string) Uuid::v7(), $year['id'], $year['booking_year'], $year['budget'], $year['committed']]
            );
        }

        $this->addSql('ALTER TABLE ride ADD decision_budget_id CHAR(36) DEFAULT NULL AFTER taxi_company_id');
        $this->addSql('UPDATE ride r JOIN decision_budget b
            ON b.decision_id = r.decision_id AND b.year = YEAR(r.booked_at)
            SET r.decision_budget_id = b.id');
        $this->addSql('ALTER TABLE ride
            MODIFY decision_budget_id CHAR(36) NOT NULL,
            ADD INDEX IDX_9B3D7CD0F74767DC (decision_budget_id),
            ADD CONSTRAINT FK_RIDE_DECISION_BUDGET FOREIGN KEY (decision_budget_id) REFERENCES decision_budget (id),
            DROP FOREIGN KEY FK_RIDE_DECISION, DROP COLUMN decision_id');
        $this->addSql('ALTER TABLE decision DROP CHECK CHK_DECISION_COMMITTED,
            DROP CHECK decision_chk_1, DROP COLUMN committed_budget');
        $this->addSql('ALTER TABLE decision RENAME COLUMN budget TO annual_budget');
        $this->addSql('ALTER TABLE decision ADD CONSTRAINT CHK_ANNUAL_BUDGET CHECK (annual_budget > 0)');
    }

    public function down(Schema $schema): void
    {
        $this->abortIf(
            (bool) $this->connection->fetchOne('SELECT 1 FROM decision_budget b JOIN decision d ON d.id = b.decision_id
                GROUP BY d.id, d.annual_budget HAVING SUM(b.committed_budget) > d.annual_budget LIMIT 1'),
            'The combined annual commitments exceed the previous single budget.'
        );

        $this->addSql('ALTER TABLE decision DROP CHECK CHK_ANNUAL_BUDGET');
        $this->addSql('ALTER TABLE decision RENAME COLUMN annual_budget TO budget');
        $this->addSql('ALTER TABLE decision ADD committed_budget INT DEFAULT 0 NOT NULL AFTER budget,
            ADD CONSTRAINT decision_chk_1 CHECK (budget > 0),
            ADD CONSTRAINT CHK_DECISION_COMMITTED CHECK (committed_budget BETWEEN 0 AND budget)');
        $this->addSql('UPDATE decision d SET committed_budget =
            (SELECT COALESCE(SUM(b.committed_budget), 0) FROM decision_budget b WHERE b.decision_id = d.id)');
        $this->addSql('ALTER TABLE ride ADD decision_id CHAR(36) DEFAULT NULL AFTER taxi_company_id');
        $this->addSql('UPDATE ride r JOIN decision_budget b ON b.id = r.decision_budget_id SET r.decision_id = b.decision_id');
        $this->addSql('ALTER TABLE ride
            MODIFY decision_id CHAR(36) NOT NULL,
            ADD INDEX IDX_9B3D7CD0BDEE7539 (decision_id),
            ADD CONSTRAINT FK_RIDE_DECISION FOREIGN KEY (decision_id) REFERENCES decision (id),
            DROP FOREIGN KEY FK_RIDE_DECISION_BUDGET, DROP COLUMN decision_budget_id');
        $this->addSql('DROP TABLE decision_budget');
    }
}
