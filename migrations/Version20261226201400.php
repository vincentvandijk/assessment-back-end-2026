<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261226201400 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Record rides and the amount committed against each decision.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE decision
            ADD committed_budget INT DEFAULT 0 NOT NULL AFTER budget,
            ADD CONSTRAINT CHK_DECISION_COMMITTED CHECK (committed_budget BETWEEN 0 AND budget)');

        $this->addSql('CREATE TABLE ride (
            id CHAR(36) NOT NULL,
            taxi_company_id CHAR(36) NOT NULL,
            decision_id CHAR(36) NOT NULL,
            amount INT NOT NULL CHECK (amount > 0),
            status VARCHAR(16) NOT NULL,
            booked_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            INDEX IDX_9B3D7CD0807A7045 (taxi_company_id),
            INDEX IDX_9B3D7CD0BDEE7539 (decision_id),
            CONSTRAINT FK_RIDE_TAXI_COMPANY FOREIGN KEY (taxi_company_id) REFERENCES taxi_company (id),
            CONSTRAINT FK_RIDE_DECISION FOREIGN KEY (decision_id) REFERENCES decision (id)
        ) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE ride');
        $this->addSql('ALTER TABLE decision DROP CHECK CHK_DECISION_COMMITTED, DROP COLUMN committed_budget');
    }
}
