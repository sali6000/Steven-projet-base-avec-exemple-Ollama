<?php

declare(strict_types=1);

namespace App\Tests\Domain\Agent;

use App\Domain\Agent\Agent;
use App\Domain\Agent\Job;
use App\Domain\Agent\Personality;
use PHPUnit\Framework\TestCase;

/**
 * TEST UNITAIRE du Domain : le prompt système construit par Agent.
 *
 * Le texte exact du prompt est vérifié mot pour mot : il conditionne les
 * réponses de l'IA, donc tout changement doit être voulu, et se voir ici.
 * PHP pur : aucun faux, aucune base, rien à préparer d'autre que l'objet.
 */
final class AgentTest extends TestCase
{
    public function testDescribesItselfInItsSystemPrompt(): void
    {
        $agent = new Agent(
            id: 10,
            name: 'Agent 10',
            jobs: [
                new Job('Développeur web', 'Écrit du code', 'Tu écris du code propre'),
                new Job('Architecte', 'Conçoit des systèmes', 'Tu conçois des systèmes simples'),
            ],
            personalities: [new Personality('Prudent', 'Reste prudent')],
            rules: ['Sois bref', 'Cite tes sources'],
            contexts: ['Projet Symfony'],
        );

        self::assertSame(
            "Tu es un spécialiste : Développeur web, Architecte.\n"
            . "Ta mission : Tu écris du code propre, Tu conçois des systèmes simples.\n"
            . "Ton style de réponse : Reste prudent.\n"
            . "Règles supplémentaires : Sois bref, Cite tes sources.\n\n"
            . "Contexte de l'utilisateur : Projet Symfony",
            $agent->systemPrompt(),
        );
    }

    public function testLeavesEmptySectionsBlankWhenTheAgentHasNoRulesOrContext(): void
    {
        $agent = new Agent(
            id: 10,
            name: 'Agent 10',
            jobs: [new Job('Cuisinier', 'Cuisine', 'Tu cuisines')],
            personalities: [],
            rules: [],
            contexts: [],
        );

        self::assertSame(
            "Tu es un spécialiste : Cuisinier.\n"
            . "Ta mission : Tu cuisines.\n"
            . "Ton style de réponse : .\n"
            . "Règles supplémentaires : .\n\n"
            . "Contexte de l'utilisateur : ",
            $agent->systemPrompt(),
        );
    }
}
