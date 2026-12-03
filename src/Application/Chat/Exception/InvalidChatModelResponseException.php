<?php

declare(strict_types=1);

namespace App\Application\Chat\Exception;

/**
 * EXCEPTION : le modèle a répondu, mais sa réponse est inutilisable (pas du
 * JSON, ou pas de texte dedans).
 *
 * Couche : Application. Levée par : OllamaChatClient.
 * Cas de : ChatModelException. Séparée de ChatModelUnreachableException parce
 * que la cause diffère : réessayer peut résoudre une panne réseau, pas une
 * réponse mal formée.
 */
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
