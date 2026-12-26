<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226222148 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE insurance_authorization (id INT AUTO_INCREMENT NOT NULL, auth_code VARCHAR(30) NOT NULL, procedure_name VARCHAR(180) NOT NULL, requested_amount DOUBLE PRECISION NOT NULL, approved_amount DOUBLE PRECISION NOT NULL, status VARCHAR(30) NOT NULL, requested_by VARCHAR(120) NOT NULL, requested_at DATETIME NOT NULL, patient_id INT NOT NULL, plan_id INT NOT NULL, UNIQUE INDEX UNIQ_8329206E5933D02C (auth_code), INDEX IDX_8329206E6B899279 (patient_id), INDEX IDX_8329206EE899029B (plan_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE insurance_eligibility (id INT AUTO_INCREMENT NOT NULL, policy_number VARCHAR(60) NOT NULL, status VARCHAR(30) NOT NULL, valid_until DATE DEFAULT NULL, verified_by VARCHAR(120) NOT NULL, verified_at DATETIME NOT NULL, patient_id INT NOT NULL, plan_id INT NOT NULL, INDEX IDX_266A680A6B899279 (patient_id), INDEX IDX_266A680AE899029B (plan_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE insurance_glosa (id INT AUTO_INCREMENT NOT NULL, glosa_code VARCHAR(30) NOT NULL, reason VARCHAR(200) NOT NULL, objected_amount DOUBLE PRECISION NOT NULL, accepted_amount DOUBLE PRECISION NOT NULL, status VARCHAR(30) NOT NULL, due_date DATE DEFAULT NULL, created_by VARCHAR(120) NOT NULL, created_at DATETIME NOT NULL, settlement_id INT NOT NULL, UNIQUE INDEX UNIQ_4E38D91E9117160F (glosa_code), INDEX IDX_4E38D91EC2B9C425 (settlement_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE insurance_plan (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(30) NOT NULL, insurer_name VARCHAR(140) NOT NULL, plan_name VARCHAR(140) NOT NULL, coverage_percent DOUBLE PRECISION NOT NULL, copay_fixed DOUBLE PRECISION NOT NULL, contact_phone VARCHAR(40) DEFAULT NULL, is_active TINYINT NOT NULL, UNIQUE INDEX UNIQ_37B14D477153098 (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE insurance_settlement (id INT AUTO_INCREMENT NOT NULL, settlement_code VARCHAR(30) NOT NULL, period_label VARCHAR(60) NOT NULL, claim_count INT NOT NULL, billed_amount DOUBLE PRECISION NOT NULL, approved_amount DOUBLE PRECISION NOT NULL, status VARCHAR(30) NOT NULL, created_by VARCHAR(120) NOT NULL, created_at DATETIME NOT NULL, plan_id INT NOT NULL, UNIQUE INDEX UNIQ_A6B6448E6A8232F9 (settlement_code), INDEX IDX_A6B6448EE899029B (plan_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE insurance_authorization ADD CONSTRAINT FK_8329206E6B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE insurance_authorization ADD CONSTRAINT FK_8329206EE899029B FOREIGN KEY (plan_id) REFERENCES insurance_plan (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE insurance_eligibility ADD CONSTRAINT FK_266A680A6B899279 FOREIGN KEY (patient_id) REFERENCES patient (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE insurance_eligibility ADD CONSTRAINT FK_266A680AE899029B FOREIGN KEY (plan_id) REFERENCES insurance_plan (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE insurance_glosa ADD CONSTRAINT FK_4E38D91EC2B9C425 FOREIGN KEY (settlement_id) REFERENCES insurance_settlement (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE insurance_settlement ADD CONSTRAINT FK_A6B6448EE899029B FOREIGN KEY (plan_id) REFERENCES insurance_plan (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE insurance_authorization DROP FOREIGN KEY FK_8329206E6B899279');
        $this->addSql('ALTER TABLE insurance_authorization DROP FOREIGN KEY FK_8329206EE899029B');
        $this->addSql('ALTER TABLE insurance_eligibility DROP FOREIGN KEY FK_266A680A6B899279');
        $this->addSql('ALTER TABLE insurance_eligibility DROP FOREIGN KEY FK_266A680AE899029B');
        $this->addSql('ALTER TABLE insurance_glosa DROP FOREIGN KEY FK_4E38D91EC2B9C425');
        $this->addSql('ALTER TABLE insurance_settlement DROP FOREIGN KEY FK_A6B6448EE899029B');
        $this->addSql('DROP TABLE insurance_authorization');
        $this->addSql('DROP TABLE insurance_eligibility');
        $this->addSql('DROP TABLE insurance_glosa');
        $this->addSql('DROP TABLE insurance_plan');
        $this->addSql('DROP TABLE insurance_settlement');
    }
}
