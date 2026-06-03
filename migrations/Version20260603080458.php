<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260603080458 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE bar (id UUID NOT NULL, deny_reason TEXT DEFAULT NULL, cancel_sub BOOLEAN NOT NULL, baz VARCHAR(255) NOT NULL, foo_id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_76FF8CAA8E48560F ON bar (foo_id)');
        $this->addSql('CREATE TABLE foo (id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE bar ADD CONSTRAINT FK_76FF8CAA8E48560F FOREIGN KEY (foo_id) REFERENCES foo (id) ON DELETE CASCADE NOT DEFERRABLE');
        $this->addSql('INSERT INTO foo (id) VALUES (\'019e8c84-c033-778c-9f98-7b31cc20e76d\')');
        $this->addSql('INSERT INTO bar (id, deny_reason, cancel_sub, baz, foo_id) VALUES (\'019e8c84-c033-7907-9ea9-497ad75f7dd0\', null, false, \'Baz1\', \'019e8c84-c033-778c-9f98-7b31cc20e76d\')');
        $this->addSql('INSERT INTO bar (id, deny_reason, cancel_sub, baz, foo_id) VALUES (\'019e8c84-c033-734f-8767-1f09e5b45d38\', null, false, \'Baz2\', \'019e8c84-c033-778c-9f98-7b31cc20e76d\')');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE bar DROP CONSTRAINT FK_76FF8CAA8E48560F');
        $this->addSql('DROP TABLE bar');
        $this->addSql('DROP TABLE foo');
    }
}
