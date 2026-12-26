<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261226201100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Replace resident town IDs with city UUIDs and enforce the city relationship.';
    }

    public function up(Schema $schema): void
    {
        $this->requireEmptyResidents($schema);

        $this->addSql('ALTER TABLE resident
            CHANGE town_id city_id CHAR(36) NOT NULL,
            ADD INDEX IDX_1D03DA068BAC62AF (city_id),
            ADD CONSTRAINT FK_1D03DA068BAC62AF FOREIGN KEY (city_id) REFERENCES city (id)');
    }

    public function down(Schema $schema): void
    {
        $this->requireEmptyResidents($schema);

        $this->addSql('ALTER TABLE resident
            DROP FOREIGN KEY FK_1D03DA068BAC62AF,
            DROP INDEX IDX_1D03DA068BAC62AF,
            CHANGE city_id town_id INT NOT NULL');
    }

    private function requireEmptyResidents(Schema $schema): void
    {
        $this->abortIf(
            $schema->hasTable('resident') && (bool) $this->connection->fetchOne('SELECT 1 FROM resident LIMIT 1'),
            'Existing residents require an explicit mapping between integer town IDs and city UUIDs.'
        );
    }
}
