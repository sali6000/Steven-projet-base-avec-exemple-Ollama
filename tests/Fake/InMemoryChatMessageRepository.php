<?php

declare(strict_types=1);

namespace App\Tests\Fake;

use App\Application\Chat\Interface\ChatMessageRepositoryInterface;
use App\Domain\Chat\ChatMessage;

/**
 * FAUX (test) : garde en mémoire les messages « enregistrés ».
 *
 * Remplace ChatMessageRepository (Doctrine) dans les tests. all(), absente
 * du port, permet au test de vérifier ce qui a été enregistré et dans quel
 * ordre.
 *
 * Utilisé par : SendMessageToAgentsTest et ChatControllerTest.
 */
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
