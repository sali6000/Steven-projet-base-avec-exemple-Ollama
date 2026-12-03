<?php

declare(strict_types=1);

namespace App\Domain\Agent;

/**
 * An AI agent: what it knows how to do, how it answers, and the rules and
 * context it must follow. It knows how to describe itself to a chat model.
 */
final readonly class Agent
{
    /**
     * @param list<Job> $jobs
     * @param list<Personality> $personalities
     * @param list<string> $rules
     * @param list<string> $contexts
     */
    public function __construct(
        public int $id,
        public string $name,
        public array $jobs,
        public array $personalities,
        public array $rules,
        public array $contexts,
    ) {}

    /**
     * The system prompt that makes a chat model answer as this agent.
     */
    public function systemPrompt(): string
    {
        return sprintf(
            "Tu es un spécialiste : %s.\n"
            . "Ta mission : %s.\n"
            . "Ton style de réponse : %s.\n"
            . "Règles supplémentaires : %s.\n\n"
            . "Contexte de l'utilisateur : %s",
            implode(', ', array_map(static fn(Job $job): string => $job->name, $this->jobs)),
            implode(', ', array_map(static fn(Job $job): string => $job->prompt, $this->jobs)),
            implode(', ', array_map(
                static fn(Personality $personality): string => $personality->prompt,
                $this->personalities,
            )),
            implode(', ', $this->rules),
            implode(', ', $this->contexts),
        );
    }
}
