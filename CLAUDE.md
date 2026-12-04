# projetIA1

Base de référence Symfony 8.1 / PHP 8.5 en architecture hexagonale,
encadrée par des outils. L'application d'exemple (chat avec des agents IA
via Ollama) sert à montrer l'architecture en action : la qualité compte
plus que les fonctionnalités.

## Mission
Un développeur doit pouvoir cloner ce dépôt, le comprendre et partir dans
sa propre direction sur des fondations solides et conventionnelles.
Voir docs/01-vision.md (intention), docs/02-etat-actuel.md (où on en est,
ce qui manque), docs/03-guide-du-code.md (le trajet d'une requête, à lire
avant le code) et docs/04-concepts.md (les idées derrière l'architecture,
sur un exemple hors projet).

## Rôle de l'IA : gardien de la qualité
- Avant toute modification, vérifier qu'elle respecte l'architecture, les
  conventions et les tests décrits ici.
- Signaler tout écart constaté, même non demandé, avec fichier, ligne et règle.
- Me contredire si ma demande va contre ces règles, et expliquer pourquoi.
- Un changement à la fois : proposer un plan, attendre mon accord, modifier,
  lancer `composer qa`, puis t'arrêter pour que je relise.
- Expliquer le pourquoi de chaque choix, sans raccourci : je dois pouvoir
  justifier chaque ligne.
- Un changement est terminé quand `composer qa` est vert, que le comportement
  est testé et que la documentation concernée est à jour.
- Ne jamais contourner un outil (baisser le niveau PHPStan, modifier
  deptrac.yaml, ignorer une erreur) pour obtenir un résultat vert.
- Ne jamais lire ni modifier `.env`.
- Pour chaque changement, explique-moi d'abord le pourquoi et attends ma
  réponse avant de modifier. Ne fais jamais plusieurs changements à la fois.
- Après chaque changement, pose-moi une question pour vérifier que j'ai compris.

## Architecture (src/)
- `Domain/` : PHP pur, aucune dépendance (ni Doctrine, ni Symfony).
  Objets métier et value objects (ex. Agent, qui construit son prompt système ;
  ModelVersion).
- `Application/` : cas d'usage (`UseCase/`), ports (`Interface/`), DTO (`Dto/`),
  exceptions (`Exception/`).
  Ne dépend que de `Domain/` et des interfaces PSR (standards sans
  implémentation, ex. PSR-20 `ClockInterface` pour l'heure courante) ;
  autorisation déclarée dans deptrac.yaml (couche `Psr`).
- `Infrastructure/` : adapters (`Persistence/Doctrine/{Entity,Repository,DataFixtures,Migrations}`,
  `API/OllamaChatClient`). Seule couche autorisée à utiliser Doctrine.
- `Presentation/` : présentation (`Controller/`, `Form/`). Appelle l'Application, jamais l'Infrastructure.

Règles :
- Les entités Doctrine ne sortent jamais de `Infrastructure/` : le repository
  traduit l'entité vers un objet du Domain ou un DTO.
- Les ports sont définis côté Application, selon le besoin du cas d'usage.
- Un concept en référence un autre par son identité (ex. ModelVersion), pas par l'objet.

## Commandes (tout passe par Docker, jamais php/composer en direct)
- `docker compose exec php composer qa` : PHP-CS-Fixer (vérification seule) +
  PHPStan (niveau 6) + Deptrac + PHPUnit. Doit être vert avant chaque commit.
- `docker compose exec php composer cs | phpstan | deptrac | test` : un outil seul.
- `docker compose exec php composer cs:fix` : corrige le style (à lancer
  soi-même, jamais par `qa`).
- Base de test (une fois, puis après chaque nouvelle migration), requise par
  `qa` : `docker compose exec php bin/console --env=test doctrine:database:create`
  puis `docker compose exec php bin/console --env=test doctrine:migrations:migrate -n`.

## Tests
- `tests/` reflète `src/`. Les faux en mémoire sont dans `tests/Fake/`.
- Les cas d'usage se testent sans base ni réseau, avec ces faux.
- Les contrôleurs se testent avec `WebTestCase` : en environnement de test,
  les ports sont branchés sur ces mêmes faux (`when@test` dans
  `config/services.yaml`).
- Les repositories Doctrine se testent contre la vraie base de test, chaque
  test isolé dans une transaction annulée (dama/doctrine-test-bundle). Les
  données sont créées dans le test, jamais par les fixtures.
- Structure : préparer, agir, vérifier. Un test décrit un comportement.

## Conventions
- Classes en anglais ; `final readonly` pour les DTO et value objects.
- Aucune logique métier dans les contrôleurs.
- Exceptions dédiées par cas d'erreur, jamais de `\RuntimeException` générique.
  Elles vivent dans `Exception/` de la couche qui définit la règle (Domain :
  invariant métier ; Application : cas d'usage et ports ; Infrastructure :
  détail technique) et se créent par un constructeur nommé
  (`ConversationNotFoundException::withId()`). Un adapter traduit les
  exceptions de sa bibliothèque en exceptions de son port.
- Style de code : PSR-1, PSR-4 et PER Coding Style (`@PER-CS`, contrôlé par
  PHP-CS-Fixer, configuration dans `.php-cs-fixer.dist.php`).
- `declare(strict_types=1)` dans tous les fichiers PHP (imposé par
  PHP-CS-Fixer) : aucune conversion implicite de types scalaires.
- Commentaires en français, écrits pour un développeur qui débute :
  - chaque classe a un en-tête : son rôle, sa couche, qui l'utilise ;
  - dans le code, un commentaire explique le *pourquoi* d'un choix non
    évident, jamais le *quoi* (le code le dit déjà, et une paraphrase finit
    par mentir quand le code change) ;
  - la vue d'ensemble (le trajet d'une requête, le vocabulaire) est dans
    docs/03-guide-du-code.md, à tenir à jour quand ce trajet change.
- Frontend (Twig, assets, CSS) : pas encore en place. Définir ses conventions
  avant d'écrire du code.
