<?php

declare(strict_types=1);

namespace App\Application\Chat\Dto;

use App\Application\Agent\Dto\AgentPromptData;

final readonly class AgentAnswer
{
    public function __construct(
        public AgentPromptData $agent,
        public string $answer,
    ) {}
}
