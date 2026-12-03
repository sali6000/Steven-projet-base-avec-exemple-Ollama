<?php

declare(strict_types=1);

namespace App\Domain\Chat;

final readonly class ModelVersion
{
    public function __construct(public string $value)
    {
        if ('' === trim($value)) {
            throw new \InvalidArgumentException('La version du modèle ne peut pas être vide.');
        }
    }
}
