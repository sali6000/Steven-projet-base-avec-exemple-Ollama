<?php

declare(strict_types=1);

namespace App\Application\Chat\Interface;

use App\Domain\Chat\ChatConversation;

interface ChatConversationRepositoryInterface
{
    public function findById(int $id): ?ChatConversation;
}
