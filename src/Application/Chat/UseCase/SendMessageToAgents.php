<?php

declare(strict_types=1);

namespace App\Application\Chat\UseCase;

use App\Application\Agent\Dto\AgentJobPromptData;
use App\Application\Agent\Dto\AgentPersonalityPromptData;
use App\Application\Agent\Exception\AgentNotFoundException;
use App\Application\Agent\Interface\AgentRepositoryInterface;
use App\Application\Chat\Dto\AgentAnswer;
use App\Application\Chat\Exception\ChatModelException;
use App\Application\Chat\Exception\ConversationNotFoundException;
use App\Application\Chat\Interface\ChatConversationRepositoryInterface;
use App\Application\Chat\Interface\ChatMessageRepositoryInterface;
use App\Application\Chat\Interface\ChatModelApiInterface;
use App\Domain\Chat\ChatMessage;
use Psr\Clock\ClockInterface;

final class SendMessageToAgents
{
    public function __construct(
        private AgentRepositoryInterface $agents,
        private ChatConversationRepositoryInterface $conversations,
        private ChatMessageRepositoryInterface $chatMessage,
        private ChatModelApiInterface $ai,
        private ClockInterface $clock,
    ) {}

    /**
     * @param list<string> $agentCodes
     * @return list<AgentAnswer>
     *
     * @throws ConversationNotFoundException
     * @throws AgentNotFoundException
     * @throws ChatModelException
     */
    public function execute(
        int $conversationId,
        string $content,
        array $agentCodes,
    ): array {
        // Charger et vérifier les éléments nécessaires avant d'enregistrer la question.
        $conversation = $this->conversations->findById($conversationId);
        if ($conversation === null) {
            throw ConversationNotFoundException::withId($conversationId);
        }

        $agents = [];
        foreach ($agentCodes as $agentCode) {
            $agent = $this->agents->findSpecialistByCode($agentCode);
            if ($agent === null) {
                throw AgentNotFoundException::withCode($agentCode);
            }

            $agents[] = $agent;
        }

        $this->saveMessage($conversation->id, $content, author: 'me');

        $results = [];

        foreach ($agents as $agent) {
            $prompt = sprintf(
                "Tu es un spécialiste : %s.\n"
                . "Ta mission : %s.\n"
                . "Ton style de réponse : %s.\n"
                . "Règles supplémentaires : %s.\n\n"
                . "Contexte de l'utilisateur : %s",
                implode(', ', array_map(
                    fn(AgentJobPromptData $job): string => $job->name,
                    $agent->jobs,
                )),
                implode(', ', array_map(
                    fn(AgentJobPromptData $job): string => $job->prompt,
                    $agent->jobs,
                )),
                implode(', ', array_map(
                    fn(AgentPersonalityPromptData $personality): string => $personality->prompt,
                    $agent->personalities,
                )),
                implode(', ', $agent->rules),
                implode(', ', $agent->contexts),
            );

            $answer = $this->ai->ask($conversation->modelVersion->value, $prompt, $content);

            $this->saveMessage($conversation->id, $answer, 'agent', $agent->agentId);

            $results[] = new AgentAnswer($agent, $answer);
        }

        return $results;
    }

    private function saveMessage(
        int $conversationId,
        string $content,
        string $author,
        ?int $agentId = null,
    ): void {
        $message = new ChatMessage(
            content: $content,
            author: $author,
            createdAt: $this->clock->now(),
            conversationId: $conversationId,
            agentId: $agentId,
        );

        $this->chatMessage->persistMessage($message);
    }
}
