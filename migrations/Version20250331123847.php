<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250331123847 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX uniq_22d1fe1359d8a214');
        $this->addSql('ALTER TABLE recipe_ingredient ALTER recipe_id DROP NOT NULL');
        $this->addSql('CREATE INDEX IDX_22D1FE1359D8A214 ON recipe_ingredient (recipe_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP INDEX IDX_22D1FE1359D8A214');
        $this->addSql('ALTER TABLE recipe_ingredient ALTER recipe_id SET NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX uniq_22d1fe1359d8a214 ON recipe_ingredient (recipe_id)');
    }
}
