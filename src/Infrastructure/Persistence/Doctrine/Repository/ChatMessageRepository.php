<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Application\Chat\Interface\ChatMessageRepositoryInterface;
use App\Domain\Chat\ChatMessage as ChatMessageDomain;
use App\Infrastructure\Persistence\Doctrine\Entity\Agent;
use App\Infrastructure\Persistence\Doctrine\Entity\ChatConversation as ChatConversation;
use App\Infrastructure\Persistence\Doctrine\Entity\ChatMessage as ChatMessage;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * ADAPTER (repository Doctrine) : enregistre en base un message du Domain.
 *
 * Rôle : implémenter le port ChatMessageRepositoryInterface. Ici le sens est
 * inversé par rapport aux autres repositories : on traduit un objet du Domain
 * (ChatMessageDomain) en entité Doctrine, puis on l'écrit.
 *
 * Couche : Infrastructure. Testé par ChatMessageRepositoryTest (vraie base).
 *
 * @extends ServiceEntityRepository<ChatMessage>
 */
final class ChatMessageRepository extends ServiceEntityRepository implements ChatMessageRepositoryInterface
{
    // Pas d'EntityManager injecté à part : la classe parente le fournit
    // (getEntityManager()), déjà relié à l'entité ChatMessage.
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ChatMessage::class);
    }

    public function persistMessage(ChatMessageDomain $messageDomain): void
    {
        $message = new ChatMessage()
            ->setContent($messageDomain->content)
            ->setAuthor($messageDomain->author)
            ->setCreatedAt($messageDomain->createdAt)
            // getReference() crée un « objet de référence » à partir d'un id,
            // sans requête en base : le message du Domain ne connaît que les
            // ids (référence par identité), et Doctrine n'a besoin que de l'id
            // pour remplir la clé étrangère.
            ->setConversation($this->getEntityManager()->getReference(
                ChatConversation::class,
                $messageDomain->conversationId,
            ))
            ->setAgent($messageDomain->agentId === null
                ? null
                : $this->getEntityManager()->getReference(Agent::class, $messageDomain->agentId));

        // persist() prépare l'insertion, flush() l'exécute vraiment en base.
        $this->getEntityManager()->persist($message);
        $this->getEntityManager()->flush();
    }
}
