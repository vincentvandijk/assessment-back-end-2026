<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261226201000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Store decisions for residents.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE decision (
            id CHAR(36) NOT NULL,
            resident_id CHAR(36) NOT NULL,
            budget INT NOT NULL CHECK (budget > 0),
            created_at DATETIME NOT NULL,
            expires_at DATETIME NOT NULL,
            stopped_at DATETIME DEFAULT NULL,
            INDEX IDX_84ACBE488012C5B0 (resident_id),
            PRIMARY KEY (id),
            CONSTRAINT FK_84ACBE488012C5B0 FOREIGN KEY (resident_id) REFERENCES resident (id)
        ) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE decision');
    }
}
