<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260525211641 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE Product ADD no_id INT NOT NULL');
        $this->addSql('ALTER TABLE Product ADD CONSTRAINT FK_1CF73D311A65C546 FOREIGN KEY (no_id) REFERENCES Category (id)');
        $this->addSql('CREATE INDEX IDX_1CF73D311A65C546 ON Product (no_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE Product DROP FOREIGN KEY FK_1CF73D311A65C546');
        $this->addSql('DROP INDEX IDX_1CF73D311A65C546 ON Product');
        $this->addSql('ALTER TABLE Product DROP no_id');
    }
}
