# projetIA1

Base de départ **Symfony 8.1 / PHP 8.5** en **architecture hexagonale**,
encadrée par des outils qui vérifient l'architecture à chaque modification.

L'application d'exemple, un chat où l'on pose une question à des agents IA
servis par [Ollama](https://ollama.com), n'est là que pour montrer
l'architecture en action : ici, **la qualité compte plus que les
fonctionnalités**. Clonez-la, comprenez-la, puis partez dans votre propre
direction sur des fondations solides et conventionnelles.

## Ce que le projet montre

- **Quatre couches**, chacune avec ses règles de dépendance :

  ```text
  src/
  ├── Domain/          PHP pur : objets et règles métier (aucune dépendance)
  ├── Application/     cas d'usage, ports (interfaces), DTO, exceptions
  ├── Infrastructure/  adapters : Doctrine (entités, repositories, migrations), client HTTP Ollama
  └── Presentation/    contrôleurs, formulaires
  ```

- **Des frontières vérifiées par un outil** : [Deptrac](https://github.com/deptrac/deptrac)
  fait échouer le contrôle si une couche utilise une couche interdite (par
  exemple un contrôleur qui appelle un repository Doctrine).
- **Des tests à chaque niveau** : cas d'usage testés sans base ni réseau
  grâce à des faux en mémoire, contrôleurs testés avec un navigateur simulé,
  repositories testés contre une vraie base de test.
- **Un code commenté pour un développeur qui débute**, en français : chaque
  classe dit son rôle, sa couche et qui l'utilise.

## Prérequis

- [Docker Compose](https://docs.docker.com/compose/install/) v2.10 ou plus.
  Tout passe par Docker : ni PHP ni Composer à installer sur votre machine.
- [Ollama](https://ollama.com/download) installé sur votre machine, avec le
  modèle utilisé par les données d'exemple :

  ```bash
  ollama pull qwen3.5:0.8b
  ```

## Installation

1. Construire et démarrer les conteneurs (PHP/FrankenPHP, PostgreSQL,
   Adminer) :

   ```bash
   docker compose build --pull --no-cache
   docker compose up --wait
   ```

2. Indiquer où joindre Ollama, dans un fichier `.env.local` (ignoré par Git)
   à la racine. Depuis le conteneur, la machine hôte s'appelle
   `host.docker.internal` :

   ```dotenv
   OLLAMA_BASE_URL=http://host.docker.internal:11434
   ```

3. Créer les tables, puis charger les données d'exemple (un modèle, deux
   agents, une conversation) :

   ```bash
   docker compose exec php bin/console doctrine:migrations:migrate -n
   docker compose exec php bin/console doctrine:fixtures:load -n
   ```

4. Ouvrir <https://localhost/conversations/1> et accepter le certificat
   auto-signé. L'identifiant vaut 1 sur une base neuve. Chaque rechargement
   des fixtures l'augmente, car la purge vide les tables sans remettre le
   compteur à zéro. Pour le retrouver :

   ```bash
   docker compose exec php bin/console dbal:run-sql "SELECT id, title FROM chat_conversation"
   ```

   Adminer, pour consulter la base, est sur <http://localhost:8080>.

## Qualité

Une seule commande lance tous les contrôles :

```bash
docker compose exec php composer qa
```

| Outil | Vérifie |
| --- | --- |
| PHP-CS-Fixer | le style de code (PER Coding Style), en lecture seule |
| PHPStan (niveau 6) | la cohérence des types, y compris avec le mapping Doctrine |
| Deptrac | qu'aucune couche ne franchit une frontière interdite |
| PHPUnit | les tests |

Chaque outil se lance aussi seul : `composer cs`, `composer phpstan`,
`composer deptrac`, `composer test`. Pour corriger le style :
`composer cs:fix`.

Les tests de repositories ont besoin de la base de test. À créer une fois,
puis à migrer après chaque nouvelle migration :

```bash
docker compose exec php bin/console --env=test doctrine:database:create
docker compose exec php bin/console --env=test doctrine:migrations:migrate -n
```

## Documentation

À lire dans cet ordre :

1. [docs/01-vision.md](docs/01-vision.md) : l'intention du projet et les
   choix techniques décidés.
2. [docs/02-etat-actuel.md](docs/02-etat-actuel.md) : où en est le projet, ce
   qui reste à faire.
3. [docs/03-guide-du-code.md](docs/03-guide-du-code.md) : le trajet d'une
   question, du navigateur jusqu'aux agents IA, fichier par fichier. À lire
   avant le code.
4. [docs/04-concepts.md](docs/04-concepts.md) : les idées derrière
   l'architecture (où placer une règle, pourquoi deux classes par concept,
   comment tester chaque couche).

[CLAUDE.md](CLAUDE.md) rassemble les règles d'architecture, les conventions
et les commandes. Il sert aussi de consignes à l'assistant IA qui encadre le
développement.

## Crédits

L'environnement Docker vient de
[dunglas/symfony-docker](https://github.com/dunglas/symfony-docker)
(licence MIT).

## Licence

[MIT](LICENSE)
