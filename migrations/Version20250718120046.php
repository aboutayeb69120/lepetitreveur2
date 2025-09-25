<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250718120046 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE activities DROP FOREIGN KEY FK_B5F1AFE53256915B
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_B5F1AFE53256915B ON activities
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE activities CHANGE relation_id user_id INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE activities ADD CONSTRAINT FK_B5F1AFE5A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B5F1AFE5A76ED395 ON activities (user_id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE activities DROP FOREIGN KEY FK_B5F1AFE5A76ED395
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B5F1AFE5A76ED395 ON activities
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE activities CHANGE user_id relation_id INT DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE activities ADD CONSTRAINT FK_B5F1AFE53256915B FOREIGN KEY (relation_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_B5F1AFE53256915B ON activities (relation_id)
        SQL);
    }
}
