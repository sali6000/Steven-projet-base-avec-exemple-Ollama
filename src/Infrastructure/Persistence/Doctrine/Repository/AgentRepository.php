<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Application\Agent\Interface\AgentRepositoryInterface;
use App\Domain\Agent\Agent;
use App\Domain\Agent\Job;
use App\Domain\Agent\Personality;
use App\Infrastructure\Persistence\Doctrine\Entity\Agent as DoctrineAgent;
use App\Infrastructure\Persistence\Doctrine\Entity\Context;
use App\Infrastructure\Persistence\Doctrine\Entity\Instruction;
use App\Infrastructure\Persistence\Doctrine\Entity\Job as DoctrineJob;
use App\Infrastructure\Persistence\Doctrine\Entity\Personnality;
use App\Infrastructure\Persistence\Doctrine\Exception\MissingIdentifierException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DoctrineAgent>
 */
final class AgentRepository extends ServiceEntityRepository implements AgentRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DoctrineAgent::class);
    }

    public function findByCode(string $code): ?Agent
    {
        $agent = $this->findOneBy(['code' => $code]);

        if ($agent === null) {
            return null;
        }

        return new Agent(
            id: $agent->getId()
                ?? throw MissingIdentifierException::forEntity(DoctrineAgent::class),
            name: $agent->getName(),
            jobs: array_values($agent->getJob()->map(
                fn(DoctrineJob $job): Job => new Job(
                    name: $job->getName(),
                    description: $job->getDescription(),
                    prompt: $job->getPrompt(),
                ),
            )->toArray()),
            personalities: array_values($agent->getPersonnality()->map(
                fn(Personnality $personnality): Personality => new Personality(
                    name: $personnality->getName(),
                    prompt: $personnality->getPrompt(),
                ),
            )->toArray()),
            rules: array_values($agent->getInstruction()->map(
                fn(Instruction $instruction): string => $instruction->getPrompt(),
            )->toArray()),
            contexts: array_values($agent->getContext()->map(
                fn(Context $context): string => $context->getPrompt(),
            )->toArray()),
        );
    }

    //    /**
    //     * @return Agent[] Returns an array of Agent objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Agent
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
