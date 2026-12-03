<?php

namespace App\Application\Chat\Interface;

interface ChatModelApiInterface
{
    public function ask(string $modelAi, string $prompt, string $question): string;
}
