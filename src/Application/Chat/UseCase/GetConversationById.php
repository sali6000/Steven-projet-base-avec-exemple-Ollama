<?php

declare(strict_types=1);

namespace App\Application\Chat\UseCase;

use App\Application\Chat\Interface\ChatConversationRepositoryInterface;
use App\Domain\Chat\ChatConversation;

/**
 * CAS D'USAGE : retrouver une conversation à partir de son id.
 *
 * Couche : Application. Utilisé par : ChatController, pour répondre 404 avant
 * même d'afficher le formulaire si la conversation n'existe pas.
 * Renvoie null plutôt qu'une exception : « introuvable » est un résultat
 * normal ici, c'est au contrôleur d'en faire un 404.
 */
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
