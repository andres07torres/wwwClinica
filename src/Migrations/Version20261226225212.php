<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226225212 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE pharmacy_batch (id INT AUTO_INCREMENT NOT NULL, batch_number VARCHAR(60) NOT NULL, expiry_date DATE NOT NULL, quantity INT NOT NULL, supplier VARCHAR(140) DEFAULT NULL, received_at DATETIME NOT NULL, item_id INT NOT NULL, INDEX IDX_F1F93F88126F525E (item_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pharmacy_item (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(40) NOT NULL, name VARCHAR(180) NOT NULL, category VARCHAR(60) NOT NULL, presentation VARCHAR(120) NOT NULL, unit_price DOUBLE PRECISION NOT NULL, min_stock INT NOT NULL, current_stock INT NOT NULL, is_active TINYINT NOT NULL, UNIQUE INDEX UNIQ_5B3A521277153098 (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pharmacy_movement (id INT AUTO_INCREMENT NOT NULL, movement_type VARCHAR(40) NOT NULL, supplier_name VARCHAR(140) DEFAULT NULL, quantity INT NOT NULL, unit_cost DOUBLE PRECISION DEFAULT NULL, reference VARCHAR(80) DEFAULT NULL, performed_by VARCHAR(120) NOT NULL, created_at DATETIME NOT NULL, item_id INT NOT NULL, patient_id INT DEFAULT NULL, INDEX IDX_129BC4F0126F525E (item_id), INDEX IDX_129BC4F06B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE pharmacy_batch ADD CONSTRAINT FK_F1F93F88126F525E FOREIGN KEY (item_id) REFERENCES pharmacy_item (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE pharmacy_movement ADD CONSTRAINT FK_129BC4F0126F525E FOREIGN KEY (item_id) REFERENCES pharmacy_item (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE pharmacy_movement ADD CONSTRAINT FK_129BC4F06B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE pharmacy_batch DROP FOREIGN KEY FK_F1F93F88126F525E');
        $this->addSql('ALTER TABLE pharmacy_movement DROP FOREIGN KEY FK_129BC4F0126F525E');
        $this->addSql('ALTER TABLE pharmacy_movement DROP FOREIGN KEY FK_129BC4F06B899279');
        $this->addSql('DROP TABLE pharmacy_batch');
        $this->addSql('DROP TABLE pharmacy_item');
        $this->addSql('DROP TABLE pharmacy_movement');
    }
}
