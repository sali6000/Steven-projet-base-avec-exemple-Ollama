<?php

declare(strict_types=1);

namespace App\Domain\Chat;

use App\Domain\Chat\Exception\InvalidModelVersionException;

/**
 * VALUE OBJECT : la version d'un modèle d'IA (ex. « qwen3.5:0.8b »).
 *
 * Rôle : garantir qu'une version de modèle est toujours valide. Un value
 * object est défini par sa valeur et refuse d'exister s'il est invalide :
 * une fois qu'on tient un ModelVersion, on n'a plus besoin de vérifier qu'il
 * n'est pas vide. C'est plus sûr qu'une simple `string` passée partout.
 *
 * Couche : Domain. Utilisé par : ChatConversation, puis SendMessageToAgents
 * qui transmet la version à Ollama.
 */
final readonly class ModelVersion
{
    public function __construct(public string $value)
    {
        // trim() retire les espaces : « '   ' » est refusé comme « '' ».
        if ('' === trim($value)) {
            throw InvalidModelVersionException::blank();
        }
    }
}
