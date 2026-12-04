<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Entity;

use App\Infrastructure\Persistence\Doctrine\Repository\JobRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * ENTITÉ DOCTRINE (MÉTIER) :
 * un métier d'agent (ex. « développeur web »).
 *
 * Une entité Doctrine est une classe dont chaque objet correspond à une ligne
 * d'une table ; les attributs #[ORM\...] décrivent cette correspondance
 * (le « mapping »). Elle ne sort jamais de l'Infrastructure.
 *
 * Couche : Infrastructure. Lue par : AgentRepository, qui reprend son prompt
 * dans Domain\Agent\Agent::$jobs
 * (section « Tu es un spécialiste / Ta mission » du prompt).
 * `isActive` n'est lu nulle part pour l'instant (voir « À vérifier »,
 * docs/02-etat-actuel.md).
 *
 * Ne pas confondre avec Domain\Agent\Job, l'objet métier du même nom :
 * l'entité représente une ligne de la table, l'objet métier ce que
 * l'application manipule. AgentRepository traduit l'une vers l'autre.
 *
 * Colonnes communes (id, code, nom, description, actif, prompt) et leurs accesseurs : hérités de
 * PromptFragment.
 */
#[ORM\Entity(repositoryClass: JobRepository::class)]
class Job extends PromptFragment
{
    // Relation plusieurs-à-plusieurs avec Agent : un agent a plusieurs
    // éléments de ce type, et un même élément peut servir à plusieurs agents.
    // `mappedBy` indique que ce côté-ci est le côté « miroir » : c'est
    // Agent::$Job qui est enregistré en base (table de liaison).
    /**
     * @var Collection<int, Agent>
     */
    #[ORM\ManyToMany(targetEntity: Agent::class, mappedBy: 'Job')]
    private Collection $agents;

    public function __construct()
    {
        $this->agents = new ArrayCollection();
    }

    /**
     * @return Collection<int, Agent>
     */
    public function getAgents(): Collection
    {
        return $this->agents;
    }

    // add…/remove… (générées par MakerBundle) mettent à jour les deux côtés de
    // la relation ; c'est le côté Agent qui est enregistré en base (voir
    // le commentaire de la propriété $agents).
    public function addAgent(Agent $agent): static
    {
        if (!$this->agents->contains($agent)) {
            $this->agents->add($agent);
            $agent->addJob($this);
        }

        return $this;
    }

    public function removeAgent(Agent $agent): static
    {
        if ($this->agents->removeElement($agent)) {
            $agent->removeJob($this);
        }

        return $this;
    }
}
