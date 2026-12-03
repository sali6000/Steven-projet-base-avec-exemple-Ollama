<?php

declare(strict_types=1);

namespace App\Domain\Agent;

/**
 * OBJET MÉTIER : un métier d'agent (ex. « Développeur web »).
 *
 * Rôle : porter le nom du métier, sa description (affichée à l'écran) et son
 * prompt (la mission envoyée au modèle, reprise par Agent::systemPrompt()).
 *
 * Couche : Domain. Utilisé par : Agent.
 * Ne pas confondre avec l'entité Doctrine du même nom
 * (Infrastructure/Persistence/Doctrine/Entity/Job.php), qui représente une
 * ligne de la table `job` : AgentRepository traduit l'une vers l'autre.
 */
final readonly class Job
{
    public function __construct(
        public string $name,
        public string $description,
        public string $prompt,
    ) {}
}
