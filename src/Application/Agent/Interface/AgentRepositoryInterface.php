<?php

declare(strict_types=1);

namespace App\Application\Agent\Interface;

use App\Domain\Agent\Agent;

/**
 * PORT : « j'ai besoin de retrouver un agent à partir de son code ».
 *
 * Un port est une interface que l'Application définit selon SON besoin, sans
 * dire comment c'est fait. L'Application ne sait pas qu'il existe une base de
 * données : elle sait seulement qu'on peut lui donner un Agent.
 *
 * Couche : Application. Utilisé par : SendMessageToAgents, GetAgentByCode.
 * Implémenté par : AgentRepository (Doctrine, en production) et
 * InMemoryAgentRepository (faux en mémoire, dans les tests).
 * Le branchement est fait dans config/services.yaml.
 */
interface AgentRepositoryInterface
{
    /**
     * Renvoie null si aucun agent n'a ce code : c'est l'appelant qui décide
     * si c'est une erreur (SendMessageToAgents lève AgentNotFoundException).
     */
    public function findByCode(string $code): ?Agent;
}
