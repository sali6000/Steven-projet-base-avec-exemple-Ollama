<?php

declare(strict_types=1);

namespace App\Tests\Fake;

use App\Application\Agent\Dto\AgentPromptData;
use App\Application\Agent\Interface\AgentRepositoryInterface;

final class InMemoryAgentRepository implements AgentRepositoryInterface
{
    /** @var array<string, AgentPromptData> */
    private array $agents = [];

    public function add(string $code, AgentPromptData $agent): void
    {
        $this->agents[$code] = $agent;
    }

    public function findSpecialistByCode(string $code): ?AgentPromptData
    {
        return $this->agents[$code] ?? null;
    }
}
