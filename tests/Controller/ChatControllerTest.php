<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Application\Agent\Dto\AgentJobPromptData;
use App\Application\Agent\Dto\AgentPromptData;
use App\Application\Chat\Exception\InvalidChatModelResponseException;
use App\Domain\Chat\ChatConversation;
use App\Domain\Chat\ChatMessage;
use App\Domain\Chat\ModelVersion;
use App\Tests\Fake\FakeChatModelApi;
use App\Tests\Fake\InMemoryAgentRepository;
use App\Tests\Fake\InMemoryChatConversationRepository;
use App\Tests\Fake\InMemoryChatMessageRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * The whole HTTP stack, with the ports wired to the in-memory fakes
 * (see when@test in config/services.yaml): no database, no Ollama.
 */
final class ChatControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private InMemoryChatMessageRepository $messages;
    private FakeChatModelApi $ai;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        // Keep the same container, hence the same fakes, across requests.
        $this->client->disableReboot();

        $this->service(InMemoryChatConversationRepository::class)->add(new ChatConversation(
            id: 1,
            title: 'Conversation de test',
            createdAt: new \DateTimeImmutable('2026-12-01 10:00:00'),
            modelVersion: new ModelVersion('qwen3.5:0.8b'),
        ));

        // Codes from the app.chat.agent_codes parameter.
        $agents = $this->service(InMemoryAgentRepository::class);
        $agents->add('agent_test', $this->anAgent(10, 'Développeur web'));
        $agents->add('orne', $this->anAgent(20, 'Cuisinier'));

        $this->messages = $this->service(InMemoryChatMessageRepository::class);
        $this->ai = $this->service(FakeChatModelApi::class);
    }

    public function testShowsTheFormOfAConversation(): void
    {
        $this->client->request('GET', '/conversations/1');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[name="chat[question]"]');
    }

    public function testAnswersNotFoundForAnUnknownConversation(): void
    {
        $this->client->request('GET', '/conversations/99');

        self::assertResponseStatusCodeSame(404);
    }

    public function testShowsTheAnswerOfEachAgent(): void
    {
        $this->askQuestion('Bonjour');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', 'Agent 10');
        self::assertSelectorTextContains('body', 'Agent 20');
        self::assertSelectorTextContains('body', 'réponse de test');
        self::assertCount(3, $this->messages->all());
    }

    public function testRejectsABlankQuestion(): void
    {
        $this->askQuestion('');

        self::assertResponseStatusCodeSame(422);
        self::assertSame([], $this->messages->all());
        self::assertSame([], $this->ai->calls);
    }

    public function testExplainsThatTheAgentsAreUnavailableWhenTheModelFails(): void
    {
        $this->ai->failWith(InvalidChatModelResponseException::missingContent());

        $this->askQuestion('Bonjour');

        self::assertResponseStatusCodeSame(503);
        self::assertSelectorTextContains('body', 'Les agents IA ne sont pas disponibles');
        // Current behavior: the question is saved before the agents are asked.
        self::assertSame(
            ['me'],
            array_map(static fn(ChatMessage $message): string => $message->author, $this->messages->all()),
        );
    }

    private function askQuestion(string $question): void
    {
        $crawler = $this->client->request('GET', '/conversations/1');
        $form = $crawler->selectButton('Envoyer')->form(['chat[question]' => $question]);

        $this->client->submit($form);
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $id
     *
     * @return T
     */
    private function service(string $id): object
    {
        $service = static::getContainer()->get($id);
        self::assertInstanceOf($id, $service);

        return $service;
    }

    private function anAgent(int $id, string $jobName): AgentPromptData
    {
        return new AgentPromptData(
            agentId: $id,
            name: 'Agent ' . $id,
            jobs: [new AgentJobPromptData($jobName, 'description', 'Tu es ' . $jobName)],
            personalities: [],
            rules: [],
            contexts: [],
        );
    }
}
