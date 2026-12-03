<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Application\Agent\Dto\AgentJobPromptData;
use App\Application\Agent\Dto\AgentPersonalityPromptData;
use App\Application\Agent\Dto\AgentPromptData;
use App\Application\Agent\Interface\AgentRepositoryInterface;
use App\Infrastructure\Persistence\Doctrine\Entity\Agent;
use App\Infrastructure\Persistence\Doctrine\Entity\Context;
use App\Infrastructure\Persistence\Doctrine\Entity\Instruction;
use App\Infrastructure\Persistence\Doctrine\Entity\Job;
use App\Infrastructure\Persistence\Doctrine\Entity\Personnality;
use App\Infrastructure\Persistence\Doctrine\Exception\MissingIdentifierException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Agent>
 */
final class AgentRepository extends ServiceEntityRepository implements AgentRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Agent::class);
    }

    public function findSpecialistByCode(string $code): ?AgentPromptData
    {
        $agent = $this->findOneBy(['code' => $code]);

        if ($agent === null) {
            return null;
        }

        return new AgentPromptData(
            agentId: $agent->getId()
                ?? throw MissingIdentifierException::forEntity(Agent::class),
            name: $agent->getName(),
            jobs: array_values($agent->getJob()->map(
                fn(Job $job): AgentJobPromptData => new AgentJobPromptData(
                    name: $job->getName(),
                    description: $job->getDescription(),
                    prompt: $job->getPrompt(),
                ),
            )->toArray()),
            personalities: array_values($agent->getPersonnality()->map(
                fn(Personnality $personnality): AgentPersonalityPromptData => new AgentPersonalityPromptData(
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
