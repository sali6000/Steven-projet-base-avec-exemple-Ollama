<?php

declare(strict_types=1);

namespace App\Application\Agent\Interface;

use App\Application\Agent\Dto\AgentPromptData;

interface AgentRepositoryInterface
{
    public function findSpecialistByCode(string $code): ?AgentPromptData;
}
