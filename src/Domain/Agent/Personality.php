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
 * L'orthographe est correcte ici (Personality) ; l'entité Doctrine s'écrit
 * encore « Personnality » en attendant son renommage (voir
 * docs/02-etat-actuel.md). AgentRepository fait le lien entre les deux.
 */
final readonly class Personality
{
    public function __construct(
        public string $name,
        public string $prompt,
    ) {}
}
