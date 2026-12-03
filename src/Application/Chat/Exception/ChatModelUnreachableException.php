<?php

declare(strict_types=1);

namespace App\Application\Chat\Exception;

/**
 * EXCEPTION : le modèle n'a pas pu être joint (réseau, service arrêté) ou a
 * répondu par une erreur HTTP (ex. 404 modèle inconnu, 500).
 *
 * Couche : Application. Levée par : OllamaChatClient.
 * Cas de : ChatModelException (voir cette classe).
 */
final class ChatModelUnreachableException extends ChatModelException
{
    /**
     * $previous garde l'erreur technique d'origine (celle du client HTTP de
     * Symfony) : invisible pour l'utilisateur, mais présente dans les logs et
     * la page d'erreur de développement pour comprendre la vraie cause.
     */
    public static function because(\Throwable $previous): self
    {
        return new self('The chat model could not be reached or answered with an HTTP error.', 0, $previous);
    }
}
