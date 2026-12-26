<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261226201200 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Store addresses in city zones and link residents to shared addresses.';
    }

    public function up(Schema $schema): void
    {
        $this->requireEmptyResidents($schema);

        $this->addSql('CREATE TABLE zone (
            id CHAR(36) NOT NULL,
            city_id CHAR(36) NOT NULL,
            name VARCHAR(255) NOT NULL,
            PRIMARY KEY (id),
            INDEX IDX_A0EBC0078BAC62AF (city_id),
            CONSTRAINT FK_A0EBC0078BAC62AF FOREIGN KEY (city_id) REFERENCES city (id)
        ) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE address (
            id CHAR(36) NOT NULL,
            zone_id CHAR(36) NOT NULL,
            street VARCHAR(255) NOT NULL,
            house_number INT NOT NULL CHECK (house_number > 0),
            house_number_addition VARCHAR(255) DEFAULT NULL,
            postal_code VARCHAR(255) NOT NULL,
            PRIMARY KEY (id),
            INDEX IDX_D4E6F819F2C3FAB (zone_id),
            CONSTRAINT FK_D4E6F819F2C3FAB FOREIGN KEY (zone_id) REFERENCES zone (id)
        ) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('ALTER TABLE resident
            DROP FOREIGN KEY FK_1D03DA068BAC62AF,
            DROP INDEX IDX_1D03DA068BAC62AF,
            DROP COLUMN city_id,
            DROP COLUMN address,
            ADD address_id CHAR(36) NOT NULL AFTER id,
            ADD INDEX IDX_1D03DA06F5B7AF75 (address_id),
            ADD CONSTRAINT FK_1D03DA06F5B7AF75 FOREIGN KEY (address_id) REFERENCES address (id)');
    }

    public function down(Schema $schema): void
    {
        $this->requireEmptyResidents($schema);

        $this->addSql('ALTER TABLE resident
            DROP FOREIGN KEY FK_1D03DA06F5B7AF75,
            DROP INDEX IDX_1D03DA06F5B7AF75,
            DROP COLUMN address_id,
            ADD city_id CHAR(36) NOT NULL AFTER id,
            ADD address VARCHAR(255) NOT NULL,
            ADD INDEX IDX_1D03DA068BAC62AF (city_id),
            ADD CONSTRAINT FK_1D03DA068BAC62AF FOREIGN KEY (city_id) REFERENCES city (id)');
        $this->addSql('DROP TABLE address');
        $this->addSql('DROP TABLE zone');
    }

    private function requireEmptyResidents(Schema $schema): void
    {
        $this->abortIf(
            $schema->hasTable('resident') && (bool) $this->connection->fetchOne('SELECT 1 FROM resident LIMIT 1'),
            'Existing residents require an explicit mapping between free-text addresses and addresses in zones.'
        );
    }
}
