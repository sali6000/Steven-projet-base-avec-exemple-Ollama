<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Exception;

/**
 * EXCEPTION : on a tenté de retirer une conversation de son modèle, ce qui est
 * impossible puisqu'une conversation a toujours un modèle.
 *
 * Couche : Infrastructure. Levée par : Model::removeChatConversation(),
 * méthode inutilisée dont la suppression est proposée (voir son commentaire).
 */
final class ConversationStillLinkedException extends \LogicException
{
    public static function toItsModel(): self
    {
        return new self('A conversation must be assigned another model before it can be removed.');
    }
}
