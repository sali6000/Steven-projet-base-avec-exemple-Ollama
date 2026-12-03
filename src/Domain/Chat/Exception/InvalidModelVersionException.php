<?php

declare(strict_types=1);

namespace App\Domain\Chat\Exception;

final class InvalidModelVersionException extends \InvalidArgumentException
{
    public static function blank(): self
    {
        return new self('A model version cannot be blank.');
    }
}
