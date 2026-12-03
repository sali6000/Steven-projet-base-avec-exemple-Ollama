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
 * CLASSE DE BASE des tests de repositories Doctrine.
 *
 * Ces tests utilisent la VRAIE base de test (app_test) : c'est le seul moyen
 * de vérifier que le mapping et les requêtes fonctionnent vraiment.
 * dama/doctrine-test-bundle ouvre une transaction avant chaque test et
 * l'annule à la fin : la base redevient vide, et les tests ne se gênent pas.
 *
 * Elle fournit aussi des petites fabriques (aModel, aConversation, anAgent,
 * aPrompt) : chaque test crée lui-même ses données, sans les fixtures, pour
 * qu'on voie dans le test tout ce dont il dépend.
 *
 * `abstract` : elle ne contient aucun test, elle sert seulement de parent.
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
     * Enregistre les entités, puis vide la mémoire de Doctrine (clear()).
     * Sans clear(), Doctrine rendrait les objets déjà en mémoire au lieu de
     * relire la base : le test ne prouverait pas que la lecture fonctionne.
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
     * Crée un Context, une Instruction, un Job ou une Personnality : ces quatre
     * entités ont les mêmes champs. @template dit à PHPStan que l'objet
     * renvoyé est de la classe demandée.
     *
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
