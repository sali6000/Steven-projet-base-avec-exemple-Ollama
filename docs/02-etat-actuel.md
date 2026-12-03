# État actuel (3 décembre 2026)

## Fait
- Couches Domain / Application / Infrastructure en place ; le Chat est migré
  (ports, cas d'usage SendMessageToAgents et GetConversationById).
- Entités, repositories et fixtures Doctrine dans Infrastructure/Persistence/Doctrine.
- PHP-CS-Fixer (`@PER-CS`), PHPStan (niveau 6, avec phpstan/phpstan-doctrine
  et ses règles), Deptrac (0 violation) et PHPUnit, réunis dans `composer qa`.
  Aucune baseline, aucune erreur ignorée. Tout le code est au format PER.
- Entités Doctrine alignées sur leur mapping : les colonnes NOT NULL sont des
  propriétés non nullables (seul `$id`, généré par la base, reste nullable).
- Tests : SendMessageToAgents (faux en mémoire) et ModelVersion.
- Mises à jour de sécurité Symfony et Twig appliquées (`composer audit` :
  aucune vulnérabilité connue au 3 décembre 2026).

## À faire (ordre proposé, à valider)
1. Décider de `declare(strict_types=1)` (règle « risky » de PHP-CS-Fixer :
   change le comportement à l'exécution, commit dédié avec tests).
2. Exceptions dédiées à la place des exceptions génériques :
   `\RuntimeException` (SendMessageToAgents, OllamaChatClient),
   `\LogicException` (`getId()` null dans les repositories),
   `\InvalidArgumentException` (ModelVersion). Traduire les erreurs HTTP
   d'Ollama. Les tests devront attendre l'exception précise, pas
   `\RuntimeException`.
3. Contrôleur : `ChatController` fixe en dur la conversation 6 et les agents
   ('agent_test', 'orne') et n'attrape aucune exception (erreur 500).
4. Tests manquants : GetConversationById, GetAgentByCode, OllamaChatClient
   (MockHttpClient), ChatController (test fonctionnel), et repositories
   Doctrine avec une vraie base.
5. Horloge injectée (PSR-20) à la place de `new \DateTimeImmutable()` dans
   les cas d'usage.
6. Id d'une conversation non encore persistée (ChatConversation::$id est un
   int obligatoire).
7. Modèle de Domain pour Agent (l'interface renvoie aujourd'hui un DTO).
8. ChatMessage::$author est une chaîne ('me', 'agent') : évaluer un enum.
9. Frontend : Twig, assets, CSS, à définir. `templates/chat/index.html.twig`
   est copié d'une page de contact d'un autre site (textes, classes CSS,
   flashes inutilisés, HTML invalide ligne 42) : à réécrire une fois les
   conventions posées.
10. Renommer Personnality en Personality, et passer en camelCase les
    propriétés de l'entité Agent ($Model, $Personnality…) ; migration
    nécessaire.
11. Nettoyer les restes de l'ancienne structure : .gitignore de placeholder
    (src/Controller, src/Migrations), nom et description du squelette dans
    `composer.json`, exclusions DTO une à une dans `config/services.yaml`,
    `EntityManagerInterface` redondant dans ChatMessageRepository, classes
    non `final` (ChatType, repositories).
12. CI : `.github/workflows/ci.yaml` ne lance pas `composer qa` (étapes
    PHPUnit et Doctrine commentées) ; rien ne garantit côté dépôt un `qa`
    vert avant fusion.

## À vérifier
- Emplacement des migrations (src/Migrations) ; ni elles ni `Kernel.php`
  n'appartiennent à une couche Deptrac.
