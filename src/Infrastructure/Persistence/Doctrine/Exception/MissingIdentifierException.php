<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Exception;

/**
 * EXCEPTION : une entité lue depuis la base n'a pas d'identifiant.
 *
 * Ce cas est « impossible » (la base attribue toujours un id) : s'il arrive,
 * c'est un bug de programmation, d'où l'héritage de \LogicException.
 *
 * Couche : Infrastructure, parce que l'id nullable est un détail de Doctrine.
 * Levée par : AgentRepository, ChatConversationRepository.
 */
final class MissingIdentifierException extends \LogicException
{
    /**
     * `class-string` : PHPStan vérifie qu'on passe bien un nom de classe
     * (ex. DoctrineAgent::class), pas n'importe quelle chaîne.
     *
     * @param class-string $entityClass
     */
    public static function forEntity(string $entityClass): self
    {
        return new self(sprintf('A persisted "%s" must have an identifier.', $entityClass));
    }
}
