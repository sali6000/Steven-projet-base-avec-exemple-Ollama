<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Chat\ChatMessage;
use App\Domain\Chat\MessageAuthor;
use App\Infrastructure\Persistence\Doctrine\Entity\ChatMessage as DoctrineChatMessage;
use App\Infrastructure\Persistence\Doctrine\Repository\ChatMessageRepository;
use App\Tests\Infrastructure\Persistence\Doctrine\DoctrineTestCase;

/**
 * TEST D'INTÉGRATION de ChatMessageRepository : un message du Domain est
 * bien écrit en base, avec ses liens vers la conversation et l'agent.
 *
 * Contre la vraie base de test, isolé dans une transaction annulée (voir
 * DoctrineTestCase).
 */
final class ChatMessageRepositoryTest extends DoctrineTestCase
{
    public function testStoresAnAgentAnswerLinkedToItsConversationAndAgent(): void
    {
        $model = $this->aModel();
        $conversation = $this->aConversation($model);
        $agent = $this->anAgent('dev', $model);
        $this->store($model, $conversation, $agent);
        $conversationId = $conversation->getId();
        $agentId = $agent->getId();
        self::assertNotNull($conversationId);
        self::assertNotNull($agentId);

        $this->repository()->persistMessage(new ChatMessage(
            content: 'Voici ma réponse.',
            author: MessageAuthor::Agent,
            createdAt: new \DateTimeImmutable('2026-12-01 10:05:00'),
            conversationId: $conversationId,
            agentId: $agentId,
        ));

        $stored = $this->theOnlyStoredMessage();
        self::assertSame('Voici ma réponse.', $stored->getContent());
        self::assertSame(MessageAuthor::Agent, $stored->getAuthor());
        self::assertEquals(new \DateTimeImmutable('2026-12-01 10:05:00'), $stored->getCreatedAt());
        self::assertSame($conversationId, $stored->getConversation()?->getId());
        self::assertSame($agentId, $stored->getAgent()?->getId());
    }

    public function testStoresAUserQuestionWithoutAgent(): void
    {
        $model = $this->aModel();
        $conversation = $this->aConversation($model);
        $this->store($model, $conversation);
        $conversationId = $conversation->getId();
        self::assertNotNull($conversationId);

        $this->repository()->persistMessage(new ChatMessage(
            content: 'Bonjour',
            author: MessageAuthor::User,
            createdAt: new \DateTimeImmutable('2026-12-01 10:00:00'),
            conversationId: $conversationId,
        ));

        self::assertNull($this->theOnlyStoredMessage()->getAgent());
    }

    public function testWritesTheAuthorAsTheTextAlreadyStoredInTheDatabase(): void
    {
        $model = $this->aModel();
        $conversation = $this->aConversation($model);
        $this->store($model, $conversation);
        $conversationId = $conversation->getId();
        self::assertNotNull($conversationId);

        $this->repository()->persistMessage(new ChatMessage(
            content: 'Bonjour',
            author: MessageAuthor::User,
            createdAt: new \DateTimeImmutable('2026-12-01 10:00:00'),
            conversationId: $conversationId,
        ));

        // On lit la colonne brute, sans Doctrine : c'est 'me', comme dans les
        // messages enregistrés avant l'enum. Si quelqu'un change la valeur
        // d'un cas, ce test casse avant que les anciennes lignes deviennent
        // illisibles.
        self::assertSame(
            'me',
            $this->entityManager->getConnection()->fetchOne('SELECT author FROM chat_message'),
        );
    }

    private function repository(): ChatMessageRepository
    {
        return new ChatMessageRepository($this->registry, $this->entityManager);
    }

    private function theOnlyStoredMessage(): DoctrineChatMessage
    {
        $this->entityManager->clear();
        $messages = $this->entityManager->getRepository(DoctrineChatMessage::class)->findAll();
        self::assertCount(1, $messages);

        return $messages[0];
    }
}
