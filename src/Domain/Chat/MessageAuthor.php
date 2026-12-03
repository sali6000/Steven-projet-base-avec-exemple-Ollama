<?php

declare(strict_types=1);

namespace App\Domain\Chat;

/**
 * ENUM (value object) : qui a écrit un message, l'utilisateur ou un agent.
 *
 * Rôle : remplacer la chaîne libre 'me' / 'agent'. Un enum a une liste fermée
 * de valeurs : MessageAuthor::Agnet ou 'moi' sont refusés par PHP et par
 * PHPStan, alors qu'une chaîne acceptait n'importe quoi.
 *
 * Couche : Domain (c'est une règle du chat, pas un détail technique).
 * Utilisé par : ChatMessage, SendMessageToAgents ; enregistré par l'entité
 * Doctrine ChatMessage (option `enumType`).
 *
 * `: string` en fait un enum « adossé » : chaque cas a une valeur texte, celle
 * qui est écrite en base. Le cas s'appelle User, plus clair à la lecture, mais
 * sa valeur reste 'me' : c'est ce que contiennent les messages déjà
 * enregistrés. Changer une valeur rendrait ces anciennes lignes illisibles.
 */
enum MessageAuthor: string
{
    case User = 'me';
    case Agent = 'agent';
}
