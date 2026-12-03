<?php

declare(strict_types=1);

namespace App\Application\Agent\Interface;

use App\Domain\Agent\Agent;

interface AgentRepositoryInterface
{
    public function findByCode(string $code): ?Agent;
}
