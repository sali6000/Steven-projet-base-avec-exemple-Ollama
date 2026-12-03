<?php

declare(strict_types=1);

namespace App\Application\Chat\Dto;

use App\Domain\Agent\Agent;

final readonly class AgentAnswer
{
    public function __construct(
        public Agent $agent,
        public string $answer,
    ) {}
}
