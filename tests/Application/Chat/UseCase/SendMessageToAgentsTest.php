<?php

declare(strict_types=1);

namespace App\Tests\Application\Chat\UseCase;

use App\Application\Agent\Exception\AgentNotFoundException;
use App\Application\Chat\Exception\ConversationNotFoundException;
use App\Application\Chat\UseCase\SendMessageToAgents;
use App\Domain\Agent\Agent;
use App\Domain\Agent\Job;
use App\Domain\Agent\Personality;
use App\Domain\Chat\ChatConversation;
use App\Domain\Chat\ChatMessage;
use App\Domain\Chat\MessageAuthor;
use App\Domain\Chat\ModelVersion;
use App\Tests\Fake\FakeChatModelApi;
use App\Tests\Fake\InMemoryAgentRepository;
use App\Tests\Fake\InMemoryChatConversationRepository;
use App\Tests\Fake\InMemoryChatMessageRepository;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;

/**
 * TEST DE CAS D'USAGE : SendMessageToAgents, le cœur du chat.
 *
 * Tous les ports sont remplacés par des faux de tests/Fake : le test tourne
 * en quelques millisecondes, sans base ni Ollama, et peut lire ce que le cas
 * d'usage a enregistré ou demandé au modèle.
 * L'horloge est figée (MockClock) : la date des messages est connue
 * d'avance, donc vérifiable.
 *
 * Le premier test est découpé en « Préparer / Agir / Vérifier » (convention
 * de CLAUDE.md) ; les suivants suivent le même ordre.
 */
final class SendMessageToAgentsTest extends TestCase
{
    private InMemoryAgentRepository $agents;
    private InMemoryChatConversationRepository $conversations;
    private InMemoryChatMessageRepository $messages;
    private FakeChatModelApi $ai;
    private SendMessageToAgents $useCase;

    protected function setUp(): void
    {
        $this->agents = new InMemoryAgentRepository();
        $this->conversations = new InMemoryChatConversationRepository();
        $this->messages = new InMemoryChatMessageRepository();
        $this->ai = new FakeChatModelApi();

        $this->useCase = new SendMessageToAgents(
            $this->agents,
            $this->conversations,
            $this->messages,
            $this->ai,
            new MockClock('2026-12-03 14:30:00'),
        );
    }

    public function testSavesTheQuestionThenOneAnswerPerAgent(): void
    {
        // 1. Préparer : on met en place un petit monde en mémoire
        $this->conversations->add($this->aConversation(1));
        $this->agents->add('dev', $this->anAgent(10, 'Développeur web'));
        $this->agents->add('chef', $this->anAgent(20, 'Cuisinier'));

        // 2. Agir : on exécute le cas d'usage, une seule fois
        $results = $this->useCase->execute(1, 'Bonjour', ['dev', 'chef']);

        // 3. Vérifier : on compare ce qui s'est passé à ce qu'on attendait
        self::assertCount(2, $results);

        $saved = $this->messages->all();

        self::assertSame(
            [MessageAuthor::User, MessageAuthor::Agent, MessageAuthor::Agent],
            array_map(static fn(ChatMessage $message): MessageAuthor => $message->author, $saved),
        );

        self::assertCount(3, $saved);

        self::assertSame(MessageAuthor::User, $saved[0]->author);
        self::assertSame('Bonjour', $saved[0]->content);

        self::assertSame(MessageAuthor::Agent, $saved[1]->author);
        self::assertSame(10, $saved[1]->agentId);

        self::assertSame(MessageAuthor::Agent, $saved[2]->author);
        self::assertSame(20, $saved[2]->agentId);
    }

    public function testDatesEveryMessageWithTheCurrentTime(): void
    {
        $this->conversations->add($this->aConversation(1));
        $this->agents->add('dev', $this->anAgent(10, 'Développeur web'));

        $this->useCase->execute(1, 'Bonjour', ['dev']);

        self::assertEquals(
            [new \DateTimeImmutable('2026-12-03 14:30:00'), new \DateTimeImmutable('2026-12-03 14:30:00')],
            array_map(static fn(ChatMessage $message): \DateTimeImmutable => $message->createdAt, $this->messages->all()),
        );
    }

    public function testAsksTheModelOfTheConversationWithTheAgentSystemPrompt(): void
    {
        $this->conversations->add($this->aConversation(1));
        $agent = $this->anAgent(10, 'Développeur web');
        $this->agents->add('dev', $agent);

        $this->useCase->execute(1, 'Bonjour', ['dev']);

        self::assertCount(1, $this->ai->calls);
        self::assertSame('qwen3.5:0.8b', $this->ai->calls[0]['model']);
        self::assertSame('Bonjour', $this->ai->calls[0]['question']);
        self::assertSame($agent->systemPrompt(), $this->ai->calls[0]['prompt']);
    }

    public function testFailsWhenTheConversationDoesNotExist(): void
    {
        $this->agents->add('dev', $this->anAgent(10, 'Développeur web'));

        try {
            $this->useCase->execute(99, 'Bonjour', ['dev']);
            self::fail('Une exception était attendue.');
        } catch (ConversationNotFoundException) {
            self::assertSame([], $this->messages->all());
            self::assertSame([], $this->ai->calls);
        }
    }

    public function testSavesNothingWhenAnAgentDoesNotExist(): void
    {
        $this->conversations->add($this->aConversation(1));
        $this->agents->add('dev', $this->anAgent(10, 'Développeur web'));

        try {
            $this->useCase->execute(1, 'Bonjour', ['dev', 'inconnu']);
            self::fail('Une exception était attendue.');
        } catch (AgentNotFoundException) {
            self::assertSame([], $this->messages->all());
            self::assertSame([], $this->ai->calls);
        }
    }

    private function aConversation(int $id): ChatConversation
    {
        return new ChatConversation(
            id: $id,
            title: 'Conversation de test',
            createdAt: new \DateTimeImmutable('2026-12-01 10:00:00'),
            modelVersion: new ModelVersion('qwen3.5:0.8b'),
        );
    }

    private function anAgent(int $id, string $jobName): Agent
    {
        return new Agent(
            id: $id,
            name: 'Agent ' . $id,
            jobs: [new Job($jobName, 'description', 'Tu es ' . $jobName)],
            personalities: [new Personality('prudent', 'Reste prudent.')],
            rules: ['Sois bref'],
            contexts: ['Contexte de test'],
        );
    }
}
