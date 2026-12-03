<?php

declare(strict_types=1);

namespace App\Domain\Chat;

final readonly class ChatMessage
{
    public function __construct(
        public string $content,
        public string $author,
        public \DateTimeImmutable $createdAt,
        public int $conversationId,
        public ?int $agentId = null,
    ) {}
}
