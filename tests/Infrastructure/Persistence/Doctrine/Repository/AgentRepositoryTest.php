<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Agent\Agent;
use App\Domain\Agent\Job;
use App\Domain\Agent\Personality;
use App\Infrastructure\Persistence\Doctrine\Entity\Context;
use App\Infrastructure\Persistence\Doctrine\Entity\Instruction;
use App\Infrastructure\Persistence\Doctrine\Entity\Job as DoctrineJob;
use App\Infrastructure\Persistence\Doctrine\Entity\Personality as DoctrinePersonality;
use App\Infrastructure\Persistence\Doctrine\Repository\AgentRepository;
use App\Tests\Infrastructure\Persistence\Doctrine\DoctrineTestCase;

/**
 * TEST D'INTÉGRATION de AgentRepository : un agent lu en base devient un
 * Domain\Agent\Agent complet (métiers, personnalités, règles, contextes).
 *
 * Contre la vraie base de test, isolé dans une transaction annulée (voir
 * DoctrineTestCase).
 */
final class AgentRepositoryTest extends DoctrineTestCase
{
    public function testTranslatesTheStoredAgentIntoTheDomain(): void
    {
        $model = $this->aModel();
        $job = $this->aPrompt(DoctrineJob::class, 'Développeur', 'Tu écris du code.');
        $personality = $this->aPrompt(DoctrinePersonality::class, 'Prudent', 'Tu restes prudent.');
        $instruction = $this->aPrompt(Instruction::class, 'Bref', 'Sois bref.');
        $context = $this->aPrompt(Context::class, 'Symfony', 'Le projet utilise Symfony.');
        $agent = $this->anAgent('dev', $model)
            ->addJob($job)
            ->addPersonnality($personality)
            ->addInstruction($instruction)
            ->addContext($context);
        $this->store($model, $job, $personality, $instruction, $context, $agent);
        $id = $agent->getId();
        self::assertNotNull($id);

        $found = new AgentRepository($this->registry)->findByCode('dev');

        self::assertEquals(
            new Agent(
                id: $id,
                name: 'Agent dev',
                jobs: [new Job('Développeur', 'Description de Développeur', 'Tu écris du code.')],
                personalities: [new Personality('Prudent', 'Tu restes prudent.')],
                rules: ['Sois bref.'],
                contexts: ['Le projet utilise Symfony.'],
            ),
            $found,
        );
    }

    public function testReturnsNullForAnUnknownCode(): void
    {
        self::assertNull(new AgentRepository($this->registry)->findByCode('inconnu'));
    }
}
