<?php

declare(strict_types=1);

namespace App\Application\Chat\UseCase;

use App\Application\Chat\Interface\ChatConversationRepositoryInterface;
use App\Domain\Chat\ChatConversation;

final class GetConversationById
{
    public function __construct(
        private ChatConversationRepositoryInterface $conversation,
    ) {}

    public function execute(int $id): ?ChatConversation
    {
        return $this->conversation->findById($id);
    }
}
