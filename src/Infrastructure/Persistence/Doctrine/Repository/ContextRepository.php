<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Infrastructure\Persistence\Doctrine\Entity\Context;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * REPOSITORY DOCTRINE de l'entité Context, généré par MakerBundle.
 *
 * Couche : Infrastructure. Utilisé par aucun cas d'usage pour l'instant : il
 * existe parce que l'entité le déclare (`repositoryClass`). Il deviendra un
 * adapter le jour où un port de l'Application aura besoin de lire ces données.
 *
 * `@extends ServiceEntityRepository<Context>` indique à PHPStan que ce
 * repository renvoie des Context (ex. find() renvoie ?Context).
 *
 * @extends ServiceEntityRepository<Context>
 */
final class ContextRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Context::class);
    }
}
