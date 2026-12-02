<?php

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Application\Chat\Interface\ChatConversationRepositoryInterface;
use App\Domain\Chat\ChatConversation;
use App\Domain\Chat\ModelVersion;
use App\Infrastructure\Persistence\Doctrine\Entity\ChatConversation as DoctrineChatConversation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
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
                ?? throw new \LogicException('A persisted conversation must have an ID.'),
            title: $conversation->getTitle()
                ?? throw new \LogicException('A persisted conversation must have a title.'),
            createdAt: $conversation->getCreatedAt()
                ?? throw new \LogicException('A persisted conversation must have a creation date.'),
            modelVersion: new ModelVersion($conversation->getModel()->getVersion()
                ?? throw new \LogicException('A conversation model must have a version.'),
                ),
        );
    }

//    /**
//     * @return ChatConversation[] Returns an array of ChatConversation objects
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

//    public function findOneBySomeField($value): ?ChatConversation
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
