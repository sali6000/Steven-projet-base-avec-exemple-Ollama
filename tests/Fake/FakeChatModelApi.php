<?php

declare(strict_types=1);

namespace App\Tests\Fake;

use App\Application\Chat\Exception\ChatModelException;
use App\Application\Chat\Interface\ChatModelApiInterface;

/**
 * FAUX (test) : un modèle d'IA qui répond toujours la même phrase, sans
 * réseau ni Ollama.
 *
 * Il implémente le même port que OllamaChatClient : le cas d'usage ne voit
 * pas la différence. Il note chaque appel dans $calls, pour que le test
 * vérifie ce qui a été demandé (quel modèle, quel prompt, quelle question).
 *
 * Utilisé par : SendMessageToAgentsTest (créé avec `new`) et
 * ChatControllerTest (branché par `when@test` dans config/services.yaml).
 */
final class FakeChatModelApi implements ChatModelApiInterface
{
    /** @var list<array{model: string, prompt: string, question: string}> */
    public array $calls = [];

    private ?ChatModelException $failure = null;

    public function __construct(private readonly string $answer = 'réponse de test') {}

    /**
     * Les appels suivants lèveront cette exception, comme le ferait un modèle
     * indisponible : sert à tester le chemin d'erreur (page 503).
     */
    public function failWith(ChatModelException $failure): void
    {
        $this->failure = $failure;
    }

    public function ask(string $modelAi, string $prompt, string $question): string
    {
        $this->calls[] = ['model' => $modelAi, 'prompt' => $prompt, 'question' => $question];

        if ($this->failure !== null) {
            throw $this->failure;
        }

        return $this->answer;
    }
}
