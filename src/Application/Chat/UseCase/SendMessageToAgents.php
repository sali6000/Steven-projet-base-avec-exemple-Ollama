<?php

declare(strict_types=1);

namespace App\Application\Chat\UseCase;

use App\Application\Agent\Exception\AgentNotFoundException;
use App\Application\Agent\Interface\AgentRepositoryInterface;
use App\Application\Chat\Dto\AgentAnswer;
use App\Application\Chat\Exception\ChatModelException;
use App\Application\Chat\Exception\ConversationNotFoundException;
use App\Application\Chat\Interface\ChatConversationRepositoryInterface;
use App\Application\Chat\Interface\ChatMessageRepositoryInterface;
use App\Application\Chat\Interface\ChatModelApiInterface;
use App\Domain\Chat\ChatMessage;
use App\Domain\Chat\MessageAuthor;
use Psr\Clock\ClockInterface;

/**
 * CAS D'USAGE : envoyer la question de l'utilisateur à plusieurs agents IA,
 * et enregistrer la question et chaque réponse.
 *
 * Rôle : orchestrer, dans le bon ordre. Ce cas d'usage ne sait ni lire la
 * base, ni appeler Ollama, ni quelle heure il est : il reçoit tout cela par
 * son constructeur, sous forme de ports (interfaces). Symfony branche les
 * vraies implémentations en production, les tests branchent des faux. C'est
 * ce qui permet de le tester sans base, sans réseau et à heure fixe.
 *
 * Couche : Application. Utilisé par : ChatController.
 * Le trajet complet est décrit dans docs/03-guide-du-code.md.
 */
final class SendMessageToAgents
{
    /**
     * Chaque paramètre est un port ; Symfony choisit automatiquement
     * l'implémentation grâce à l'autowiring (voir config/services.yaml).
     * $clock vient du standard PSR-20 : demander l'heure à un objet plutôt
     * qu'à `new \DateTimeImmutable()` permet aux tests de fixer l'heure.
     */
    public function __construct(
        private AgentRepositoryInterface $agents,
        private ChatConversationRepositoryInterface $conversations,
        private ChatMessageRepositoryInterface $chatMessage,
        private ChatModelApiInterface $ai,
        private ClockInterface $clock,
    ) {}

    /**
     * Les @throws listent les trois façons dont ce cas d'usage peut échouer ;
     * ChatController décide quoi en faire (404, 503, ou laisser l'erreur).
     *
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
        // 1. On vérifie TOUT avant d'enregistrer quoi que ce soit : si un agent
        //    n'existe pas, on ne veut pas laisser une question orpheline en base.
        $conversation = $this->conversations->findById($conversationId);
        if ($conversation === null) {
            throw ConversationNotFoundException::withId($conversationId);
        }

        $agents = [];
        foreach ($agentCodes as $agentCode) {
            $agent = $this->agents->findByCode($agentCode);
            if ($agent === null) {
                throw AgentNotFoundException::withCode($agentCode);
            }

            $agents[] = $agent;
        }

        // 2. La question est enregistrée AVANT d'interroger les agents. Si le
        //    modèle échoue ensuite, elle reste donc en base sans réponse :
        //    comportement à confirmer (voir « À vérifier », docs/02-etat-actuel.md).
        $this->saveMessage($conversation->id, $content, author: MessageAuthor::User);

        $results = [];

        // 3. Un appel au modèle par agent, chacun avec son propre prompt système
        //    (construit par le Domain : Agent::systemPrompt()).
        foreach ($agents as $agent) {
            $answer = $this->ai->ask($conversation->modelVersion->value, $agent->systemPrompt(), $content);

            $this->saveMessage($conversation->id, $answer, MessageAuthor::Agent, $agent->id);

            $results[] = new AgentAnswer($agent, $answer);
        }

        return $results;
    }

    /**
     * Construit le message du Domain, daté par l'horloge, et le confie au port
     * d'enregistrement. $agentId est null pour la question de l'utilisateur.
     */
    private function saveMessage(
        int $conversationId,
        string $content,
        MessageAuthor $author,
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
