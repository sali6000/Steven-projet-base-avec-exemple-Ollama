<?php

declare(strict_types=1);

namespace App\Application\Chat\Interface;

use App\Domain\Chat\ChatConversation;

/**
 * PORT : « j'ai besoin de retrouver une conversation ».
 *
 * Couche : Application. Utilisé par : SendMessageToAgents, GetConversationById.
 * Implémenté par : ChatConversationRepository (Doctrine) et
 * InMemoryChatConversationRepository (faux, tests).
 * Voir AgentRepositoryInterface pour l'explication de ce qu'est un port.
 */
interface ChatConversationRepositoryInterface
{
    /**
     * Renvoie null si la conversation n'existe pas ; l'appelant décide de la
     * suite (404 dans le contrôleur, exception dans SendMessageToAgents).
     */
    public function findById(int $id): ?ChatConversation;
}
