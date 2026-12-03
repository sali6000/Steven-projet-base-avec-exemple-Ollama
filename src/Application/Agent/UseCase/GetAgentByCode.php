<?php

declare(strict_types=1);

namespace App\Application\Agent\UseCase;

use App\Application\Agent\Interface\AgentRepositoryInterface;
use App\Domain\Agent\Agent;

/**
 * CAS D'USAGE : retrouver un agent à partir de son code.
 *
 * Couche : Application. Il ne fait que déléguer au port : le cas d'usage
 * existe quand même pour que la Présentation (contrôleurs) passe toujours
 * par l'Application, jamais directement par un repository.
 * Utilisé par : aucun écran pour l'instant ; prêt pour une future page.
 */
final class GetAgentByCode
{
    public function __construct(
        private AgentRepositoryInterface $agent,
    ) {}

    public function execute(string $code): ?Agent
    {
        return $this->agent->findByCode($code);
    }
}
