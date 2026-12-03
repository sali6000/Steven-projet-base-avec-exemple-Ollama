<?php

declare(strict_types=1);

namespace App\Domain\Chat;

/**
 * OBJET MÉTIER : une conversation entre l'utilisateur et des agents.
 *
 * Rôle : donner ce dont le chat a besoin pour fonctionner, notamment la
 * version du modèle d'IA à interroger (ModelVersion).
 *
 * Couche : Domain. Créé par : ChatConversationRepository (depuis la base).
 * Utilisé par : SendMessageToAgents et ChatController.
 *
 * L'id est un entier attribué par la base. On ne sait donc pas encore créer
 * une conversation qui n'est pas enregistrée : la décision de passer à un
 * UUID est écrite dans docs/01-vision.md.
 */
final readonly class ChatConversation
{
    public function __construct(
        public int $id,
        public string $title,
        public \DateTimeImmutable $createdAt,
        public ModelVersion $modelVersion,
    ) {}
}
