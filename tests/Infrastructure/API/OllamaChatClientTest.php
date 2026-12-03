<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\API;

use App\Application\Chat\Exception\ChatModelUnreachableException;
use App\Application\Chat\Exception\InvalidChatModelResponseException;
use App\Infrastructure\API\OllamaChatClient;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\JsonMockResponse;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * TEST DE L'ADAPTER Ollama, sans Ollama.
 *
 * MockHttpClient remplace le vrai client HTTP : il renvoie la réponse
 * préparée par le test (MockResponse) et garde la requête envoyée. On vérifie
 * ainsi le format envoyé à Ollama, et la traduction de chaque erreur
 * technique (réseau, HTTP, JSON) en exception du port.
 */
final class OllamaChatClientTest extends TestCase
{
    public function testSendsTheConversationAndReturnsTheAnswer(): void
    {
        $response = new JsonMockResponse(['message' => ['content' => 'Bonjour !']]);
        $client = $this->clientAnswering($response);

        $answer = $client->ask('qwen3.5:0.8b', 'Tu es prudent.', 'Salut');

        self::assertSame('Bonjour !', $answer);
        self::assertSame('POST', $response->getRequestMethod());
        self::assertSame('http://ollama.test/api/chat', $response->getRequestUrl());

        $body = json_decode($response->getRequestOptions()['body'], true, flags: \JSON_THROW_ON_ERROR);
        self::assertSame('qwen3.5:0.8b', $body['model']);
        self::assertSame(
            [
                ['role' => 'system', 'content' => 'Tu es prudent.'],
                ['role' => 'user', 'content' => 'Salut'],
            ],
            $body['messages'],
        );
    }

    public function testFailsWhenOllamaCannotBeReached(): void
    {
        $client = $this->clientAnswering(new MockResponse('', ['error' => 'Connection refused']));

        $this->expectException(ChatModelUnreachableException::class);

        $client->ask('qwen3.5:0.8b', 'prompt', 'question');
    }

    public function testFailsWhenOllamaAnswersWithAnHttpError(): void
    {
        $client = $this->clientAnswering(new MockResponse('', ['http_code' => 500]));

        $this->expectException(ChatModelUnreachableException::class);

        $client->ask('qwen3.5:0.8b', 'prompt', 'question');
    }

    public function testFailsWhenTheResponseIsNotJson(): void
    {
        $client = $this->clientAnswering(new MockResponse('not json'));

        $this->expectException(InvalidChatModelResponseException::class);

        $client->ask('qwen3.5:0.8b', 'prompt', 'question');
    }

    public function testFailsWhenTheResponseHasNoTextContent(): void
    {
        $client = $this->clientAnswering(new JsonMockResponse(['message' => ['role' => 'assistant']]));

        $this->expectException(InvalidChatModelResponseException::class);

        $client->ask('qwen3.5:0.8b', 'prompt', 'question');
    }

    private function clientAnswering(MockResponse $response): OllamaChatClient
    {
        return new OllamaChatClient(new MockHttpClient($response), 'http://ollama.test/');
    }
}
