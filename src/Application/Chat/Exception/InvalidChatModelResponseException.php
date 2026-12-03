<?php

declare(strict_types=1);

namespace App\Application\Chat\Exception;

final class InvalidChatModelResponseException extends ChatModelException
{
    public static function missingContent(): self
    {
        return new self('The chat model response contains no text content.');
    }

    public static function undecodable(\Throwable $previous): self
    {
        return new self('The chat model response could not be decoded.', 0, $previous);
    }
}
