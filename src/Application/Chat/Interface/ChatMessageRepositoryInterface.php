<?php

declare(strict_types=1);

namespace App\Application\Chat\Interface;

use App\Domain\Chat\ChatMessage;

interface ChatMessageRepositoryInterface
{
    public function persistMessage(ChatMessage $message): void;
}
