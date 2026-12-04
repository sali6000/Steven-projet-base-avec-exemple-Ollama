<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * CLASSE PARENTE DOCTRINE (MappedSuperclass) : un élément de prompt, c'est-à-
 * dire un morceau de texte qui entre dans le prompt système d'un agent
 * (un métier, une personnalité, une instruction ou un contexte).
 *
 * Ajoute aux colonnes de CatalogItem la colonne `prompt`. Comme CatalogItem,
 * elle n'a pas de table à elle : chaque entité qui en hérite reçoit ces
 * colonnes dans sa propre table.
 *
 * La relation vers Agent reste dans chaque entité : elle diffère de l'une à
 * l'autre (`mappedBy: 'Job'`, `'Context'`…) et appelle une méthode différente
 * d'Agent (addJob, addContext…).
 *
 * Couche : Infrastructure. Héritée par : Job, Context, Instruction,
 * Personnality. AgentRepository lit leur prompt pour construire
 * Domain\Agent\Agent.
 */
#[ORM\MappedSuperclass]
abstract class PromptFragment extends CatalogItem
{
    #[ORM\Column(type: 'text')]
    private string $prompt;

    public function getPrompt(): string
    {
        return $this->prompt;
    }

    public function setPrompt(string $prompt): static
    {
        $this->prompt = $prompt;

        return $this;
    }
}
