# État actuel (3 décembre 2026)

## Fait
- Couches Domain / Application / Infrastructure en place ; le Chat est migré
  (ports, cas d'usage SendMessageToAgents et GetConversationById).
- Entités, repositories et fixtures Doctrine dans Infrastructure/Persistence/Doctrine.
- PHPStan (niveau 3, objectif 6), Deptrac (0 violation) et PHPUnit, réunis
  dans `composer qa`.
- Tests : SendMessageToAgents (faux en mémoire) et ModelVersion.
- Mises à jour de sécurité Symfony et Twig appliquées (non revérifié par
  `composer audit`).

## À faire (ordre proposé, à valider)
1. Passer PHPStan au niveau 6 (`phpstan.dist.neon` est au niveau 3). Au
   niveau 6 : 11 erreurs, dont 8 faux positifs sur les `$id` des entités
   (installer phpstan/phpstan-doctrine), `AppFixtures::persistEntities` non
   typée, `method_exists` toujours vrai dans `tests/bootstrap.php`.
2. Installer PHP-CS-Fixer (PER Coding Style) et l'ajouter à `composer qa`.
   Écarts déjà visibles : accolades (ChatMessageRepositoryInterface,
   ChatModelApiInterface, OllamaChatClient::ask), indentation de
   GetAgentByCode, fins de fichier. Décider de `declare(strict_types=1)`.
3. Exceptions dédiées à la place des exceptions génériques :
   `\RuntimeException` (SendMessageToAgents, OllamaChatClient),
   `\LogicException` (repositories), `\InvalidArgumentException`
   (ModelVersion). Traduire les erreurs HTTP d'Ollama. Les tests devront
   attendre l'exception précise, pas `\RuntimeException`.
4. Contrôleur : `ChatController` fixe en dur la conversation 6 et les agents
   ('agent_test', 'orne') et n'attrape aucune exception (erreur 500).
5. Tests manquants : GetConversationById, GetAgentByCode, OllamaChatClient
   (MockHttpClient), ChatController (test fonctionnel), et repositories
   Doctrine avec une vraie base.
6. Horloge injectée (PSR-20) à la place de `new \DateTimeImmutable()` dans
   les cas d'usage.
7. Id d'une conversation non encore persistée (ChatConversation::$id est un
   int obligatoire).
8. Modèle de Domain pour Agent (l'interface renvoie aujourd'hui un DTO).
9. ChatMessage::$author est une chaîne ('me', 'agent') : évaluer un enum.
10. Frontend : Twig, assets, CSS, à définir. `templates/chat/index.html.twig`
    est copié d'une page de contact d'un autre site (textes, classes CSS,
    flashes inutilisés, HTML invalide ligne 42) : à réécrire une fois les
    conventions posées.
11. Renommer Personnality en Personality, et passer en camelCase les
    propriétés de l'entité Agent ($Model, $Personnality…) ; migration
    nécessaire.
12. Nettoyer les restes de l'ancienne structure : .gitignore de placeholder
    (src/Controller, src/Migrations), nom et description du squelette dans
    `composer.json`, exclusions DTO une à une dans `config/services.yaml`,
    `EntityManagerInterface` redondant dans ChatMessageRepository, classes
    non `final` (ChatType, repositories).

## À vérifier
- Emplacement des migrations (src/Migrations) ; ni elles ni `Kernel.php`
  n'appartiennent à une couche Deptrac.
