<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Exception;

final class ConversationStillLinkedException extends \LogicException
{
    public static function toItsModel(): self
    {
        return new self('A conversation must be assigned another model before it can be removed.');
    }
}
