<?php

declare(strict_types=1);

namespace App\Infrastructure\API;

use App\Application\Chat\Exception\ChatModelUnreachableException;
use App\Application\Chat\Exception\InvalidChatModelResponseException;
use App\Application\Chat\Interface\ChatModelApiInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\Exception\DecodingExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\HttpExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * ADAPTER : pose une question à un modèle d'IA servi par Ollama, en HTTP.
 *
 * Rôle : implémenter le port ChatModelApiInterface. Toute la connaissance
 * d'Ollama (adresse, format JSON, options) est ici et nulle part ailleurs :
 * changer de fournisseur, c'est écrire un autre adapter de ce port.
 *
 * Couche : Infrastructure. Branché sur le port dans config/services.yaml.
 * Testé sans réseau par tests/Infrastructure/API/OllamaChatClientTest.php,
 * grâce à MockHttpClient (un faux serveur HTTP).
 */
final class OllamaChatClient implements ChatModelApiInterface
{
    public function __construct(
        private HttpClientInterface $httpClient,
        // L'adresse d'Ollama vient d'une variable d'environnement (fichier
        // .env ou environnement du serveur), pas du code : elle change d'une
        // machine à l'autre sans modifier le PHP.
        #[Autowire('%env(OLLAMA_BASE_URL)%')]
        private string $baseUrl,
    ) {}

    public function ask(string $modelAi, string $prompt, string $question): string
    {
        // Format attendu par l'API /api/chat d'Ollama : le prompt de l'agent
        // en message « system », la question en message « user ».
        try {
            $data = $this->httpClient->request(
                'POST',
                rtrim($this->baseUrl, '/') . '/api/chat',
                [
                    'json' => [
                        'model' => $modelAi,
                        'messages' => [
                            ['role' => 'system', 'content' => $prompt],
                            ['role' => 'user', 'content' => $question],
                        ],
                        // Pas de raisonnement affiché, réponse en un seul bloc
                        // (pas de flux), et au plus 256 « tokens » (morceaux de
                        // mots) générés, pour garder des réponses courtes.
                        'think' => false,
                        'stream' => false,
                        'options' => ['num_predict' => 256],
                    ],
                    // Un modèle local peut être lent : jusqu'à 10 minutes.
                    'timeout' => 600,
                    'max_duration' => 600,
                ],
            )->toArray();
        } catch (TransportExceptionInterface|HttpExceptionInterface $e) {
            // On traduit les erreurs techniques du client HTTP de Symfony en
            // exceptions du port : le reste de l'application ne doit pas savoir
            // qu'il y a du HTTP derrière. L'erreur d'origine est gardée ($e).
            throw ChatModelUnreachableException::because($e);
        } catch (DecodingExceptionInterface $e) {
            throw InvalidChatModelResponseException::undecodable($e);
        }

        // On vérifie que la réponse contient bien du texte : avec
        // strict_types, renvoyer autre chose qu'une chaîne provoquerait une
        // erreur PHP moins claire que cette exception dédiée.
        $content = $data['message']['content'] ?? null;
        if (!\is_string($content)) {
            throw InvalidChatModelResponseException::missingContent();
        }

        return $content;
    }
}
