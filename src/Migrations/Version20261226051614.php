<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226051614 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE clinical_anamnesis (id INT AUTO_INCREMENT NOT NULL, doctor_name VARCHAR(120) NOT NULL, chief_complaint VARCHAR(180) NOT NULL, current_illness LONGTEXT NOT NULL, systems_review LONGTEXT DEFAULT NULL, recorded_at DATETIME NOT NULL, is_signed TINYINT DEFAULT 0 NOT NULL, signed_by VARCHAR(120) DEFAULT NULL, signed_at DATETIME DEFAULT NULL, patient_id INT NOT NULL, INDEX IDX_E1E4908C6B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE clinical_attachment (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(140) NOT NULL, category VARCHAR(40) NOT NULL, file_path VARCHAR(255) DEFAULT NULL, notes VARCHAR(255) DEFAULT NULL, uploaded_at DATETIME NOT NULL, patient_id INT NOT NULL, INDEX IDX_A92E8E5C6B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE clinical_diagnosis (id INT AUTO_INCREMENT NOT NULL, code_system VARCHAR(15) NOT NULL, code VARCHAR(20) NOT NULL, description VARCHAR(200) NOT NULL, diagnosis_type VARCHAR(25) NOT NULL, is_primary TINYINT DEFAULT 1 NOT NULL, recorded_at DATETIME NOT NULL, patient_id INT NOT NULL, INDEX IDX_6F901FD86B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE clinical_history_item (id INT AUTO_INCREMENT NOT NULL, category VARCHAR(40) NOT NULL, title VARCHAR(140) NOT NULL, details LONGTEXT DEFAULT NULL, recorded_at DATETIME NOT NULL, patient_id INT NOT NULL, INDEX IDX_F01E246F6B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE clinical_template (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(120) NOT NULL, specialty VARCHAR(80) NOT NULL, category VARCHAR(40) NOT NULL, content LONGTEXT NOT NULL, is_active TINYINT DEFAULT 1 NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE patient_allergy (id INT AUTO_INCREMENT NOT NULL, alert_type VARCHAR(30) NOT NULL, allergen VARCHAR(120) NOT NULL, reaction VARCHAR(180) DEFAULT NULL, severity VARCHAR(20) NOT NULL, is_active TINYINT DEFAULT 1 NOT NULL, recorded_at DATETIME NOT NULL, patient_id INT NOT NULL, INDEX IDX_96D2175E6B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE soap_note (id INT AUTO_INCREMENT NOT NULL, doctor_name VARCHAR(120) NOT NULL, subjective LONGTEXT NOT NULL, objective LONGTEXT NOT NULL, assessment LONGTEXT NOT NULL, plan LONGTEXT NOT NULL, recorded_at DATETIME NOT NULL, is_signed TINYINT DEFAULT 0 NOT NULL, signed_by VARCHAR(120) DEFAULT NULL, signed_at DATETIME DEFAULT NULL, patient_id INT NOT NULL, INDEX IDX_54B56E2B6B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE clinical_anamnesis ADD CONSTRAINT FK_E1E4908C6B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE clinical_attachment ADD CONSTRAINT FK_A92E8E5C6B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE clinical_diagnosis ADD CONSTRAINT FK_6F901FD86B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE clinical_history_item ADD CONSTRAINT FK_F01E246F6B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE patient_allergy ADD CONSTRAINT FK_96D2175E6B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE soap_note ADD CONSTRAINT FK_54B56E2B6B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE clinical_anamnesis DROP FOREIGN KEY FK_E1E4908C6B899279');
        $this->addSql('ALTER TABLE clinical_attachment DROP FOREIGN KEY FK_A92E8E5C6B899279');
        $this->addSql('ALTER TABLE clinical_diagnosis DROP FOREIGN KEY FK_6F901FD86B899279');
        $this->addSql('ALTER TABLE clinical_history_item DROP FOREIGN KEY FK_F01E246F6B899279');
        $this->addSql('ALTER TABLE patient_allergy DROP FOREIGN KEY FK_96D2175E6B899279');
        $this->addSql('ALTER TABLE soap_note DROP FOREIGN KEY FK_54B56E2B6B899279');
        $this->addSql('DROP TABLE clinical_anamnesis');
        $this->addSql('DROP TABLE clinical_attachment');
        $this->addSql('DROP TABLE clinical_diagnosis');
        $this->addSql('DROP TABLE clinical_history_item');
        $this->addSql('DROP TABLE clinical_template');
        $this->addSql('DROP TABLE patient_allergy');
        $this->addSql('DROP TABLE soap_note');
    }
}
