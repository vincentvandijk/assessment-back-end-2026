<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261226201500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Require one responsible taxi company per zone.';
    }

    public function up(Schema $schema): void
    {
        $this->abortIf(
            $schema->hasTable('zone') && (bool) $this->connection->fetchOne('SELECT 1 FROM zone LIMIT 1'),
            'Existing zones need an explicit taxi company assignment before enforcing the foreign key.'
        );

        $this->addSql('ALTER TABLE zone
            ADD taxi_company_id CHAR(36) NOT NULL AFTER city_id,
            ADD INDEX IDX_A0EBC007807A7045 (taxi_company_id),
            ADD CONSTRAINT FK_ZONE_TAXI_COMPANY FOREIGN KEY (taxi_company_id) REFERENCES taxi_company (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE zone
            DROP FOREIGN KEY FK_ZONE_TAXI_COMPANY,
            DROP INDEX IDX_A0EBC007807A7045,
            DROP COLUMN taxi_company_id');
    }
}
