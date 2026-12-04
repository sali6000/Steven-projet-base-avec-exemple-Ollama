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
use App\Infrastructure\Persistence\Doctrine\Entity\Personality as DoctrinePersonality;
use App\Infrastructure\Persistence\Doctrine\Exception\MissingIdentifierException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * ADAPTER (repository Doctrine) : lit les agents en base et les traduit en
 * objets du Domain.
 *
 * Rôle : implémenter le port AgentRepositoryInterface avec Doctrine. C'est
 * ici, et seulement ici, que l'on passe de l'entité Doctrine Agent (une ligne
 * de table et ses liens) à Domain\Agent\Agent (ce que l'application manipule).
 *
 * Couche : Infrastructure. Branché sur le port dans config/services.yaml.
 * Testé contre une vraie base par tests/.../Repository/AgentRepositoryTest.php.
 *
 * Les alias `DoctrineAgent`, `DoctrineJob` et `DoctrinePersonality` évitent la confusion avec les
 * classes du Domain du même nom : le nom simple désigne toujours le Domain.
 *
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

        // array_values(...->toArray()) : une Collection Doctrine peut avoir des
        // clés « à trous » ; array_values en fait une vraie liste 0, 1, 2…,
        // comme l'exige le type list<Job> de l'objet du Domain.
        return new Agent(
            // getId() ne peut pas être null pour un agent lu en base ; le
            // `?? throw` le garantit et lève une exception claire si ce cas
            // « impossible » arrivait un jour (signe d'un bug).
            id: $agent->getId()
                ?? throw MissingIdentifierException::forEntity(DoctrineAgent::class),
            name: $agent->getName(),
            jobs: array_values($agent->getJobs()->map(
                fn(DoctrineJob $job): Job => new Job(
                    name: $job->getName(),
                    description: $job->getDescription(),
                    prompt: $job->getPrompt(),
                ),
            )->toArray()),
            personalities: array_values($agent->getPersonalities()->map(
                fn(DoctrinePersonality $personality): Personality => new Personality(
                    name: $personality->getName(),
                    prompt: $personality->getPrompt(),
                ),
            )->toArray()),
            rules: array_values($agent->getInstructions()->map(
                fn(Instruction $instruction): string => $instruction->getPrompt(),
            )->toArray()),
            contexts: array_values($agent->getContexts()->map(
                fn(Context $context): string => $context->getPrompt(),
            )->toArray()),
        );
    }
}
