<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261115212431 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Use Doctrine-generated name for the conversation model index.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER INDEX idx_chat_conversation_model_id RENAME TO IDX_74654F687975B7E7');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER INDEX IDX_74654F687975B7E7 RENAME TO idx_chat_conversation_model_id');
    }
}
