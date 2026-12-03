<?php

declare(strict_types=1);

namespace App\Tests\Fake;

use App\Application\Agent\Interface\AgentRepositoryInterface;
use App\Domain\Agent\Agent;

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
