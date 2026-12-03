<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Entity;

use App\Domain\Chat\MessageAuthor;
use App\Infrastructure\Persistence\Doctrine\Repository\ChatMessageRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * ENTITÉ DOCTRINE : un message enregistré (table `chat_message`), question de
 * l'utilisateur ou réponse d'un agent.
 *
 * Couche : Infrastructure. Écrite par : ChatMessageRepository, à partir d'un
 * Domain\Chat\ChatMessage.
 */
#[ORM\Entity(repositoryClass: ChatMessageRepository::class)]
class ChatMessage
{
    // Identifiant attribué par la base au premier enregistrement (flush) :
    // il vaut null avant, d'où `?int` et `= null`. C'est la seule propriété
    // nullable « par nature » ; PHPStan (phpstan-doctrine) le sait.
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Colonnes obligatoires (NOT NULL en base) : typées sans `?` et sans valeur
    // par défaut, pour que le type PHP dise la même chose que la base. La
    // propriété reste « non initialisée » tant que son setter n'est pas appelé ;
    // Doctrine sait la remplir directement en lisant la base.
    #[ORM\Column(type: 'text')]
    private string $content;

    // enumType : Doctrine convertit lui-même l'enum en texte à l'écriture
    // ('me', 'agent') et le texte en enum à la lecture. La colonne reste un
    // VARCHAR(50) : aucune migration, et les anciens messages restent lisibles.
    #[ORM\Column(length: 50, enumType: MessageAuthor::class)]
    private MessageAuthor $author;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    // L'agent est null pour une question de l'utilisateur. La conversation est nullable en base, bien qu'un message
    // en ait toujours une en pratique.
    #[ORM\ManyToOne(inversedBy: 'chatMessages')]
    private ?ChatConversation $conversation = null;

    #[ORM\ManyToOne(inversedBy: 'chatMessages')]
    private ?Agent $agent = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getAuthor(): MessageAuthor
    {
        return $this->author;
    }

    public function setAuthor(MessageAuthor $author): static
    {
        $this->author = $author;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getConversation(): ?ChatConversation
    {
        return $this->conversation;
    }

    public function setConversation(?ChatConversation $conversation): static
    {
        $this->conversation = $conversation;

        return $this;
    }

    public function getAgent(): ?Agent
    {
        return $this->agent;
    }

    public function setAgent(?Agent $agent): static
    {
        $this->agent = $agent;

        return $this;
    }
}
