<?php

declare(strict_types=1);

namespace App\Application\Chat\Interface;

use App\Application\Chat\Exception\ChatModelException;

/**
 * PORT : « j'ai besoin de poser une question à un modèle d'IA ».
 *
 * Couche : Application. Utilisé par : SendMessageToAgents.
 * Implémenté par : OllamaChatClient (appel HTTP à Ollama, en production) et
 * FakeChatModelApi (réponse fixe, dans les tests).
 *
 * C'est ce port qui rend le fournisseur d'IA remplaçable : pour passer
 * d'Ollama à un autre service, on écrit un nouvel adapter qui implémente
 * cette interface, sans toucher au cas d'usage.
 */
interface ChatModelApiInterface
{
    /**
     * $prompt est le prompt système de l'agent, $question celle de
     * l'utilisateur ; la méthode renvoie le texte de la réponse.
     *
     * @throws ChatModelException si le modèle ne peut pas répondre. Le contrat
     *         est écrit ici, dans le port : tout adapter doit traduire ses
     *         erreurs techniques (HTTP, JSON…) en ChatModelException, pour que
     *         l'appelant n'ait pas à connaître la technologie utilisée.
     */
    public function ask(string $modelAi, string $prompt, string $question): string;
}
