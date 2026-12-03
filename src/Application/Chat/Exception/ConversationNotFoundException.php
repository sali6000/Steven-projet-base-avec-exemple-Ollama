<?php

declare(strict_types=1);

namespace App\Application\Chat\Exception;

/**
 * EXCEPTION : la conversation demandée n'existe pas.
 *
 * Couche : Application. Levée par : SendMessageToAgents.
 * Attrapée par : ChatController, qui répond 404 (page introuvable).
 */
final class ConversationNotFoundException extends \RuntimeException
{
    public static function withId(int $id): self
    {
        return new self(sprintf('Conversation "%d" not found.', $id));
    }
}
