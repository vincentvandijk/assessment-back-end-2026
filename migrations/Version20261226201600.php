<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261226201600 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Allow zones without an assigned taxi company.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE zone MODIFY taxi_company_id CHAR(36) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->abortIf(
            (bool) $this->connection->fetchOne('SELECT 1 FROM zone WHERE taxi_company_id IS NULL LIMIT 1'),
            'Assign a taxi company to all zones before rolling back.'
        );

        $this->addSql('ALTER TABLE zone MODIFY taxi_company_id CHAR(36) NOT NULL');
    }
}
