<?php

declare(strict_types=1);

namespace App\Domain\Chat;

/**
 * OBJET MÉTIER : un message de conversation, question ou réponse.
 *
 * Rôle : porter le texte, son auteur ('me' pour l'utilisateur, 'agent' pour
 * une réponse) et sa date.
 *
 * Couche : Domain. Créé par : SendMessageToAgents.
 * Enregistré par : ChatMessageRepository.
 *
 * Pourquoi des ids (conversationId, agentId) et pas les objets
 * ChatConversation et Agent ? Un message n'a besoin que de savoir À QUI il se
 * rattache, pas de transporter toute la conversation ou tout l'agent. C'est
 * la règle « un concept en référence un autre par son identité » de
 * CLAUDE.md : les objets restent petits et indépendants.
 */
final readonly class ChatMessage
{
    public function __construct(
        public string $content,
        public string $author,
        public \DateTimeImmutable $createdAt,
        public int $conversationId,
        public ?int $agentId = null,
    ) {}
}
