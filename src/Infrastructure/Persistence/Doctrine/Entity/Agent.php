<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Entity;

use App\Infrastructure\Persistence\Doctrine\Repository\AgentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * ENTITÉ DOCTRINE : un agent IA, tel qu'il est enregistré en base (table
 * `agent`), avec ses liens vers ses métiers, personnalités, instructions et
 * contextes.
 *
 * Couche : Infrastructure. Lue par : AgentRepository, qui la traduit en
 * Domain\Agent\Agent. Le reste de l'application ne voit jamais cette classe :
 * c'est la règle « les entités Doctrine ne sortent jamais de l'Infrastructure ».
 *
 * Les propriétés de relation commencent par une majuscule ($Model, $Job…),
 * contrairement à la convention camelCase : reste de génération, à corriger
 * avec le renommage de Personnality (docs/02-etat-actuel.md). Ces noms sont
 * aussi utilisés dans les `mappedBy` des autres entités.
 */
#[ORM\Entity(repositoryClass: AgentRepository::class)]
class Agent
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
    #[ORM\Column(length: 50)]
    private string $code;

    #[ORM\Column(length: 100)]
    private string $name;

    #[ORM\Column(length: 500)]
    private string $description;

    #[ORM\Column]
    private bool $isActive;

    // Le modèle d'IA associé à l'agent. Nullable en base. Le chat utilise
    // aujourd'hui le modèle de la CONVERSATION, pas celui-ci.
    #[ORM\ManyToOne(inversedBy: 'agents')]
    private ?Model $Model = null;

    // Relations plusieurs-à-plusieurs : un agent a plusieurs personnalités,
    // contextes, métiers et instructions, et chacun peut servir à plusieurs
    // agents. `inversedBy` fait de ce côté le côté « propriétaire » : c'est
    // lui que Doctrine enregistre dans les tables de liaison (agent_job…).
    // Collection est la liste de Doctrine ; elle se charge depuis la base
    // seulement quand on la lit (chargement « paresseux »).
    /**
     * @var Collection<int, Personnality>
     */
    #[ORM\ManyToMany(targetEntity: Personnality::class, inversedBy: 'agents')]
    private Collection $Personnality;

    /**
     * @var Collection<int, Context>
     */
    #[ORM\ManyToMany(targetEntity: Context::class, inversedBy: 'agents')]
    private Collection $Context;

    /**
     * @var Collection<int, Job>
     */
    #[ORM\ManyToMany(targetEntity: Job::class, inversedBy: 'agents')]
    private Collection $Job;

    /**
     * @var Collection<int, Instruction>
     */
    #[ORM\ManyToMany(targetEntity: Instruction::class, inversedBy: 'agents')]
    private Collection $Instruction;

    /**
     * @var Collection<int, ChatMessage>
     */
    #[ORM\OneToMany(targetEntity: ChatMessage::class, mappedBy: 'agent')]
    private Collection $chatMessages;

    public function __construct()
    {
        $this->Personnality = new ArrayCollection();
        $this->Context = new ArrayCollection();
        $this->Job = new ArrayCollection();
        $this->Instruction = new ArrayCollection();
        $this->chatMessages = new ArrayCollection();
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

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function getModel(): ?Model
    {
        return $this->Model;
    }

    public function setModel(?Model $Model): static
    {
        $this->Model = $Model;

        return $this;
    }

    /**
     * @return Collection<int, Personnality>
     */
    public function getPersonnality(): Collection
    {
        return $this->Personnality;
    }

    // Les méthodes add…/remove… ci-dessous (générées par MakerBundle) tiennent à
    // jour LES DEUX côtés d'une relation : ajouter un métier à l'agent ajoute
    // aussi l'agent dans la liste du métier. Sans cela, les objets en mémoire
    // se contrediraient jusqu'au prochain rechargement depuis la base.
    public function addPersonnality(Personnality $personnality): static
    {
        if (!$this->Personnality->contains($personnality)) {
            $this->Personnality->add($personnality);
        }

        return $this;
    }

    public function removePersonnality(Personnality $personnality): static
    {
        $this->Personnality->removeElement($personnality);

        return $this;
    }

    /**
     * @return Collection<int, Context>
     */
    public function getContext(): Collection
    {
        return $this->Context;
    }

    public function addContext(Context $context): static
    {
        if (!$this->Context->contains($context)) {
            $this->Context->add($context);
        }

        return $this;
    }

    public function removeContext(Context $context): static
    {
        $this->Context->removeElement($context);

        return $this;
    }

    /**
     * @return Collection<int, Job>
     */
    public function getJob(): Collection
    {
        return $this->Job;
    }

    public function addJob(Job $job): static
    {
        if (!$this->Job->contains($job)) {
            $this->Job->add($job);
        }

        return $this;
    }

    public function removeJob(Job $job): static
    {
        $this->Job->removeElement($job);

        return $this;
    }

    /**
     * @return Collection<int, Instruction>
     */
    public function getInstruction(): Collection
    {
        return $this->Instruction;
    }

    public function addInstruction(Instruction $instruction): static
    {
        if (!$this->Instruction->contains($instruction)) {
            $this->Instruction->add($instruction);
        }

        return $this;
    }

    public function removeInstruction(Instruction $instruction): static
    {
        $this->Instruction->removeElement($instruction);

        return $this;
    }

    /**
     * @return Collection<int, ChatMessage>
     */
    public function getChatMessages(): Collection
    {
        return $this->chatMessages;
    }

    public function addChatMessage(ChatMessage $chatMessage): static
    {
        if (!$this->chatMessages->contains($chatMessage)) {
            $this->chatMessages->add($chatMessage);
            $chatMessage->setAgent($this);
        }

        return $this;
    }

    public function removeChatMessage(ChatMessage $chatMessage): static
    {
        if ($this->chatMessages->removeElement($chatMessage)) {
            // set the owning side to null (unless already changed)
            if ($chatMessage->getAgent() === $this) {
                $chatMessage->setAgent(null);
            }
        }

        return $this;
    }
}
