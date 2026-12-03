<?php

declare(strict_types=1);

namespace App\Application\Agent\Exception;

final class AgentNotFoundException extends \RuntimeException
{
    public static function withCode(string $code): self
    {
        return new self(sprintf('Agent "%s" not found.', $code));
    }
}
