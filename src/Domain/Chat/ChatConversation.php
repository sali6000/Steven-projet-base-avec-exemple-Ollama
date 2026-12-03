<?php

declare(strict_types=1);

namespace App\Domain\Chat;

final readonly class ChatConversation
{
    public function __construct(
        public int $id,
        public string $title,
        public \DateTimeImmutable $createdAt,
        public ModelVersion $modelVersion,
    ) {}
}
