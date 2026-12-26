<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226231504 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE notification_read (id INT AUTO_INCREMENT NOT NULL, notif_key VARCHAR(80) NOT NULL, read_at DATETIME NOT NULL, user_id INT NOT NULL, UNIQUE INDEX UNIQ_USER_NOTIF_KEY (user_id, notif_key), INDEX IDX_206B0A5DA76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE notification_read ADD CONSTRAINT FK_206B0A5DA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE notification_read DROP FOREIGN KEY FK_206B0A5DA76ED395');
        $this->addSql('DROP TABLE notification_read');
    }
}
