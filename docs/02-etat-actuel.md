# État actuel (3 décembre 2026)

## Fait
- Couches Domain / Application / Infrastructure en place ; le Chat est migré
  (ports, cas d'usage SendMessageToAgents et GetConversationById).
- Entités, repositories et fixtures Doctrine dans Infrastructure/Persistence/Doctrine.
- PHP-CS-Fixer (`@PER-CS`), PHPStan (niveau 6, avec phpstan/phpstan-doctrine
  et ses règles), Deptrac (0 violation) et PHPUnit, réunis dans `composer qa`.
  Aucune baseline, aucune erreur ignorée. Tout le code est au format PER.
- `declare(strict_types=1)` dans tous les fichiers PHP, imposé par
  PHP-CS-Fixer (seule règle « risky » activée).
- Entités Doctrine alignées sur leur mapping : les colonnes NOT NULL sont des
  propriétés non nullables (seul `$id`, généré par la base, reste nullable).
- Exceptions dédiées, rangées dans le dossier `Exception/` de la couche qui
  définit la règle ; les erreurs HTTP d'Ollama sont traduites en exceptions du
  port (`ChatModelException`). Seule une migration déjà exécutée garde un
  `\RuntimeException` (historique figé).
- Tests : SendMessageToAgents (faux en mémoire), ModelVersion et
  OllamaChatClient (MockHttpClient, sans réseau).
- Mises à jour de sécurité Symfony et Twig appliquées (`composer audit` :
  aucune vulnérabilité connue au 3 décembre 2026).

## À faire (ordre proposé, à valider)
1. Contrôleur : `ChatController` fixe en dur la conversation 6 et les agents
   ('agent_test', 'orne') et n'attrape aucune exception (erreur 500).
2. Tests manquants : GetConversationById, GetAgentByCode, ChatController
   (test fonctionnel), et repositories Doctrine avec une vraie base.
3. Horloge injectée (PSR-20) à la place de `new \DateTimeImmutable()` dans
   les cas d'usage.
4. Id d'une conversation non encore persistée (ChatConversation::$id est un
   int obligatoire).
5. Modèle de Domain pour Agent (l'interface renvoie aujourd'hui un DTO).
6. ChatMessage::$author est une chaîne ('me', 'agent') : évaluer un enum.
7. Frontend : Twig, assets, CSS, à définir. `templates/chat/index.html.twig`
   est copié d'une page de contact d'un autre site (textes, classes CSS,
   flashes inutilisés, HTML invalide ligne 42) : à réécrire une fois les
   conventions posées.
8. Renommer Personnality en Personality, et passer en camelCase les
   propriétés de l'entité Agent ($Model, $Personnality…) ; migration
   nécessaire.
9. Nettoyer les restes de l'ancienne structure : .gitignore de placeholder
   (src/Controller, src/Migrations), nom et description du squelette dans
   `composer.json`, exclusions DTO une à une dans `config/services.yaml`,
   `EntityManagerInterface` redondant dans ChatMessageRepository, classes
   non `final` (ChatType, repositories), `Model::removeChatConversation()`
   inutilisée et inutilisable (sa garde se déclenche toujours).
10. CI : `.github/workflows/ci.yaml` ne lance pas `composer qa` (étapes
    PHPUnit et Doctrine commentées) ; rien ne garantit côté dépôt un `qa`
    vert avant fusion.

## À vérifier
- Emplacement des migrations (src/Migrations) ; ni elles ni `Kernel.php`
  n'appartiennent à une couche Deptrac.
