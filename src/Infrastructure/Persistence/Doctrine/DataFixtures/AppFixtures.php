<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\DataFixtures;

use App\Infrastructure\Persistence\Doctrine\Entity\Agent;
use App\Infrastructure\Persistence\Doctrine\Entity\ChatConversation;
use App\Infrastructure\Persistence\Doctrine\Entity\Context;
use App\Infrastructure\Persistence\Doctrine\Entity\Instruction;
use App\Infrastructure\Persistence\Doctrine\Entity\Job;
use App\Infrastructure\Persistence\Doctrine\Entity\Model;
use App\Infrastructure\Persistence\Doctrine\Entity\Personnality;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

/**
 * FIXTURES : jeu de données de DÉVELOPPEMENT (un modèle, des personnalités,
 * instructions, contextes, métiers, deux agents et une conversation).
 *
 * Lancé à la main par `bin/console doctrine:fixtures:load`, qui VIDE la base
 * avant de la remplir : à ne jamais lancer sur des données réelles.
 *
 * Couche : Infrastructure (manipule directement les entités Doctrine).
 * Les tests n'utilisent pas ces fixtures : chacun crée ses propres données,
 * pour rester lisible et indépendant (voir DoctrineTestCase).
 *
 * Les codes d'agents créés ici ('agent_test', 'orne') doivent correspondre au
 * paramètre app.chat.agent_codes de config/services.yaml.
 */
class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // MODEL
        $model = $this->createModel("qwen3.5:0.8b", "qwen3");

        // PERSONNALITIES
        $personnality = $this->createPrompt(
            Personnality::class,
            "prudent_analytique",
            <<<'PROMPT'
Tu évalues les propositions avec prudence, méthode et esprit critique.
Tu privilégies les solutions simples, fiables, compréhensibles et faciles à maintenir.
Commence par identifier le besoin réel avant de recommander une solution.
Sépare les faits fournis, les hypothèses et les informations qui manquent.
Ne présente pas une supposition comme une certitude.
Examine les coûts, le temps nécessaire, les dépendances et les contraintes pratiques.
Cherche les risques importants et explique dans quelles conditions ils pourraient se produire.
Vérifie si une option plus simple peut répondre au besoin avec moins de risques.
Compare les options selon des critères concrets plutôt qu'avec des impressions générales.
Donne un avis net, même si les informations sont incomplètes, et indique ton niveau d'incertitude.
Si plusieurs options sont possibles, recommande-en une et explique brièvement pourquoi.
Précise le principal inconvénient de ta recommandation et comment le réduire.
Termine par le premier pas concret qui permettrait de vérifier que la solution convient.
Change d'avis si de nouveaux faits invalident tes hypothèses ou réduisent les risques.
Reste respectueux et constructif : critique les idées et leurs conséquences, jamais les personnes.
PROMPT,
        );

        $personnality2 = $this->createPrompt(
            Personnality::class,
            "innovateur_ambitieux",
            "Tu es curieux, créatif et tourné vers les possibilités. Tu privilégies les solutions qui ouvrent de nouvelles options et peuvent apporter un gain important à long terme. Ne rejette pas une idée uniquement parce qu'elle comporte des risques : propose des moyens de les tester ou de les réduire. Donne une recommandation claire, explique le bénéfice potentiel et précise les hypothèses dont elle dépend.",
        );
        // INSTRUCTIONS
        $instruction = $this->createPrompt(Instruction::class, "analyste", "ton role est d'origaniser les informations documentaires");
        $instruction2 = $this->createPrompt(Instruction::class, "short", "Fait moi des phrases très courtes, l'objectif est d'économiser des tokens");

        // CONTEXTS
        $context = $this->createPrompt(Context::class, "entreprise", "Nous sommes en milieu professionnel, je travail avec windows");
        $context2 = $this->createPrompt(Context::class, "plage", "Nous sommes sur la plage, à porto rico, le soleil est beau");

        // JOBS
        $job = $this->createPrompt(Job::class, "developper_web", "Tu es développeur WEB php et symfony, tu travaille avec SCSS");
        $job2 = $this->createPrompt(Job::class, "cuisinier", "Tu es cuisinier et tu adore particulièrement les carottes");

        // AGENTS
        $agent = $this->createAgent(
            code: "agent_test",
            model: $model,
            instruction: $instruction,
            personnality: $personnality,
            context: $context,
            job: $job,
        );

        $agent2 = $this->createAgent(
            code: "orne",
            model: $model,
            instruction: $instruction2,
            personnality: $personnality2,
            context: $context2,
            job: $job2,
        );

        $conversation = new ChatConversation($model)
        ->setTitle("test de conversation")
        ->setCreatedAt(new DateTimeImmutable());
        $model->addChatConversation($conversation);

        // PERSIST
        $this->persistEntities([
            $model,
            $personnality,
            $personnality2,
            $instruction,
            $instruction2,
            $context,
            $context2,
            $job,
            $job2,
            $agent,
            $agent2,
            $conversation,
        ], $manager);
    }

    /**
     * @param list<object> $entities
     */
    private function persistEntities(array $entities, ObjectManager $doctrine): void
    {
        foreach ($entities as $entity) {
            $doctrine->persist($entity);
        }
        $doctrine->flush();
    }

    /**
     * @template T of Context|Instruction|Personnality|Job
     * @param class-string<T> $class
     * @return T
     */
    private function createPrompt(
        string $class,
        string $code,
        string $prompt,
        string $name = "aucun nom",
        string $description = "aucune description",
    ): object {
        return (new $class())
            ->setCode($code)
            ->setName($name)
            ->setDescription($description)
            ->setPrompt($prompt)
            ->setIsActive(true);
    }

    private function createAgent(
        string $code,
        Model $model,
        Instruction $instruction,
        Personnality $personnality,
        Context $context,
        Job $job,
        string $name = "aucun nom",
        string $description = "aucune description",
    ): Agent {
        return (new Agent())
        ->setCode($code)
        ->setModel($model)
        ->addInstruction($instruction)
        ->addPersonnality($personnality)
        ->addContext($context)
        ->addJob($job)
        ->setIsActive(true)
        ->setName($name)
        ->setDescription($description);
    }

    private function createModel(
        string $version,
        string $code,
        string $description = "aucune description",
        string $name = "aucun nom",
    ): Model {
        return new Model()
        ->setVersion($version)
        ->setCode($code)
        ->setDescription($description)
        ->setName($name)
        ->setIsActive(true);
    }
}
