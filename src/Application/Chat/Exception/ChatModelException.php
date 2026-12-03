<?php

declare(strict_types=1);

namespace App\Application\Chat\Exception;

/**
 * EXCEPTION (famille) : le modèle d'IA n'a pas pu répondre, quelle qu'en soit
 * la raison.
 *
 * `abstract` : on ne lance jamais cette classe elle-même, seulement ses cas
 * précis (ChatModelUnreachableException, InvalidChatModelResponseException).
 * Mais on peut l'attraper pour gérer tous les cas d'un coup : c'est ce que
 * fait ChatController pour afficher « agents indisponibles » (503).
 *
 * Couche : Application, à côté du port ChatModelApiInterface qui la déclare.
 * Si elle était dans l'Infrastructure, le contrôleur ne pourrait pas
 * l'attraper sans dépendre d'Ollama, ce que Deptrac interdit.
 */
abstract class ChatModelException extends \RuntimeException {}
