<?php

namespace App\Application\Chat\Interface;

use App\Domain\Chat\ChatConversation;

interface ChatConversationRepositoryInterface
{
    public function findById(int $id): ?ChatConversation;
}
