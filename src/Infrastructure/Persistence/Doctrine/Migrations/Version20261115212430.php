<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261115212430 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Require a model for each chat conversation.';
    }

    public function up(Schema $schema): void
    {
        $conversationCount = (int) $this->connection->fetchOne('SELECT COUNT(*) FROM chat_conversation');
        $modelIds = $this->connection->fetchFirstColumn('SELECT id FROM model ORDER BY id');

        if ($conversationCount > 0 && count($modelIds) !== 1) {
            throw new \RuntimeException(
                'Existing conversations need an explicit model assignment before this migration can run.',
            );
        }

        $this->addSql('ALTER TABLE chat_conversation ADD model_id INT DEFAULT NULL');

        if ($conversationCount > 0) {
            $this->addSql(
                'UPDATE chat_conversation SET model_id = ?',
                [$modelIds[0]],
            );
        }

        $this->addSql('ALTER TABLE chat_conversation ALTER model_id SET NOT NULL');
        $this->addSql('CREATE INDEX idx_chat_conversation_model_id ON chat_conversation (model_id)');
        $this->addSql(
            'ALTER TABLE chat_conversation ADD CONSTRAINT fk_chat_conversation_model_id FOREIGN KEY (model_id) REFERENCES model (id) NOT DEFERRABLE INITIALLY IMMEDIATE',
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE chat_conversation DROP CONSTRAINT fk_chat_conversation_model_id');
        $this->addSql('DROP INDEX idx_chat_conversation_model_id');
        $this->addSql('ALTER TABLE chat_conversation DROP model_id');
    }
}
