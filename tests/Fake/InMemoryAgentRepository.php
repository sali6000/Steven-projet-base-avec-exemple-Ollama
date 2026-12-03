<?php

declare(strict_types=1);

namespace App\Tests\Fake;

use App\Application\Agent\Interface\AgentRepositoryInterface;
use App\Domain\Agent\Agent;

/**
 * FAUX (test) : un repository d'agents rangé dans un simple tableau PHP.
 *
 * Remplace AgentRepository (Doctrine) dans les tests : pas de base, donc des
 * tests rapides, et chaque test choisit exactement ses agents avec add().
 * add() n'existe pas dans le port : c'est un outil réservé aux tests.
 *
 * Utilisé par : les tests de cas d'usage et ChatControllerTest.
 */
final class InMemoryAgentRepository implements AgentRepositoryInterface
{
    /** @var array<string, Agent> */
    private array $agents = [];

    public function add(string $code, Agent $agent): void
    {
        $this->agents[$code] = $agent;
    }

    public function findByCode(string $code): ?Agent
    {
        return $this->agents[$code] ?? null;
    }
}
