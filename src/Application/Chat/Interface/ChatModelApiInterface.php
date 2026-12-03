<?php

declare(strict_types=1);

namespace App\Application\Chat\Interface;

interface ChatModelApiInterface
{
    public function ask(string $modelAi, string $prompt, string $question): string;
}
