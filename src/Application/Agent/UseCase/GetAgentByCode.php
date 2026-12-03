<?php

declare(strict_types=1);

namespace App\Application\Agent\UseCase;

use App\Application\Agent\Dto\AgentPromptData;
use App\Application\Agent\Interface\AgentRepositoryInterface;

final class GetAgentByCode
{
    public function __construct(
        private AgentRepositoryInterface $agent,
    ) {}

    public function execute(string $code): ?AgentPromptData
    {
        return $this->agent->findSpecialistByCode($code);
    }
}
