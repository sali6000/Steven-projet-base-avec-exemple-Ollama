<?php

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
