<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261116002756 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Allow longer prompts for personalities, instructions, contexts and jobs.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE context ALTER prompt TYPE TEXT');
        $this->addSql('ALTER TABLE instruction ALTER prompt TYPE TEXT');
        $this->addSql('ALTER TABLE job ALTER prompt TYPE TEXT');
        $this->addSql('ALTER TABLE personnality ALTER prompt TYPE TEXT');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE context ALTER prompt TYPE VARCHAR(1000)');
        $this->addSql('ALTER TABLE instruction ALTER prompt TYPE VARCHAR(1000)');
        $this->addSql('ALTER TABLE job ALTER prompt TYPE VARCHAR(1000)');
        $this->addSql('ALTER TABLE personnality ALTER prompt TYPE VARCHAR(1000)');
    }
}
