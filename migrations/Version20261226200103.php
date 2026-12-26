<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261226200103 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create municipalities and their cities.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE municipality (
            id CHAR(36) NOT NULL,
            name VARCHAR(255) NOT NULL,
            PRIMARY KEY (id)
        ) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE city (
            id CHAR(36) NOT NULL,
            municipality_id CHAR(36) NOT NULL,
            name VARCHAR(255) NOT NULL,
            PRIMARY KEY (id),
            INDEX IDX_2D5B0234AE6F181C (municipality_id),
            CONSTRAINT FK_2D5B0234AE6F181C FOREIGN KEY (municipality_id) REFERENCES municipality (id)
        ) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE city');
        $this->addSql('DROP TABLE municipality');
    }
}
