<?php

declare(strict_types=1);

namespace App\Application\Agent\Exception;

/**
 * EXCEPTION : aucun agent n'a le code demandé.
 *
 * Couche : Application, parce que c'est le cas d'usage qui conclut
 * « introuvable » quand le repository renvoie null.
 * Levée par : SendMessageToAgents.
 *
 * Le contrôleur ne l'attrape volontairement pas : les codes d'agents viennent
 * de la configuration (app.chat.agent_codes), donc un code inconnu est une
 * erreur de configuration. Une erreur 500 bien visible est la bonne réponse.
 */
final class AgentNotFoundException extends \RuntimeException
{
    public static function withCode(string $code): self
    {
        return new self(sprintf('Agent "%s" not found.', $code));
    }
}
