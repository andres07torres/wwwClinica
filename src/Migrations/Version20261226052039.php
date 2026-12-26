<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226052039 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE prescription (id INT AUTO_INCREMENT NOT NULL, prescription_code VARCHAR(24) NOT NULL, doctor_name VARCHAR(120) NOT NULL, medication VARCHAR(160) NOT NULL, dosage VARCHAR(80) NOT NULL, frequency VARCHAR(80) NOT NULL, duration_days INT NOT NULL, instructions LONGTEXT DEFAULT NULL, validation_status VARCHAR(25) NOT NULL, validation_notes VARCHAR(255) DEFAULT NULL, validated_by VARCHAR(120) DEFAULT NULL, validated_at DATETIME DEFAULT NULL, prescribed_at DATETIME NOT NULL, patient_id INT NOT NULL, renewed_from_id INT DEFAULT NULL, INDEX IDX_1FBFB8D96B899279 (patient_id), INDEX IDX_1FBFB8D9BD6FFB9B (renewed_from_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE prescription ADD CONSTRAINT FK_1FBFB8D96B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE prescription ADD CONSTRAINT FK_1FBFB8D9BD6FFB9B FOREIGN KEY (renewed_from_id) REFERENCES prescription (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE prescription DROP FOREIGN KEY FK_1FBFB8D96B899279');
        $this->addSql('ALTER TABLE prescription DROP FOREIGN KEY FK_1FBFB8D9BD6FFB9B');
        $this->addSql('DROP TABLE prescription');
    }
}
