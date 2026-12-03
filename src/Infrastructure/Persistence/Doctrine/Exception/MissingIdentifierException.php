<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Exception;

/**
 * An entity loaded from the database has no identifier: a programming error.
 */
final class MissingIdentifierException extends \LogicException
{
    /**
     * @param class-string $entityClass
     */
    public static function forEntity(string $entityClass): self
    {
        return new self(sprintf('A persisted "%s" must have an identifier.', $entityClass));
    }
}
