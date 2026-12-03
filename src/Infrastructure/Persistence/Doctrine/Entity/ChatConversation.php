<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Entity;

use App\Infrastructure\Persistence\Doctrine\Repository\ChatConversationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * ENTITÉ DOCTRINE : une conversation (table `chat_conversation`), liée au
 * modèle d'IA à interroger et à ses messages.
 *
 * Couche : Infrastructure. Lue par : ChatConversationRepository, qui la
 * traduit en Domain\Chat\ChatConversation. Créée aujourd'hui uniquement par
 * les fixtures.
 */
#[ORM\Entity(repositoryClass: ChatConversationRepository::class)]
class ChatConversation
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
    #[ORM\Column(length: 100)]
    private string $title;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    /**
     * @var Collection<int, ChatMessage>
     */
    #[ORM\OneToMany(targetEntity: ChatMessage::class, mappedBy: 'conversation')]
    private Collection $chatMessages;

    // Une conversation a toujours un modèle (`nullable: false`) : il est donc
    // exigé par le constructeur, pour qu'aucun objet ne puisse exister sans.
    #[ORM\ManyToOne(inversedBy: 'chatConversations')]
    #[ORM\JoinColumn(nullable: false)]
    private Model $model;

    public function __construct(Model $model)
    {
        $this->chatMessages = new ArrayCollection();
        $this->model = $model;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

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

    /**
     * @return Collection<int, ChatMessage>
     */
    public function getChatMessages(): Collection
    {
        return $this->chatMessages;
    }

    // add…/remove… (générées par MakerBundle) mettent à jour les deux côtés
    // de la relation conversation ↔ message.
    public function addChatMessage(ChatMessage $chatMessage): static
    {
        if (!$this->chatMessages->contains($chatMessage)) {
            $this->chatMessages->add($chatMessage);
            $chatMessage->setConversation($this);
        }

        return $this;
    }

    public function removeChatMessage(ChatMessage $chatMessage): static
    {
        if ($this->chatMessages->removeElement($chatMessage)) {
            // set the owning side to null (unless already changed)
            if ($chatMessage->getConversation() === $this) {
                $chatMessage->setConversation(null);
            }
        }

        return $this;
    }

    public function getModel(): Model
    {
        return $this->model;
    }

    public function setModel(Model $model): static
    {
        $this->model = $model;

        return $this;
    }
}
