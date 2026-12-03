<?php

declare(strict_types=1);

namespace App\Tests\Application\Chat\UseCase;

use App\Application\Chat\UseCase\GetConversationById;
use App\Domain\Chat\ChatConversation;
use App\Domain\Chat\ModelVersion;
use App\Tests\Fake\InMemoryChatConversationRepository;
use PHPUnit\Framework\TestCase;

/**
 * TEST DE CAS D'USAGE : GetConversationById, avec un faux en mémoire à la
 * place de la base.
 */
final class GetConversationByIdTest extends TestCase
{
    private InMemoryChatConversationRepository $conversations;
    private GetConversationById $useCase;

    protected function setUp(): void
    {
        $this->conversations = new InMemoryChatConversationRepository();
        $this->useCase = new GetConversationById($this->conversations);
    }

    public function testReturnsTheConversation(): void
    {
        $conversation = new ChatConversation(
            id: 1,
            title: 'Conversation de test',
            createdAt: new \DateTimeImmutable('2026-12-01 10:00:00'),
            modelVersion: new ModelVersion('qwen3.5:0.8b'),
        );
        $this->conversations->add($conversation);

        self::assertSame($conversation, $this->useCase->execute(1));
    }

    public function testReturnsNullForAnUnknownConversation(): void
    {
        self::assertNull($this->useCase->execute(99));
    }
}
