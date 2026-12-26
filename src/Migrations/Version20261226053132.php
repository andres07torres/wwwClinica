<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226053132 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE nursing_clinical_scale (id INT AUTO_INCREMENT NOT NULL, scale_name VARCHAR(80) NOT NULL, score INT NOT NULL, interpretation VARCHAR(120) NOT NULL, observations LONGTEXT DEFAULT NULL, recorded_by VARCHAR(120) NOT NULL, recorded_at DATETIME NOT NULL, patient_id INT NOT NULL, INDEX IDX_75CBF8F36B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE nursing_evolution (id INT AUTO_INCREMENT NOT NULL, shift VARCHAR(30) NOT NULL, patient_condition VARCHAR(80) NOT NULL, interventions LONGTEXT NOT NULL, observations LONGTEXT DEFAULT NULL, recorded_by VARCHAR(120) NOT NULL, recorded_at DATETIME NOT NULL, patient_id INT NOT NULL, INDEX IDX_BB35C06A6B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE nursing_fluid_balance (id INT AUTO_INCREMENT NOT NULL, shift VARCHAR(30) NOT NULL, intake_oral_ml INT NOT NULL, intake_iv_ml INT NOT NULL, output_urine_ml INT NOT NULL, output_other_ml INT NOT NULL, notes LONGTEXT DEFAULT NULL, recorded_by VARCHAR(120) NOT NULL, recorded_at DATETIME NOT NULL, patient_id INT NOT NULL, INDEX IDX_4D65DF66B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE nursing_mar (id INT AUTO_INCREMENT NOT NULL, medication_name VARCHAR(180) NOT NULL, dose VARCHAR(80) NOT NULL, route VARCHAR(50) NOT NULL, status VARCHAR(30) NOT NULL, notes LONGTEXT DEFAULT NULL, administered_by VARCHAR(120) NOT NULL, administered_at DATETIME NOT NULL, patient_id INT NOT NULL, INDEX IDX_9381FE1E6B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE nursing_vital_sign (id INT AUTO_INCREMENT NOT NULL, triage_level VARCHAR(40) NOT NULL, temperature DOUBLE PRECISION NOT NULL, systolic_bp INT NOT NULL, diastolic_bp INT NOT NULL, heart_rate INT NOT NULL, respiratory_rate INT NOT NULL, spo2 INT NOT NULL, recorded_by VARCHAR(120) NOT NULL, recorded_at DATETIME NOT NULL, patient_id INT NOT NULL, INDEX IDX_5211D8E46B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE nursing_clinical_scale ADD CONSTRAINT FK_75CBF8F36B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE nursing_evolution ADD CONSTRAINT FK_BB35C06A6B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE nursing_fluid_balance ADD CONSTRAINT FK_4D65DF66B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE nursing_mar ADD CONSTRAINT FK_9381FE1E6B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE nursing_vital_sign ADD CONSTRAINT FK_5211D8E46B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE nursing_clinical_scale DROP FOREIGN KEY FK_75CBF8F36B899279');
        $this->addSql('ALTER TABLE nursing_evolution DROP FOREIGN KEY FK_BB35C06A6B899279');
        $this->addSql('ALTER TABLE nursing_fluid_balance DROP FOREIGN KEY FK_4D65DF66B899279');
        $this->addSql('ALTER TABLE nursing_mar DROP FOREIGN KEY FK_9381FE1E6B899279');
        $this->addSql('ALTER TABLE nursing_vital_sign DROP FOREIGN KEY FK_5211D8E46B899279');
        $this->addSql('DROP TABLE nursing_clinical_scale');
        $this->addSql('DROP TABLE nursing_evolution');
        $this->addSql('DROP TABLE nursing_fluid_balance');
        $this->addSql('DROP TABLE nursing_mar');
        $this->addSql('DROP TABLE nursing_vital_sign');
    }
}
