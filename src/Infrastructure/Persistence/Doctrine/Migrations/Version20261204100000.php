<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * MIGRATION écrite à la main : corrige l'orthographe « personnality » en
 * « personality » dans la base (tables, colonne, clés, index, séquence),
 * à la suite du renommage de l'entité Doctrine Personality.
 *
 * Pourquoi à la main ? `doctrine:migrations:diff` voit une table disparaître
 * et une autre apparaître : il écrirait DROP TABLE puis CREATE TABLE, et
 * effacerait les données. Ici, tout est renommé (RENAME) : les lignes restent
 * en place, seuls les noms changent.
 *
 * Les nouveaux noms d'index et de clés étrangères sont ceux que Doctrine
 * calcule pour les nouveaux noms de tables et de colonne (relevés avec
 * `doctrine:schema:update --dump-sql`) : sans eux, Doctrine verrait encore
 * une différence entre les entités et la base.
 *
 * Couche : Infrastructure. Jouée par `doctrine:migrations:migrate`.
 */
final class Version20261204100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename personnality to personality (tables, column, keys, indexes, sequence), keeping the data.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE personnality RENAME TO personality');
        $this->addSql('ALTER TABLE personality RENAME CONSTRAINT personnality_pkey TO personality_pkey');
        $this->addSql('ALTER SEQUENCE personnality_id_seq RENAME TO personality_id_seq');

        $this->addSql('ALTER TABLE agent_personnality RENAME TO agent_personality');
        $this->addSql('ALTER TABLE agent_personality RENAME CONSTRAINT agent_personnality_pkey TO agent_personality_pkey');
        $this->addSql('ALTER TABLE agent_personality RENAME COLUMN personnality_id TO personality_id');
        $this->addSql('ALTER INDEX idx_235020993414710b RENAME TO idx_7101cbee3414710b');
        $this->addSql('ALTER INDEX idx_2350209934e7c3d2 RENAME TO idx_7101cbeecf3de080');
        $this->addSql('ALTER TABLE agent_personality RENAME CONSTRAINT fk_235020993414710b TO fk_7101cbee3414710b');
        $this->addSql('ALTER TABLE agent_personality RENAME CONSTRAINT fk_2350209934e7c3d2 TO fk_7101cbeecf3de080');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE agent_personality RENAME CONSTRAINT fk_7101cbeecf3de080 TO fk_2350209934e7c3d2');
        $this->addSql('ALTER TABLE agent_personality RENAME CONSTRAINT fk_7101cbee3414710b TO fk_235020993414710b');
        $this->addSql('ALTER INDEX idx_7101cbeecf3de080 RENAME TO idx_2350209934e7c3d2');
        $this->addSql('ALTER INDEX idx_7101cbee3414710b RENAME TO idx_235020993414710b');
        $this->addSql('ALTER TABLE agent_personality RENAME COLUMN personality_id TO personnality_id');
        $this->addSql('ALTER TABLE agent_personality RENAME CONSTRAINT agent_personality_pkey TO agent_personnality_pkey');
        $this->addSql('ALTER TABLE agent_personality RENAME TO agent_personnality');

        $this->addSql('ALTER SEQUENCE personality_id_seq RENAME TO personnality_id_seq');
        $this->addSql('ALTER TABLE personality RENAME CONSTRAINT personality_pkey TO personnality_pkey');
        $this->addSql('ALTER TABLE personality RENAME TO personnality');
    }
}
