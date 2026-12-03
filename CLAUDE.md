# projetIA1

Application Symfony 8.1 / PHP 8.5 : conversations de chat avec des agents IA
(modèles servis par Ollama). Architecture hexagonale appliquée par des outils.

## Objectif et direction
À COMPLÉTER (Sali) : ce que doit devenir le projet, ce qui est prévu, ce qui
est hors périmètre. Voir docs/01-vision.md.

## Architecture (src/)
- `Domain/` : PHP pur. Aucune dépendance, ni Doctrine, ni Symfony.
  Contient les objets métier et les value objects (ex. ModelVersion).
- `Application/` : cas d'usage (`UseCase/`), ports (`Interface/`), DTO (`Dto/`).
  Ne dépend que de `Domain/`.
- `Infrastructure/` : adapters. `Persistence/Doctrine/{Entity,Repository,DataFixtures}`
  et `API/OllamaChatClient`. Seule couche autorisée à utiliser Doctrine.
- `Controller/`, `Form/` : présentation. Appelle l'Application, jamais l'Infrastructure.

Règles :
- Les entités Doctrine ne sortent jamais de `Infrastructure/`. Le repository
  traduit l'entité vers un objet du Domain ou un DTO.
- Les ports (interfaces) sont définis côté Application, selon le besoin du cas d'usage.
- Un concept référence un autre par son identité (ex. ModelVersion), pas par l'objet.

## Commandes (tout passe par Docker, jamais php/composer en direct)
- `docker compose exec php composer qa` : PHPStan (niveau 6) + Deptrac + PHPUnit.
  Doit être vert avant chaque commit.
- `docker compose exec php composer phpstan | deptrac | test` : un outil seul.

## Tests
- `tests/` reflète `src/`. Les faux en mémoire sont dans `tests/Fake/`.
- Les cas d'usage se testent sans base ni réseau, avec ces faux.
- Structure : préparer, agir, vérifier. Un test décrit un comportement.

## Conventions
- Classes en anglais, `final readonly` pour DTO et value objects.
- Aucune logique métier dans les contrôleurs.

## Règles pour l'IA
- Ne jamais lire ni modifier `.env`.
- Ne jamais modifier `deptrac.yaml` ni baisser le niveau PHPStan pour faire passer un contrôle.
- Proposer un plan avant toute modification touchant plusieurs fichiers.
- Expliquer le pourquoi de chaque choix d'architecture.