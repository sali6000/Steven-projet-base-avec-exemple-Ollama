<?php

declare(strict_types=1);

namespace App\Domain\Agent;

/**
 * OBJET MÉTIER : un trait de personnalité d'agent (ex. « Prudent »).
 *
 * Rôle : porter le nom du trait et son prompt (le style de réponse envoyé au
 * modèle, repris par Agent::systemPrompt()).
 *
 * Couche : Domain. Utilisé par : Agent.
 * L'entité Doctrine du même nom (Infrastructure) est sa version en base ;
 * AgentRepository traduit l'une en l'autre.
 */
final readonly class Personality
{
    public function __construct(
        public string $name,
        public string $prompt,
    ) {}
}
