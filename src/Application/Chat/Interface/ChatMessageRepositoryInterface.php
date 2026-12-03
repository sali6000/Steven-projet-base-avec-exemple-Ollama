<?php

declare(strict_types=1);

namespace App\Application\Chat\Interface;

use App\Domain\Chat\ChatMessage;

/**
 * PORT : « j'ai besoin d'enregistrer un message ».
 *
 * Couche : Application. Utilisé par : SendMessageToAgents.
 * Implémenté par : ChatMessageRepository (Doctrine) et
 * InMemoryChatMessageRepository (faux, tests : il garde les messages dans un
 * tableau pour que le test puisse vérifier ce qui a été enregistré).
 */
interface ChatMessageRepositoryInterface
{
    public function persistMessage(ChatMessage $message): void;
}
