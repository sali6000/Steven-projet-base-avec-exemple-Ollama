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
 * Colonnes communes (id, code, nom, description, actif) et leurs
 * accesseurs : hérités de CatalogItem.
 */
#[ORM\Entity(repositoryClass: AgentRepository::class)]
class Agent extends CatalogItem
{
    // Le modèle d'IA associé à l'agent. Nullable en base. Le chat utilise
    // aujourd'hui le modèle de la CONVERSATION, pas celui-ci.
    #[ORM\ManyToOne(inversedBy: 'agents')]
    private ?Model $model = null;

    // Relations plusieurs-à-plusieurs : un agent a plusieurs personnalités,
    // contextes, métiers et instructions, et chacun peut servir à plusieurs
    // agents. Doctrine les enregistre dans des tables de liaison (agent_job…).
    // Relations à sens unique : on lit « les métiers d'un agent », jamais
    // « les agents d'un métier ». Le côté inverse (Job::$agents…), généré
    // par MakerBundle mais appelé nulle part, a été retiré ; il se rajoute
    // avec `inversedBy` ici et `mappedBy` là-bas le jour où on en a besoin.
    // Collection est la liste de Doctrine ; elle se charge depuis la base
    // seulement quand on la lit (chargement « paresseux »).
    /**
     * @var Collection<int, Personality>
     */
    #[ORM\ManyToMany(targetEntity: Personality::class)]
    private Collection $personalities;

    /**
     * @var Collection<int, Context>
     */
    #[ORM\ManyToMany(targetEntity: Context::class)]
    private Collection $contexts;

    /**
     * @var Collection<int, Job>
     */
    #[ORM\ManyToMany(targetEntity: Job::class)]
    private Collection $jobs;

    /**
     * @var Collection<int, Instruction>
     */
    #[ORM\ManyToMany(targetEntity: Instruction::class)]
    private Collection $instructions;

    /**
     * @var Collection<int, ChatMessage>
     */
    #[ORM\OneToMany(targetEntity: ChatMessage::class, mappedBy: 'agent')]
    private Collection $chatMessages;

    public function __construct()
    {
        $this->personalities = new ArrayCollection();
        $this->contexts = new ArrayCollection();
        $this->jobs = new ArrayCollection();
        $this->instructions = new ArrayCollection();
        $this->chatMessages = new ArrayCollection();
    }

    public function getModel(): ?Model
    {
        return $this->model;
    }

    public function setModel(?Model $model): static
    {
        $this->model = $model;

        return $this;
    }

    /**
     * @return Collection<int, Personality>
     */
    public function getPersonalities(): Collection
    {
        return $this->personalities;
    }

    // add…() ignore un élément déjà présent : sans ce contrôle, l'agent
    // l'aurait deux fois en mémoire, et Doctrine tenterait d'écrire deux fois
    // la même ligne dans la table de liaison (clé primaire violée au flush).
    public function addPersonality(Personality $personality): static
    {
        if (!$this->personalities->contains($personality)) {
            $this->personalities->add($personality);
        }

        return $this;
    }

    public function removePersonality(Personality $personality): static
    {
        $this->personalities->removeElement($personality);

        return $this;
    }

    /**
     * @return Collection<int, Context>
     */
    public function getContexts(): Collection
    {
        return $this->contexts;
    }

    public function addContext(Context $context): static
    {
        if (!$this->contexts->contains($context)) {
            $this->contexts->add($context);
        }

        return $this;
    }

    public function removeContext(Context $context): static
    {
        $this->contexts->removeElement($context);

        return $this;
    }

    /**
     * @return Collection<int, Job>
     */
    public function getJobs(): Collection
    {
        return $this->jobs;
    }

    public function addJob(Job $job): static
    {
        if (!$this->jobs->contains($job)) {
            $this->jobs->add($job);
        }

        return $this;
    }

    public function removeJob(Job $job): static
    {
        $this->jobs->removeElement($job);

        return $this;
    }

    /**
     * @return Collection<int, Instruction>
     */
    public function getInstructions(): Collection
    {
        return $this->instructions;
    }

    public function addInstruction(Instruction $instruction): static
    {
        if (!$this->instructions->contains($instruction)) {
            $this->instructions->add($instruction);
        }

        return $this;
    }

    public function removeInstruction(Instruction $instruction): static
    {
        $this->instructions->removeElement($instruction);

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
