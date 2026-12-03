<?php

declare(strict_types=1);

namespace App\Tests\Fake;

use App\Application\Chat\Interface\ChatConversationRepositoryInterface;
use App\Domain\Chat\ChatConversation;

/**
 * FAUX (test) : un repository de conversations rangé dans un tableau PHP.
 *
 * Remplace ChatConversationRepository (Doctrine) dans les tests. Le test y
 * place ses conversations avec add(), méthode absente du port.
 *
 * Utilisé par : les tests de cas d'usage et ChatControllerTest.
 */
final class InMemoryChatConversationRepository implements ChatConversationRepositoryInterface
{
    /** @var array<int, ChatConversation> */
    private array $conversations = [];

    public function add(ChatConversation $conversation): void
    {
        $this->conversations[$conversation->id] = $conversation;
    }

    public function findById(int $id): ?ChatConversation
    {
        return $this->conversations[$id] ?? null;
    }
}
