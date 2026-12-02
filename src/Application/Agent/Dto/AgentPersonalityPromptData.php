<?php

namespace App\Application\Agent\Dto;

final readonly class AgentPersonalityPromptData
{
    public function __construct(
        public string $name,
        public string $prompt,
    ) {
    }
}
