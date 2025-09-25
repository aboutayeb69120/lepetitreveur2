<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250703114404 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE child DROP FOREIGN KEY FK_22B354297A45358C
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_22B354297A45358C ON child
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE child DROP groupe_id
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE document ADD CONSTRAINT FK_D8698A763256915B FOREIGN KEY (relation_id) REFERENCES `user` (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user ADD roles JSON NOT NULL, ADD lastname VARCHAR(255) DEFAULT NULL, DROP birthday, DROP adress, DROP name, DROP role, DROP phonenumber, CHANGE password password VARCHAR(255) NOT NULL, CHANGE email email VARCHAR(180) NOT NULL, CHANGE firstname firstname VARCHAR(255) DEFAULT NULL
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE child ADD groupe_id INT NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE child ADD CONSTRAINT FK_22B354297A45358C FOREIGN KEY (groupe_id) REFERENCES groupe (id) ON UPDATE NO ACTION ON DELETE NO ACTION
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_22B354297A45358C ON child (groupe_id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE document DROP FOREIGN KEY FK_D8698A763256915B
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE `user` ADD birthday DATETIME NOT NULL, ADD adress VARCHAR(255) NOT NULL, ADD name VARCHAR(200) NOT NULL, ADD role VARCHAR(200) NOT NULL, ADD phonenumber VARCHAR(100) NOT NULL, DROP roles, DROP lastname, CHANGE email email VARCHAR(255) NOT NULL, CHANGE password password VARCHAR(200) NOT NULL, CHANGE firstname firstname VARCHAR(200) NOT NULL
        SQL);
    }
}
