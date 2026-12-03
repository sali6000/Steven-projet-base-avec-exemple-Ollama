<?php

namespace App\Application\Agent\Interface;

use App\Application\Agent\Dto\AgentPromptData;

interface AgentRepositoryInterface
{
    public function findSpecialistByCode(string $code): ?AgentPromptData;
}
