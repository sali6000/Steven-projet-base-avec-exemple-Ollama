<?php

declare(strict_types=1);

namespace App\Application\Agent\Dto;

final readonly class AgentPromptData
{
    /**
     * @param list<AgentJobPromptData> $jobs
     * @param list<AgentPersonalityPromptData> $personalities
     * @param list<string> $rules
     * @param list<string> $contexts
     */
    public function __construct(
        public int $agentId,
        public string $name,
        public array $jobs,
        public array $personalities,
        public array $rules,
        public array $contexts,
    ) {}
}
