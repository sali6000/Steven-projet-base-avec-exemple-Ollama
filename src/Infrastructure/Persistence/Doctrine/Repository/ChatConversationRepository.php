<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Application\Chat\Interface\ChatConversationRepositoryInterface;
use App\Domain\Chat\ChatConversation;
use App\Domain\Chat\ModelVersion;
use App\Infrastructure\Persistence\Doctrine\Entity\ChatConversation as DoctrineChatConversation;
use App\Infrastructure\Persistence\Doctrine\Exception\MissingIdentifierException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * ADAPTER (repository Doctrine) : lit une conversation en base et la traduit
 * en objet du Domain.
 *
 * Rôle : implémenter le port ChatConversationRepositoryInterface. La version
 * du modèle lié devient un value object ModelVersion, qui refuse d'exister
 * si elle est vide.
 *
 * Couche : Infrastructure. Testé par ChatConversationRepositoryTest (vraie base).
 *
 * @extends ServiceEntityRepository<DoctrineChatConversation>
 */
final class ChatConversationRepository extends ServiceEntityRepository implements ChatConversationRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DoctrineChatConversation::class);
    }

    public function findById(int $id): ?ChatConversation
    {
        $conversation = $this->findOneBy(['id' => $id]);

        if ($conversation === null) {
            return null;
        }

        return new ChatConversation(
            id: $conversation->getId()
                ?? throw MissingIdentifierException::forEntity(DoctrineChatConversation::class),
            title: $conversation->getTitle(),
            createdAt: $conversation->getCreatedAt(),
            modelVersion: new ModelVersion($conversation->getModel()->getVersion()),
        );
    }
}
