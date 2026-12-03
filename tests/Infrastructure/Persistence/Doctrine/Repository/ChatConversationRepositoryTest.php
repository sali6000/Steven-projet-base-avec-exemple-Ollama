<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Chat\ChatConversation;
use App\Domain\Chat\ModelVersion;
use App\Infrastructure\Persistence\Doctrine\Repository\ChatConversationRepository;
use App\Tests\Infrastructure\Persistence\Doctrine\DoctrineTestCase;

/**
 * TEST D'INTÉGRATION de ChatConversationRepository : une conversation lue en
 * base devient un Domain\Chat\ChatConversation, avec la version de son modèle.
 *
 * Contre la vraie base de test, isolé dans une transaction annulée (voir
 * DoctrineTestCase).
 */
final class ChatConversationRepositoryTest extends DoctrineTestCase
{
    public function testTranslatesTheStoredConversationIntoTheDomain(): void
    {
        $model = $this->aModel('qwen3.5:0.8b');
        $conversation = $this->aConversation($model, 'Ma conversation');
        $this->store($model, $conversation);
        $id = $conversation->getId();
        self::assertNotNull($id);

        $found = new ChatConversationRepository($this->registry)->findById($id);

        self::assertEquals(
            new ChatConversation(
                id: $id,
                title: 'Ma conversation',
                createdAt: new \DateTimeImmutable('2026-12-01 10:00:00'),
                modelVersion: new ModelVersion('qwen3.5:0.8b'),
            ),
            $found,
        );
    }

    public function testReturnsNullForAnUnknownConversation(): void
    {
        self::assertNull(new ChatConversationRepository($this->registry)->findById(999_999));
    }
}
