<?php

declare(strict_types=1);

namespace App\Tests\Fake;

use App\Application\Chat\Exception\ChatModelException;
use App\Application\Chat\Interface\ChatModelApiInterface;

final class FakeChatModelApi implements ChatModelApiInterface
{
    /** @var list<array{model: string, prompt: string, question: string}> */
    public array $calls = [];

    private ?ChatModelException $failure = null;

    public function __construct(private readonly string $answer = 'réponse de test') {}

    /**
     * Every following call throws this exception, as an unavailable model would.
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
