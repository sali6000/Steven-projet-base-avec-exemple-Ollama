<?php

declare(strict_types=1);

namespace App\Domain\Chat;

use App\Domain\Chat\Exception\InvalidModelVersionException;

final readonly class ModelVersion
{
    public function __construct(public string $value)
    {
        if ('' === trim($value)) {
            throw InvalidModelVersionException::blank();
        }
    }
}
