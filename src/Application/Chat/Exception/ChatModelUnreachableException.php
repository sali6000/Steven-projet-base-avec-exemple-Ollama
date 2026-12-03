<?php

declare(strict_types=1);

namespace App\Application\Chat\Exception;

final class ChatModelUnreachableException extends ChatModelException
{
    public static function because(\Throwable $previous): self
    {
        return new self('The chat model could not be reached or answered with an HTTP error.', 0, $previous);
    }
}
