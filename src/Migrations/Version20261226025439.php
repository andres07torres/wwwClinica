<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226025439 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE patient (id INT AUTO_INCREMENT NOT NULL, nhc VARCHAR(24) DEFAULT NULL, document_type VARCHAR(20) NOT NULL, document_number VARCHAR(30) NOT NULL, first_name VARCHAR(80) NOT NULL, last_name VARCHAR(80) NOT NULL, birth_date DATE DEFAULT NULL, gender VARCHAR(20) NOT NULL, blood_type VARCHAR(10) DEFAULT NULL, phone VARCHAR(30) DEFAULT NULL, email VARCHAR(180) DEFAULT NULL, address VARCHAR(255) DEFAULT NULL, emergency_contact_name VARCHAR(120) DEFAULT NULL, emergency_contact_phone VARCHAR(30) DEFAULT NULL, is_active TINYINT DEFAULT 1 NOT NULL, created_at DATETIME NOT NULL, merged_into_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_PATIENT_NHC (nhc), INDEX IDX_1ADAD7EB285E57BA (merged_into_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE patient_consent (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(140) NOT NULL, consent_type VARCHAR(60) NOT NULL, signed_by VARCHAR(120) NOT NULL, signed_at DATETIME NOT NULL, status VARCHAR(20) NOT NULL, notes LONGTEXT DEFAULT NULL, patient_id INT NOT NULL, INDEX IDX_3E715DFB6B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE patient_insurance (id INT AUTO_INCREMENT NOT NULL, insurer_name VARCHAR(120) NOT NULL, plan_name VARCHAR(120) NOT NULL, policy_number VARCHAR(60) NOT NULL, coverage_percent INT NOT NULL, valid_until DATE DEFAULT NULL, is_primary TINYINT DEFAULT 1 NOT NULL, is_active TINYINT DEFAULT 1 NOT NULL, created_at DATETIME NOT NULL, patient_id INT NOT NULL, INDEX IDX_C2857D736B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE patient ADD CONSTRAINT FK_1ADAD7EB285E57BA FOREIGN KEY (merged_into_id) REFERENCES patient (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE patient_consent ADD CONSTRAINT FK_3E715DFB6B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE patient_insurance ADD CONSTRAINT FK_C2857D736B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE patient DROP FOREIGN KEY FK_1ADAD7EB285E57BA');
        $this->addSql('ALTER TABLE patient_consent DROP FOREIGN KEY FK_3E715DFB6B899279');
        $this->addSql('ALTER TABLE patient_insurance DROP FOREIGN KEY FK_C2857D736B899279');
        $this->addSql('DROP TABLE patient');
        $this->addSql('DROP TABLE patient_consent');
        $this->addSql('DROP TABLE patient_insurance');
    }
}
