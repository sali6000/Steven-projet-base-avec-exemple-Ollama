<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Application\Chat\Interface\ChatMessageRepositoryInterface;
use App\Domain\Chat\ChatMessage as ChatMessageDomain;
use App\Infrastructure\Persistence\Doctrine\Entity\Agent;
use App\Infrastructure\Persistence\Doctrine\Entity\ChatConversation as ChatConversation;
use App\Infrastructure\Persistence\Doctrine\Entity\ChatMessage as ChatMessage;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ChatMessage>
 */
final class ChatMessageRepository extends ServiceEntityRepository implements ChatMessageRepositoryInterface
{
    public function __construct(
        ManagerRegistry $registry,
        private EntityManagerInterface $entityManager,
    ) {
        parent::__construct($registry, ChatMessage::class);
    }

    public function persistMessage(ChatMessageDomain $messageDomain): void
    {
        $message = new ChatMessage()
            ->setContent($messageDomain->content)
            ->setAuthor($messageDomain->author)
            ->setCreatedAt($messageDomain->createdAt)
            ->setConversation($this->entityManager->getReference(
                ChatConversation::class,
                $messageDomain->conversationId,
            ))
            ->setAgent($messageDomain->agentId === null
                ? null
                : $this->entityManager->getReference(Agent::class, $messageDomain->agentId));

        $this->entityManager->persist($message);
        $this->entityManager->flush();
    }

    //    /**
    //     * @return ChatMessage[] Returns an array of ChatMessage objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?ChatMessage
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
