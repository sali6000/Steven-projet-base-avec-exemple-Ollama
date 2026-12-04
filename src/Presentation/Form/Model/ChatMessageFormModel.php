<?php

declare(strict_types=1);

namespace App\Presentation\Form\Model;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * MODÈLE DE FORMULAIRE : ce que l'utilisateur a saisi, et ses contraintes.
 *
 * Pourquoi pas directement un objet du Domain ? Un formulaire a besoin d'un
 * objet modifiable, qui peut être vide ou invalide le temps de la saisie ;
 * le Domain, lui, n'accepte que des objets valides et immuables. Ce petit
 * objet sert donc de « sas » entre l'écran et l'Application.
 *
 * Couche : Présentation. Rempli par : ChatType. Lu par : ChatController.
 * Exclu des services dans config/services.yaml : ce n'est pas un service.
 */
final class ChatMessageFormModel
{
    // Contrainte de validation : vérifiée par $form->isValid() ; une question
    // vide renvoie la page avec un message d'erreur (statut 422).
    #[Assert\NotBlank]
    public string $question = '';
}
