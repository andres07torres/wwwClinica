<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226221703 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE billing_cash_close (id INT AUTO_INCREMENT NOT NULL, close_code VARCHAR(30) NOT NULL, shift VARCHAR(30) NOT NULL, opening_amount DOUBLE PRECISION NOT NULL, cash_total DOUBLE PRECISION NOT NULL, card_total DOUBLE PRECISION NOT NULL, transfer_total DOUBLE PRECISION NOT NULL, declared_amount DOUBLE PRECISION NOT NULL, closed_by VARCHAR(120) NOT NULL, notes LONGTEXT DEFAULT NULL, closed_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_AC58757936DF463 (close_code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE billing_credit_note (id INT AUTO_INCREMENT NOT NULL, credit_note_number VARCHAR(30) NOT NULL, reason VARCHAR(200) NOT NULL, amount DOUBLE PRECISION NOT NULL, status VARCHAR(30) NOT NULL, issued_by VARCHAR(120) NOT NULL, issued_at DATETIME NOT NULL, invoice_id INT NOT NULL, UNIQUE INDEX UNIQ_4FFB8194A268AEB0 (credit_note_number), INDEX IDX_4FFB81942989F1FD (invoice_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE billing_electronic_invoice (id INT AUTO_INCREMENT NOT NULL, invoice_number VARCHAR(40) NOT NULL, customer_name VARCHAR(160) NOT NULL, customer_document VARCHAR(30) NOT NULL, subtotal DOUBLE PRECISION NOT NULL, tax_amount DOUBLE PRECISION NOT NULL, total DOUBLE PRECISION NOT NULL, auth_status VARCHAR(30) NOT NULL, authorization_key VARCHAR(80) NOT NULL, issued_at DATETIME NOT NULL, patient_id INT NOT NULL, UNIQUE INDEX UNIQ_D5A3CCE12DA68207 (invoice_number), INDEX IDX_D5A3CCE16B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE billing_payment (id INT AUTO_INCREMENT NOT NULL, receipt_number VARCHAR(30) NOT NULL, concept VARCHAR(180) NOT NULL, total_amount DOUBLE PRECISION NOT NULL, copay_amount DOUBLE PRECISION NOT NULL, payment_method VARCHAR(60) NOT NULL, status VARCHAR(30) NOT NULL, cashier_name VARCHAR(120) NOT NULL, paid_at DATETIME NOT NULL, patient_id INT NOT NULL, UNIQUE INDEX UNIQ_6060FDAB0ADB74C (receipt_number), INDEX IDX_6060FDA6B899279 (patient_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE billing_payment_method (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, method_type VARCHAR(50) NOT NULL, commission_percent DOUBLE PRECISION NOT NULL, account_reference VARCHAR(120) DEFAULT NULL, is_active TINYINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE billing_tariff (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(40) NOT NULL, name VARCHAR(180) NOT NULL, category VARCHAR(60) NOT NULL, base_price DOUBLE PRECISION NOT NULL, tax_rate DOUBLE PRECISION NOT NULL, is_active TINYINT NOT NULL, UNIQUE INDEX UNIQ_D1BF032D77153098 (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE billing_credit_note ADD CONSTRAINT FK_4FFB81942989F1FD FOREIGN KEY (invoice_id) REFERENCES billing_electronic_invoice (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE billing_electronic_invoice ADD CONSTRAINT FK_D5A3CCE16B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE billing_payment ADD CONSTRAINT FK_6060FDA6B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE billing_credit_note DROP FOREIGN KEY FK_4FFB81942989F1FD');
        $this->addSql('ALTER TABLE billing_electronic_invoice DROP FOREIGN KEY FK_D5A3CCE16B899279');
        $this->addSql('ALTER TABLE billing_payment DROP FOREIGN KEY FK_6060FDA6B899279');
        $this->addSql('DROP TABLE billing_cash_close');
        $this->addSql('DROP TABLE billing_credit_note');
        $this->addSql('DROP TABLE billing_electronic_invoice');
        $this->addSql('DROP TABLE billing_payment');
        $this->addSql('DROP TABLE billing_payment_method');
        $this->addSql('DROP TABLE billing_tariff');
    }
}
