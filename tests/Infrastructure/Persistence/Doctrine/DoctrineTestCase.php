<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Persistence\Doctrine;

use App\Infrastructure\Persistence\Doctrine\Entity\Agent;
use App\Infrastructure\Persistence\Doctrine\Entity\ChatConversation;
use App\Infrastructure\Persistence\Doctrine\Entity\Context;
use App\Infrastructure\Persistence\Doctrine\Entity\Instruction;
use App\Infrastructure\Persistence\Doctrine\Entity\Job;
use App\Infrastructure\Persistence\Doctrine\Entity\Model;
use App\Infrastructure\Persistence\Doctrine\Entity\Personnality;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Runs against the real test database (app_test). Each test is wrapped in a
 * transaction rolled back at the end by dama/doctrine-test-bundle.
 */
abstract class DoctrineTestCase extends KernelTestCase
{
    protected ManagerRegistry $registry;
    protected EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        self::bootKernel();

        $registry = static::getContainer()->get('doctrine');
        self::assertInstanceOf(ManagerRegistry::class, $registry);
        $this->registry = $registry;

        $entityManager = $registry->getManager();
        self::assertInstanceOf(EntityManagerInterface::class, $entityManager);
        $this->entityManager = $entityManager;
    }

    /**
     * Writes the entities, then empties the identity map so that the
     * repository under test really reads from the database.
     */
    protected function store(object ...$entities): void
    {
        foreach ($entities as $entity) {
            $this->entityManager->persist($entity);
        }
        $this->entityManager->flush();
        $this->entityManager->clear();
    }

    protected function aModel(string $version = 'qwen3.5:0.8b'): Model
    {
        return new Model()
            ->setCode('qwen3')
            ->setName('Qwen')
            ->setDescription('Modèle de test')
            ->setVersion($version)
            ->setIsActive(true);
    }

    protected function aConversation(Model $model, string $title = 'Conversation de test'): ChatConversation
    {
        return new ChatConversation($model)
            ->setTitle($title)
            ->setCreatedAt(new \DateTimeImmutable('2026-12-01 10:00:00'));
    }

    protected function anAgent(string $code, Model $model): Agent
    {
        return new Agent()
            ->setCode($code)
            ->setName('Agent ' . $code)
            ->setDescription('Agent de test')
            ->setIsActive(true)
            ->setModel($model);
    }

    /**
     * @template T of Context|Instruction|Job|Personnality
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    protected function aPrompt(string $class, string $name, string $prompt): object
    {
        return new $class()
            ->setCode(strtolower($name))
            ->setName($name)
            ->setDescription('Description de ' . $name)
            ->setPrompt($prompt)
            ->setIsActive(true);
    }
}
