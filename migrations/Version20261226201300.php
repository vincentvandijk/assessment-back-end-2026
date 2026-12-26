<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261226201300 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Store taxi companies.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE taxi_company (
            id CHAR(36) NOT NULL,
            name VARCHAR(255) NOT NULL,
            PRIMARY KEY (id)
        ) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE taxi_company');
    }
}
