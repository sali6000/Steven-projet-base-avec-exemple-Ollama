<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261112160351 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE agent_personnality (agent_id INT NOT NULL, personnality_id INT NOT NULL, PRIMARY KEY (agent_id, personnality_id))');
        $this->addSql('CREATE INDEX IDX_235020993414710B ON agent_personnality (agent_id)');
        $this->addSql('CREATE INDEX IDX_2350209934E7C3D2 ON agent_personnality (personnality_id)');
        $this->addSql('CREATE TABLE agent_context (agent_id INT NOT NULL, context_id INT NOT NULL, PRIMARY KEY (agent_id, context_id))');
        $this->addSql('CREATE INDEX IDX_300EE7D43414710B ON agent_context (agent_id)');
        $this->addSql('CREATE INDEX IDX_300EE7D46B00C1CF ON agent_context (context_id)');
        $this->addSql('CREATE TABLE agent_job (agent_id INT NOT NULL, job_id INT NOT NULL, PRIMARY KEY (agent_id, job_id))');
        $this->addSql('CREATE INDEX IDX_7EA45923414710B ON agent_job (agent_id)');
        $this->addSql('CREATE INDEX IDX_7EA4592BE04EA9 ON agent_job (job_id)');
        $this->addSql('CREATE TABLE agent_instruction (agent_id INT NOT NULL, instruction_id INT NOT NULL, PRIMARY KEY (agent_id, instruction_id))');
        $this->addSql('CREATE INDEX IDX_EB74BA163414710B ON agent_instruction (agent_id)');
        $this->addSql('CREATE INDEX IDX_EB74BA1662A10F76 ON agent_instruction (instruction_id)');
        $this->addSql('ALTER TABLE agent_personnality ADD CONSTRAINT FK_235020993414710B FOREIGN KEY (agent_id) REFERENCES agent (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE agent_personnality ADD CONSTRAINT FK_2350209934E7C3D2 FOREIGN KEY (personnality_id) REFERENCES personnality (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE agent_context ADD CONSTRAINT FK_300EE7D43414710B FOREIGN KEY (agent_id) REFERENCES agent (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE agent_context ADD CONSTRAINT FK_300EE7D46B00C1CF FOREIGN KEY (context_id) REFERENCES context (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE agent_job ADD CONSTRAINT FK_7EA45923414710B FOREIGN KEY (agent_id) REFERENCES agent (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE agent_job ADD CONSTRAINT FK_7EA4592BE04EA9 FOREIGN KEY (job_id) REFERENCES job (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE agent_instruction ADD CONSTRAINT FK_EB74BA163414710B FOREIGN KEY (agent_id) REFERENCES agent (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE agent_instruction ADD CONSTRAINT FK_EB74BA1662A10F76 FOREIGN KEY (instruction_id) REFERENCES instruction (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE agent ADD model_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE agent ADD CONSTRAINT FK_268B9C9D7975B7E7 FOREIGN KEY (model_id) REFERENCES model (id)');
        $this->addSql('CREATE INDEX IDX_268B9C9D7975B7E7 ON agent (model_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE agent_personnality DROP CONSTRAINT FK_235020993414710B');
        $this->addSql('ALTER TABLE agent_personnality DROP CONSTRAINT FK_2350209934E7C3D2');
        $this->addSql('ALTER TABLE agent_context DROP CONSTRAINT FK_300EE7D43414710B');
        $this->addSql('ALTER TABLE agent_context DROP CONSTRAINT FK_300EE7D46B00C1CF');
        $this->addSql('ALTER TABLE agent_job DROP CONSTRAINT FK_7EA45923414710B');
        $this->addSql('ALTER TABLE agent_job DROP CONSTRAINT FK_7EA4592BE04EA9');
        $this->addSql('ALTER TABLE agent_instruction DROP CONSTRAINT FK_EB74BA163414710B');
        $this->addSql('ALTER TABLE agent_instruction DROP CONSTRAINT FK_EB74BA1662A10F76');
        $this->addSql('DROP TABLE agent_personnality');
        $this->addSql('DROP TABLE agent_context');
        $this->addSql('DROP TABLE agent_job');
        $this->addSql('DROP TABLE agent_instruction');
        $this->addSql('ALTER TABLE agent DROP CONSTRAINT FK_268B9C9D7975B7E7');
        $this->addSql('DROP INDEX IDX_268B9C9D7975B7E7');
        $this->addSql('ALTER TABLE agent DROP model_id');
    }
}
