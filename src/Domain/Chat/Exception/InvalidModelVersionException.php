<?php

declare(strict_types=1);

namespace App\Domain\Chat\Exception;

/**
 * EXCEPTION : une version de modèle vide a été fournie.
 *
 * Couche : Domain, parce que la règle « une version n'est jamais vide »
 * appartient au métier. Levée par : ModelVersion.
 *
 * Elle hérite de \InvalidArgumentException (exception standard de PHP pour
 * « argument invalide ») : un code qui attrape cette famille générale
 * l'attrape aussi. Mais on ne lance jamais l'exception générale elle-même :
 * le nom précis dit exactement ce qui s'est passé.
 */
final class InvalidModelVersionException extends \InvalidArgumentException
{
    /**
     * Constructeur nommé : on écrit `InvalidModelVersionException::blank()`,
     * qui se lit comme une phrase, et le message est rédigé à un seul endroit.
     */
    public static function blank(): self
    {
        return new self('A model version cannot be blank.');
    }
}
