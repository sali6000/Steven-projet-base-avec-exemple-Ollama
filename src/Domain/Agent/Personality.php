<?php

declare(strict_types=1);

namespace App\Domain\Agent;

/**
 * A personality trait that shapes how an agent answers.
 */
final readonly class Personality
{
    public function __construct(
        public string $name,
        public string $prompt,
    ) {}
}
