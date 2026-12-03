<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Persistence\Doctrine\Repository;

use App\Application\Agent\Dto\AgentJobPromptData;
use App\Application\Agent\Dto\AgentPersonalityPromptData;
use App\Application\Agent\Dto\AgentPromptData;
use App\Infrastructure\Persistence\Doctrine\Entity\Context;
use App\Infrastructure\Persistence\Doctrine\Entity\Instruction;
use App\Infrastructure\Persistence\Doctrine\Entity\Job;
use App\Infrastructure\Persistence\Doctrine\Entity\Personnality;
use App\Infrastructure\Persistence\Doctrine\Repository\AgentRepository;
use App\Tests\Infrastructure\Persistence\Doctrine\DoctrineTestCase;

final class AgentRepositoryTest extends DoctrineTestCase
{
    public function testTranslatesTheStoredAgentIntoPromptData(): void
    {
        $model = $this->aModel();
        $job = $this->aPrompt(Job::class, 'Développeur', 'Tu écris du code.');
        $personality = $this->aPrompt(Personnality::class, 'Prudent', 'Tu restes prudent.');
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

        $found = new AgentRepository($this->registry)->findSpecialistByCode('dev');

        self::assertEquals(
            new AgentPromptData(
                agentId: $id,
                name: 'Agent dev',
                jobs: [new AgentJobPromptData('Développeur', 'Description de Développeur', 'Tu écris du code.')],
                personalities: [new AgentPersonalityPromptData('Prudent', 'Tu restes prudent.')],
                rules: ['Sois bref.'],
                contexts: ['Le projet utilise Symfony.'],
            ),
            $found,
        );
    }

    public function testReturnsNullForAnUnknownCode(): void
    {
        self::assertNull(new AgentRepository($this->registry)->findSpecialistByCode('inconnu'));
    }
}
