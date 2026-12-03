<?php

declare(strict_types=1);

namespace App\Application\Agent\UseCase;

use App\Application\Agent\Interface\AgentRepositoryInterface;
use App\Domain\Agent\Agent;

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
