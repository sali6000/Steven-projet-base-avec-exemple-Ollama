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

final class OllamaChatClient implements ChatModelApiInterface
{
    public function __construct(
        private HttpClientInterface $httpClient,
        #[Autowire('%env(OLLAMA_BASE_URL)%')]
        private string $baseUrl,
    ) {}

    public function ask(string $modelAi, string $prompt, string $question): string
    {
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
                        'think' => false,
                        'stream' => false,
                        'options' => ['num_predict' => 256],
                    ],
                    'timeout' => 600,
                    'max_duration' => 600,
                ],
            )->toArray();
        } catch (TransportExceptionInterface|HttpExceptionInterface $e) {
            throw ChatModelUnreachableException::because($e);
        } catch (DecodingExceptionInterface $e) {
            throw InvalidChatModelResponseException::undecodable($e);
        }

        $content = $data['message']['content'] ?? null;
        if (!\is_string($content)) {
            throw InvalidChatModelResponseException::missingContent();
        }

        return $content;
    }
}
