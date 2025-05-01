<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250331091026 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE recipe ADD type_id INT NOT NULL');
        $this->addSql('ALTER TABLE recipe ADD CONSTRAINT FK_DA88B137C54C8C93 FOREIGN KEY (type_id) REFERENCES type (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX IDX_DA88B137C54C8C93 ON recipe (type_id)');
        $this->addSql('ALTER TABLE type DROP CONSTRAINT fk_8cde572959d8a214');
        $this->addSql('DROP INDEX idx_8cde572959d8a214');
        $this->addSql('ALTER TABLE type DROP recipe_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE recipe DROP CONSTRAINT FK_DA88B137C54C8C93');
        $this->addSql('DROP INDEX IDX_DA88B137C54C8C93');
        $this->addSql('ALTER TABLE recipe DROP type_id');
        $this->addSql('ALTER TABLE type ADD recipe_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE type ADD CONSTRAINT fk_8cde572959d8a214 FOREIGN KEY (recipe_id) REFERENCES recipe (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX idx_8cde572959d8a214 ON type (recipe_id)');
    }
}
