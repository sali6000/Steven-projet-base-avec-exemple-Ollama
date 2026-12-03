<?php

declare(strict_types=1);

namespace App\Application\Chat\Dto;

use App\Domain\Agent\Agent;

/**
 * DTO : la réponse d'un agent, telle que le cas d'usage la renvoie.
 *
 * Un DTO (Data Transfer Object) est un simple porteur de données, sans règle
 * métier : il sert à faire passer un résultat d'une couche à l'autre.
 *
 * Couche : Application. Créé par : SendMessageToAgents.
 * Lu par : ChatController, qui le passe au template (agent.name, answer…).
 */
final readonly class AgentAnswer
{
    public function __construct(
        public Agent $agent,
        public string $answer,
    ) {}
}
