<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226032946 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE appointment (id INT AUTO_INCREMENT NOT NULL, doctor_name VARCHAR(120) NOT NULL, specialty VARCHAR(80) NOT NULL, room VARCHAR(60) DEFAULT NULL, scheduled_at DATETIME NOT NULL, duration_minutes INT NOT NULL, status VARCHAR(30) NOT NULL, reason VARCHAR(255) DEFAULT NULL, checked_in_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, patient_id INT NOT NULL, INDEX IDX_FE38F8446B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE appointment_reminder (id INT AUTO_INCREMENT NOT NULL, channel VARCHAR(30) NOT NULL, scheduled_for DATETIME NOT NULL, status VARCHAR(30) NOT NULL, message VARCHAR(255) DEFAULT NULL, sent_at DATETIME DEFAULT NULL, appointment_id INT NOT NULL, INDEX IDX_7513C488E5B533F9 (appointment_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE schedule_block (id INT AUTO_INCREMENT NOT NULL, doctor_name VARCHAR(120) NOT NULL, specialty VARCHAR(80) NOT NULL, block_type VARCHAR(30) NOT NULL, block_date DATE NOT NULL, start_time VARCHAR(10) NOT NULL, end_time VARCHAR(10) NOT NULL, reason VARCHAR(255) DEFAULT NULL, is_active TINYINT DEFAULT 1 NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE waitlist_entry (id INT AUTO_INCREMENT NOT NULL, specialty VARCHAR(80) NOT NULL, preferred_doctor VARCHAR(120) DEFAULT NULL, priority VARCHAR(20) NOT NULL, preferred_date DATE DEFAULT NULL, notes VARCHAR(255) DEFAULT NULL, status VARCHAR(30) NOT NULL, created_at DATETIME NOT NULL, patient_id INT NOT NULL, INDEX IDX_674475746B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE appointment ADD CONSTRAINT FK_FE38F8446B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE appointment_reminder ADD CONSTRAINT FK_7513C488E5B533F9 FOREIGN KEY (appointment_id) REFERENCES appointment (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE waitlist_entry ADD CONSTRAINT FK_674475746B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE appointment DROP FOREIGN KEY FK_FE38F8446B899279');
        $this->addSql('ALTER TABLE appointment_reminder DROP FOREIGN KEY FK_7513C488E5B533F9');
        $this->addSql('ALTER TABLE waitlist_entry DROP FOREIGN KEY FK_674475746B899279');
        $this->addSql('DROP TABLE appointment');
        $this->addSql('DROP TABLE appointment_reminder');
        $this->addSql('DROP TABLE schedule_block');
        $this->addSql('DROP TABLE waitlist_entry');
    }
}
