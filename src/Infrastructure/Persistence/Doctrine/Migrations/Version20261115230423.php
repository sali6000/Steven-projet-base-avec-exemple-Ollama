<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261115230423 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Change chat message content to an unrestricted text column.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE chat_message ALTER content TYPE TEXT');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE chat_message ALTER content TYPE VARCHAR(1000)');
    }
}
