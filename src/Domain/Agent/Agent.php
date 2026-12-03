<?php

declare(strict_types=1);

namespace App\Domain\Agent;

/**
 * OBJET MÉTIER : un agent IA.
 *
 * Rôle : décrire un agent (ses métiers, sa personnalité, ses règles, le
 * contexte de l'utilisateur) et savoir se présenter à un modèle d'IA grâce à
 * systemPrompt(). C'est la règle métier principale du projet.
 *
 * Couche : Domain. Du PHP pur, sans Symfony ni Doctrine : cette classe
 * fonctionnerait telle quelle dans n'importe quel autre projet.
 * Créé par : AgentRepository (qui le traduit depuis la base) et les tests.
 * Utilisé par : SendMessageToAgents, puis le template (via AgentAnswer).
 *
 * `final readonly` : personne ne peut hériter de la classe ni modifier un
 * agent après sa création. Un objet qui ne change jamais est plus simple à
 * comprendre : ce que vous lisez à sa création reste vrai.
 */
final readonly class Agent
{
    /**
     * Les annotations @param précisent ce que PHP ne sait pas exprimer seul :
     * `array` ne dit pas ce qu'il contient, `list<Job>` dit « une liste de Job ».
     * PHPStan s'en sert pour vérifier qu'on n'y met rien d'autre.
     *
     * @param list<Job> $jobs
     * @param list<Personality> $personalities
     * @param list<string> $rules
     * @param list<string> $contexts
     */
    public function __construct(
        public int $id,
        public string $name,
        public array $jobs,
        public array $personalities,
        public array $rules,
        public array $contexts,
    ) {}

    /**
     * Le « prompt système » : le texte envoyé au modèle AVANT la question de
     * l'utilisateur, pour lui dire qui il est et comment répondre.
     *
     * Le texte exact est vérifié au caractère près par
     * tests/Domain/Agent/AgentTest.php : changer une virgule ici change ce
     * que reçoit le modèle, donc le test doit être mis à jour en conscience.
     */
    public function systemPrompt(): string
    {
        return sprintf(
            "Tu es un spécialiste : %s.\n"
            . "Ta mission : %s.\n"
            . "Ton style de réponse : %s.\n"
            . "Règles supplémentaires : %s.\n\n"
            . "Contexte de l'utilisateur : %s",
            implode(', ', array_map(static fn(Job $job): string => $job->name, $this->jobs)),
            implode(', ', array_map(static fn(Job $job): string => $job->prompt, $this->jobs)),
            implode(', ', array_map(
                static fn(Personality $personality): string => $personality->prompt,
                $this->personalities,
            )),
            implode(', ', $this->rules),
            implode(', ', $this->contexts),
        );
    }
}
