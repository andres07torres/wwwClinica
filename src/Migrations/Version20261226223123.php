<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226223123 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE config_clinic_location (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(30) NOT NULL, name VARCHAR(120) NOT NULL, office_name VARCHAR(120) NOT NULL, address VARCHAR(200) DEFAULT NULL, phone VARCHAR(40) DEFAULT NULL, is_active TINYINT NOT NULL, UNIQUE INDEX UNIQ_C6CA5A577153098 (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE config_clinical_catalog (id INT AUTO_INCREMENT NOT NULL, catalog_type VARCHAR(50) NOT NULL, code VARCHAR(40) NOT NULL, name VARCHAR(180) NOT NULL, description VARCHAR(255) DEFAULT NULL, is_active TINYINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE config_doctor_profile (id INT AUTO_INCREMENT NOT NULL, full_name VARCHAR(140) NOT NULL, specialty VARCHAR(120) NOT NULL, license_number VARCHAR(60) NOT NULL, phone VARCHAR(40) DEFAULT NULL, email VARCHAR(140) DEFAULT NULL, is_active TINYINT NOT NULL, location_id INT DEFAULT NULL, INDEX IDX_D35566E964D218E (location_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE config_doctor_profile ADD CONSTRAINT FK_D35566E964D218E FOREIGN KEY (location_id) REFERENCES config_clinic_location (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE config_doctor_profile DROP FOREIGN KEY FK_D35566E964D218E');
        $this->addSql('DROP TABLE config_clinic_location');
        $this->addSql('DROP TABLE config_clinical_catalog');
        $this->addSql('DROP TABLE config_doctor_profile');
    }
}
