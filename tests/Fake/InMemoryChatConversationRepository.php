<?php

declare(strict_types=1);

namespace App\Tests\Fake;

use App\Application\Chat\Interface\ChatConversationRepositoryInterface;
use App\Domain\Chat\ChatConversation;

final class InMemoryChatConversationRepository implements ChatConversationRepositoryInterface
{
    /** @var array<int, ChatConversation> */
    private array $conversations = [];

    public function add(ChatConversation $conversation): void
    {
        $this->conversations[$conversation->id] = $conversation;
    }

    public function findById(int $id): ?ChatConversation
    {
        return $this->conversations[$id] ?? null;
    }
}
