<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * CLASSE PARENTE DOCTRINE (MappedSuperclass) : les colonnes communes aux
 * éléments du catalogue (agents, modèles, et éléments de prompt) : un
 * identifiant, un code, un nom, une description et un indicateur d'activité.
 *
 * `#[ORM\MappedSuperclass]` : cette classe n'a pas de table à elle. Chaque
 * entité qui en hérite reçoit ces colonnes dans sa propre table, exactement
 * comme si elle les déclarait elle-même. Le schéma de la base est donc le
 * même qu'avant son introduction ; elle évite seulement de recopier ces
 * colonnes et leurs accesseurs dans chaque entité.
 *
 * Abstraite : elle ne décrit rien seule, on ne l'instancie jamais.
 *
 * Couche : Infrastructure. Héritée par : Agent, Model, et PromptFragment
 * (donc Job, Context, Instruction, Personnality).
 */
#[ORM\MappedSuperclass]
abstract class CatalogItem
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
}
