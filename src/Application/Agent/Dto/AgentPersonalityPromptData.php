<?php

declare(strict_types=1);

namespace App\Application\Agent\Dto;

final readonly class AgentPersonalityPromptData
{
    public function __construct(
        public string $name,
        public string $prompt,
    ) {}
}
