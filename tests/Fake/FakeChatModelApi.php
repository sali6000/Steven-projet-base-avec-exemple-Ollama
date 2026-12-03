<?php

declare(strict_types=1);

namespace App\Tests\Fake;

use App\Application\Chat\Interface\ChatModelApiInterface;

final class FakeChatModelApi implements ChatModelApiInterface
{
    /** @var list<array{model: string, prompt: string, question: string}> */
    public array $calls = [];

    public function __construct(private readonly string $answer = 'réponse de test') {}

    public function ask(string $modelAi, string $prompt, string $question): string
    {
        $this->calls[] = ['model' => $modelAi, 'prompt' => $prompt, 'question' => $question];

        return $this->answer;
    }
}
