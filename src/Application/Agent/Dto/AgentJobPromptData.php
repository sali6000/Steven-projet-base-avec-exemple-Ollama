<?php

namespace App\Application\Agent\Dto;

final readonly class AgentJobPromptData
{
    public function __construct(
        public string $name,
        public string $description,
        public string $prompt,
    ) {
    }
}
