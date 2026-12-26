<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226231835 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE prescription ADD is_digitally_signed TINYINT DEFAULT 0 NOT NULL, ADD digital_signer_cn VARCHAR(160) DEFAULT NULL, ADD digital_signature_hash VARCHAR(128) DEFAULT NULL, ADD digitally_signed_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE prescription DROP is_digitally_signed, DROP digital_signer_cn, DROP digital_signature_hash, DROP digitally_signed_at');
    }
}
