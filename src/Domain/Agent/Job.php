<?php

declare(strict_types=1);

namespace App\Domain\Agent;

/**
 * A job an agent specializes in, with the instructions that go with it.
 */
final readonly class Job
{
    public function __construct(
        public string $name,
        public string $description,
        public string $prompt,
    ) {}
}
