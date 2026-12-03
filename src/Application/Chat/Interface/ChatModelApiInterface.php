<?php

declare(strict_types=1);

namespace App\Application\Chat\Interface;

use App\Application\Chat\Exception\ChatModelException;

interface ChatModelApiInterface
{
    /**
     * @throws ChatModelException when the model cannot answer
     */
    public function ask(string $modelAi, string $prompt, string $question): string;
}
