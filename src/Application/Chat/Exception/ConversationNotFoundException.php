<?php

declare(strict_types=1);

namespace App\Application\Chat\Exception;

final class ConversationNotFoundException extends \RuntimeException
{
    public static function withId(int $id): self
    {
        return new self(sprintf('Conversation "%d" not found.', $id));
    }
}
