# État actuel (4 décembre 2026)

## Fait
- Couches Domain / Application / Infrastructure en place ; le Chat est migré
  (ports, cas d'usage SendMessageToAgents et GetConversationById).
- Entités, repositories, fixtures et migrations Doctrine dans
  Infrastructure/Persistence/Doctrine. Les migrations y sont arrivées le
  4 décembre 2026 (namespace `App\Migrations` devenu
  `App\Infrastructure\Persistence\Doctrine\Migrations`). Une base créée avant
  cette date garde les anciens noms dans `doctrine_migration_versions`, et
  Doctrine voudrait tout rejouer. À lancer une fois par base (ajouter
  `--env=test` pour la base de test) :
  `docker compose exec php bin/console dbal:run-sql "UPDATE doctrine_migration_versions SET version = REPLACE(version, 'App\Migrations\', 'App\Infrastructure\Persistence\Doctrine\Migrations\')"`,
  puis vérifier avec `doctrine:migrations:status` (0 « New »).
- PHP-CS-Fixer (`@PER-CS`), PHPStan (niveau 6, avec phpstan/phpstan-doctrine
  et ses règles), Deptrac (0 violation) et PHPUnit, réunis dans `composer qa`.
  Aucune baseline, aucune erreur ignorée. Tout le code est au format PER.
- `declare(strict_types=1)` dans tous les fichiers PHP, imposé par
  PHP-CS-Fixer (seule règle « risky » activée).
- Entités Doctrine alignées sur leur mapping : les colonnes NOT NULL sont des
  propriétés non nullables (seul `$id`, généré par la base, reste nullable).
- Colonnes communes des entités factorisées dans deux classes parentes
  Doctrine (`#[ORM\MappedSuperclass]`, sans table à elles) : `CatalogItem`
  (ID, code, nom, description, actif ; héritée par Agent et Model) et
  `PromptFragment` (ajoute `prompt` ; héritée par Job, Context, Instruction,
  Personality). Le côté inverse des relations agent ↔ éléments de prompt
  (`Job::$agents`…), appelé nulle part, est retiré : relations à sens
  unique depuis Agent. Schéma de la base inchangé, pas de migration.
- Faute d'orthographe « Personnality » corrigée : entité `Personality`,
  `PersonalityRepository`, tables `personality` et `agent_personality`.
  Migration écrite à la main (`Version20261204100000`) : elle renomme sans
  rien effacer, là où `doctrine:migrations:diff` aurait supprimé puis
  recréé les tables, avec leurs données.
- Propriétés de l'entité Agent en camelCase (`$model`, `$jobs`,
  `$personalities`…), accesseurs selon la convention de MakerBundle
  (`getJobs()`, `addJob()`). Schéma de la base inchangé, pas de migration.
- Restes de l'ancienne structure nettoyés : EntityManager redondant retiré
  de ChatMessageRepository, `final` sur ChatType et tous les repositories,
  `Model::removeChatConversation()` (inutilisable) et son exception
  supprimées, alias d'import inutiles retirés.
- Exceptions dédiées, rangées dans le dossier `Exception/` de la couche qui
  définit la règle ; les erreurs HTTP d'Ollama sont traduites en exceptions du
  port (`ChatModelException`). Seule une migration déjà exécutée garde un
  `\RuntimeException` (historique figé).
- Contrôleur : route `/conversations/{id}` (404 si inconnue), codes d'agents
  dans le paramètre `app.chat.agent_codes`, indisponibilité du modèle affichée
  avec un statut 503. Une question vide est refusée (422) au lieu d'une
  erreur 500.
- Tests : chaque cas d'usage (faux en mémoire), ModelVersion, OllamaChatClient
  (MockHttpClient, sans réseau), ChatController (WebTestCase ; en test, les
  ports sont branchés sur les faux, voir `when@test` dans
  `config/services.yaml`) et les trois repositories Doctrine (base `app_test`,
  transaction annulée par test avec dama/doctrine-test-bundle).
- Heure courante injectée (PSR-20 `ClockInterface`, implémentée par
  symfony/clock ; `MockClock` dans les tests). L'Application est autorisée à
  dépendre des interfaces PSR, couche `Psr` déclarée dans deptrac.yaml.
- Agent modélisé dans le Domain (`Agent`, `Job`, `Personality`) : la
  construction du prompt système y vit et est testée au caractère près ; les
  DTO `Application/Agent/Dto` ont disparu.
- Mises à jour de sécurité Symfony et Twig appliquées (`composer audit` :
  aucune vulnérabilité connue au 3 décembre 2026).
- Code commenté en français pour un développeur qui débute : un en-tête par
  classe (rôle, couche, qui l'utilise), des commentaires « pourquoi », y
  compris dans les tests et la configuration ; vue d'ensemble dans
  docs/03-guide-du-code.md. Exemples MakerBundle commentés supprimés.
- Auteur d'un message typé par l'enum `Domain\Chat\MessageAuthor` (User,
  Agent) ; l'entité Doctrine l'enregistre via `enumType`, sous les mêmes
  valeurs qu'avant ('me', 'agent') : pas de migration, test sur la colonne brute.
- CI (`.github/workflows/ci.yaml`, job `tests`) : crée et migre la base de
  test, lance `composer qa`, puis vérifie que le schéma produit par les
  migrations correspond aux entités (`doctrine:schema:validate`).
- CI, job `lint` (super-linter) vert. Désactivés, raison écrite dans
  `ci.yaml` : ses contrôles PHP (doublon de `composer qa`, mauvais
  environnement), codespell (correcteur anglais sur un projet en français)
  et Prettier (contraire à `.editorconfig` et aux conventions Symfony).
  JSCPD (code dupliqué) réglé dans `.github/linters/.jscpd.json` : code
  généré exclu, seuil 0 %, blocs de 15 lignes ou plus. GITLEAKS : seule
  exception, l'`APP_SECRET` de `.env.dev`
  (`.github/linters/.gitleaks.toml`), public par conception (recette
  Symfony) et réservé au développement. **La production doit définir son
  propre `APP_SECRET`** (variable d'environnement ou coffre à secrets
  Symfony), jamais celui-ci.

## À faire (ordre proposé, à valider)
1. Frontend : Twig, assets, CSS, à définir. `templates/chat/index.html.twig`
   est copié d'une page de contact d'un autre site (textes, classes CSS,
   flashes inutilisés, HTML invalide ligne 42) : à réécrire une fois les
   conventions posées. `/` répond 404 : une page d'accueil (liste des
   conversations) reste à créer. Créer une conversation appliquera la
   décision d'identité UUID v7 (voir docs/01-vision.md).

## À vérifier
- `Kernel.php` n'appartient à aucune couche Deptrac.
- `frankenphp/docker-entrypoint.sh` (ligne 36) cherche les migrations dans
  `./migrations`, dossier du modèle symfony-docker qui n'a jamais existé
  ici : la migration automatique au démarrage ne s'exécute pas. Les
  instructions d'installation font lancer la migration à la main ; corriger
  le chemin ou assumer l'étape manuelle.
- Quand le modèle échoue, la question reste enregistrée sans réponse
  (SendMessageToAgents la sauvegarde avant d'interroger les agents) :
  comportement à confirmer ou à changer.
- `isActive` (Agent, Job, Personality, Instruction, Context) n'est lu nulle
  part : un agent désactivé répond quand même, et ses éléments inactifs
  entrent dans son prompt. Bug ou colonne inutile, à trancher.
