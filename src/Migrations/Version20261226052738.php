<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226052738 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE lab_order (id INT AUTO_INCREMENT NOT NULL, order_code VARCHAR(30) NOT NULL, category VARCHAR(60) NOT NULL, exam_name VARCHAR(180) NOT NULL, priority VARCHAR(30) NOT NULL, requested_by VARCHAR(120) NOT NULL, clinical_notes LONGTEXT DEFAULT NULL, status VARCHAR(30) NOT NULL, sample_code VARCHAR(40) DEFAULT NULL, sample_type VARCHAR(80) DEFAULT NULL, sample_collected_by VARCHAR(120) DEFAULT NULL, sample_collected_at DATETIME DEFAULT NULL, result_value VARCHAR(160) DEFAULT NULL, reference_range VARCHAR(120) DEFAULT NULL, result_summary LONGTEXT DEFAULT NULL, is_critical TINYINT NOT NULL, reported_by VARCHAR(120) DEFAULT NULL, reported_at DATETIME DEFAULT NULL, modality VARCHAR(20) DEFAULT NULL, study_uid VARCHAR(120) DEFAULT NULL, pacs_url VARCHAR(255) DEFAULT NULL, critical_acknowledged TINYINT NOT NULL, critical_acknowledged_by VARCHAR(120) DEFAULT NULL, critical_acknowledged_at DATETIME DEFAULT NULL, ordered_at DATETIME NOT NULL, patient_id INT NOT NULL, UNIQUE INDEX UNIQ_92E545503AE40A8F (order_code), INDEX IDX_92E545506B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE lab_order ADD CONSTRAINT FK_92E545506B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE lab_order DROP FOREIGN KEY FK_92E545506B899279');
        $this->addSql('DROP TABLE lab_order');
    }
}
