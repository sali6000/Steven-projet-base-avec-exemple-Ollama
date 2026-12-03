<?php

declare(strict_types=1);

namespace App\Tests\Fake;

use App\Application\Chat\Interface\ChatMessageRepositoryInterface;
use App\Domain\Chat\ChatMessage;

final class InMemoryChatMessageRepository implements ChatMessageRepositoryInterface
{
    /** @var list<ChatMessage> */
    private array $messages = [];

    public function persistMessage(ChatMessage $message): void
    {
        $this->messages[] = $message;
    }

    /** @return list<ChatMessage> */
    public function all(): array
    {
        return $this->messages;
    }
}
