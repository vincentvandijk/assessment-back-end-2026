<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226225530 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE address (id CHAR(36) NOT NULL, street VARCHAR(255) NOT NULL, house_number INT NOT NULL, postal_code VARCHAR(255) NOT NULL, house_number_addition VARCHAR(255) DEFAULT NULL, zone_id CHAR(36) NOT NULL, INDEX IDX_D4E6F819F2C3FAB (zone_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE city (id CHAR(36) NOT NULL, name VARCHAR(255) NOT NULL, municipality_id CHAR(36) NOT NULL, INDEX IDX_2D5B0234AE6F181C (municipality_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE decision (id CHAR(36) NOT NULL, resident_id CHAR(36) NOT NULL, annual_budget INT NOT NULL, created_at DATETIME NOT NULL, expires_at DATETIME NOT NULL, stopped_at DATETIME DEFAULT NULL, INDEX IDX_84ACBE488012C5B0 (resident_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE decision_budget (id CHAR(36) NOT NULL, year INT NOT NULL, budget INT NOT NULL, committed_budget INT DEFAULT 0 NOT NULL, decision_id CHAR(36) NOT NULL, UNIQUE INDEX UNIQ_DECISION_BUDGET_YEAR (decision_id, year), INDEX IDX_A090A18BDEE7539 (decision_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE municipality (id CHAR(36) NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE resident (id CHAR(36) NOT NULL, address_id CHAR(36) NOT NULL, INDEX IDX_1D03DA06F5B7AF75 (address_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE ride (id CHAR(36) NOT NULL, taxi_company_id CHAR(36) NOT NULL, decision_budget_id CHAR(36) NOT NULL, status VARCHAR(16) NOT NULL, amount INT NOT NULL, booked_at DATETIME NOT NULL, INDEX IDX_9B3D7CD0807A7045 (taxi_company_id), INDEX IDX_9B3D7CD0F74767DC (decision_budget_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE taxi_company (id CHAR(36) NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE zone (id CHAR(36) NOT NULL, taxi_company_id CHAR(36) DEFAULT NULL, name VARCHAR(255) NOT NULL, city_id CHAR(36) NOT NULL, INDEX IDX_A0EBC0078BAC62AF (city_id), INDEX IDX_A0EBC007807A7045 (taxi_company_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE address ADD CONSTRAINT FK_D4E6F819F2C3FAB FOREIGN KEY (zone_id) REFERENCES zone (id)');
        $this->addSql('ALTER TABLE city ADD CONSTRAINT FK_2D5B0234AE6F181C FOREIGN KEY (municipality_id) REFERENCES municipality (id)');
        $this->addSql('ALTER TABLE decision ADD CONSTRAINT FK_84ACBE488012C5B0 FOREIGN KEY (resident_id) REFERENCES resident (id)');
        $this->addSql('ALTER TABLE decision_budget ADD CONSTRAINT FK_A090A18BDEE7539 FOREIGN KEY (decision_id) REFERENCES decision (id)');
        $this->addSql('ALTER TABLE resident ADD CONSTRAINT FK_1D03DA06F5B7AF75 FOREIGN KEY (address_id) REFERENCES address (id)');
        $this->addSql('ALTER TABLE ride ADD CONSTRAINT FK_RIDE_TAXI_COMPANY FOREIGN KEY (taxi_company_id) REFERENCES taxi_company (id)');
        $this->addSql('ALTER TABLE ride ADD CONSTRAINT FK_RIDE_DECISION_BUDGET FOREIGN KEY (decision_budget_id) REFERENCES decision_budget (id)');
        $this->addSql('ALTER TABLE zone ADD CONSTRAINT FK_A0EBC0078BAC62AF FOREIGN KEY (city_id) REFERENCES city (id)');
        $this->addSql('ALTER TABLE zone ADD CONSTRAINT FK_ZONE_TAXI_COMPANY FOREIGN KEY (taxi_company_id) REFERENCES taxi_company (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE address DROP FOREIGN KEY FK_D4E6F819F2C3FAB');
        $this->addSql('ALTER TABLE city DROP FOREIGN KEY FK_2D5B0234AE6F181C');
        $this->addSql('ALTER TABLE decision DROP FOREIGN KEY FK_84ACBE488012C5B0');
        $this->addSql('ALTER TABLE decision_budget DROP FOREIGN KEY FK_A090A18BDEE7539');
        $this->addSql('ALTER TABLE resident DROP FOREIGN KEY FK_1D03DA06F5B7AF75');
        $this->addSql('ALTER TABLE ride DROP FOREIGN KEY FK_RIDE_TAXI_COMPANY');
        $this->addSql('ALTER TABLE ride DROP FOREIGN KEY FK_RIDE_DECISION_BUDGET');
        $this->addSql('ALTER TABLE zone DROP FOREIGN KEY FK_A0EBC0078BAC62AF');
        $this->addSql('ALTER TABLE zone DROP FOREIGN KEY FK_ZONE_TAXI_COMPANY');
        $this->addSql('DROP TABLE address');
        $this->addSql('DROP TABLE city');
        $this->addSql('DROP TABLE decision');
        $this->addSql('DROP TABLE decision_budget');
        $this->addSql('DROP TABLE municipality');
        $this->addSql('DROP TABLE resident');
        $this->addSql('DROP TABLE ride');
        $this->addSql('DROP TABLE taxi_company');
        $this->addSql('DROP TABLE zone');
    }
}
