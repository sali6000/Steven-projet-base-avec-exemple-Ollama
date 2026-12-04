<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Entity;

use App\Infrastructure\Persistence\Doctrine\Repository\PersonnalityRepository as RepositoryPersonnalityRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * ENTITÉ DOCTRINE (PERSONNALITÉ) :
 * un trait de personnalité d'agent (ex. « prudent et analytique »).
 *
 * Une entité Doctrine est une classe dont chaque objet correspond à une ligne
 * d'une table ; les attributs #[ORM\...] décrivent cette correspondance
 * (le « mapping »). Elle ne sort jamais de l'Infrastructure.
 *
 * Couche : Infrastructure. Lue par : AgentRepository, qui reprend son prompt
 * dans Domain\Agent\Agent::$personalities
 * (section « Ton style de réponse » du prompt).
 * `isActive` n'est lu nulle part pour l'instant (voir « À vérifier »,
 * docs/02-etat-actuel.md).
 *
 * « Personnality » est une faute d'orthographe historique (table
 * `personnality`). Son renommage, avec migration, est prévu dans
 * docs/02-etat-actuel.md ; le Domain utilise déjà « Personality ».
 *
 * Colonnes communes (id, code, nom, description, actif, prompt) et leurs
 * accesseurs : hérités de PromptFragment.
 */
#[ORM\Entity(repositoryClass: RepositoryPersonnalityRepository::class)]
class Personnality extends PromptFragment {}
