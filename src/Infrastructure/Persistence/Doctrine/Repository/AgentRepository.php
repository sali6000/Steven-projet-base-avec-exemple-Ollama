<?php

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
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DoctrineAgent>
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
                ?? throw new \LogicException('A persisted agent must have an ID.'),
            name: $agent->getName()
                ?? throw new \LogicException('An agent must have a name.'),
            jobs: array_values($agent->getJob()->map(
                fn (Job $job): AgentJobPromptData => new AgentJobPromptData(
                    name: $job->getName()
                        ?? throw new \LogicException('A job must have a name.'),
                    description: $job->getDescription()
                        ?? throw new \LogicException('A job must have a description.'),
                    prompt: $job->getPrompt()
                        ?? throw new \LogicException('A job must have a prompt.'),
                ),
            )->toArray()),
            personalities: array_values($agent->getPersonnality()->map(
                fn (Personnality $personnality): AgentPersonalityPromptData => new AgentPersonalityPromptData(
                    name: $personnality->getName()
                        ?? throw new \LogicException('A personality must have a name.'),
                    prompt: $personnality->getPrompt()
                        ?? throw new \LogicException('A personality must have a prompt.'),
                ),
            )->toArray()),
            rules: array_values($agent->getInstruction()->map(
                fn (Instruction $instruction): string => $instruction->getPrompt()
                    ?? throw new \LogicException('An instruction must have a prompt.'),
            )->toArray()),
            contexts: array_values($agent->getContext()->map(
                fn (Context $context): string => $context->getPrompt()
                    ?? throw new \LogicException('A context must have a prompt.'),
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
