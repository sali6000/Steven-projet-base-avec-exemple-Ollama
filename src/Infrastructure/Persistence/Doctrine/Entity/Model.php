<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Entity;

use App\Infrastructure\Persistence\Doctrine\Exception\ConversationStillLinkedException;
use App\Infrastructure\Persistence\Doctrine\Repository\ModelRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ModelRepository::class)]
class Model
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private string $code;

    #[ORM\Column(length: 100)]
    private string $name;

    #[ORM\Column(length: 500)]
    private string $description;

    #[ORM\Column(length: 50)]
    private string $version;

    #[ORM\Column]
    private bool $isActive;

    /**
     * @var Collection<int, Agent>
     */
    #[ORM\OneToMany(targetEntity: Agent::class, mappedBy: 'Model')]
    private Collection $agents;

    /**
     * @var Collection<int, ChatConversation>
     */
    #[ORM\OneToMany(targetEntity: ChatConversation::class, mappedBy: 'model')]
    private Collection $chatConversations;

    public function __construct()
    {
        $this->agents = new ArrayCollection();
        $this->chatConversations = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public function setVersion(string $version): static
    {
        $this->version = $version;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    /**
     * @return Collection<int, Agent>
     */
    public function getAgents(): Collection
    {
        return $this->agents;
    }

    public function addAgent(Agent $agent): static
    {
        if (!$this->agents->contains($agent)) {
            $this->agents->add($agent);
            $agent->setModel($this);
        }

        return $this;
    }

    public function removeAgent(Agent $agent): static
    {
        if ($this->agents->removeElement($agent)) {
            // set the owning side to null (unless already changed)
            if ($agent->getModel() === $this) {
                $agent->setModel(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ChatConversation>
     */
    public function getChatConversations(): Collection
    {
        return $this->chatConversations;
    }

    public function addChatConversation(ChatConversation $chatConversation): static
    {
        if (!$this->chatConversations->contains($chatConversation)) {
            $this->chatConversations->add($chatConversation);
            $chatConversation->setModel($this);
        }

        return $this;
    }

    public function removeChatConversation(ChatConversation $chatConversation): static
    {
        if ($chatConversation->getModel() === $this) {
            throw ConversationStillLinkedException::toItsModel();
        }

        $this->chatConversations->removeElement($chatConversation);

        return $this;
    }
}
