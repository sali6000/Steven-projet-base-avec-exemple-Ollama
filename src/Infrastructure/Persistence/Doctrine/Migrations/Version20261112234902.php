<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261112234902 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE chat_message ADD conversation_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE chat_message ADD agent_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE chat_message ADD CONSTRAINT FK_FAB3FC169AC0396 FOREIGN KEY (conversation_id) REFERENCES chat_conversation (id)');
        $this->addSql('ALTER TABLE chat_message ADD CONSTRAINT FK_FAB3FC163414710B FOREIGN KEY (agent_id) REFERENCES agent (id)');
        $this->addSql('CREATE INDEX IDX_FAB3FC169AC0396 ON chat_message (conversation_id)');
        $this->addSql('CREATE INDEX IDX_FAB3FC163414710B ON chat_message (agent_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE chat_message DROP CONSTRAINT FK_FAB3FC169AC0396');
        $this->addSql('ALTER TABLE chat_message DROP CONSTRAINT FK_FAB3FC163414710B');
        $this->addSql('DROP INDEX IDX_FAB3FC169AC0396');
        $this->addSql('DROP INDEX IDX_FAB3FC163414710B');
        $this->addSql('ALTER TABLE chat_message DROP conversation_id');
        $this->addSql('ALTER TABLE chat_message DROP agent_id');
    }
}
