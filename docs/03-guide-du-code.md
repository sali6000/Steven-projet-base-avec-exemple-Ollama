# Guide du code

Ce guide se lit avant le code. Il suit **une question posée dans le
navigateur** jusqu'aux agents IA, puis le chemin du retour jusqu'à l'écran.
À chaque étape : le fichier concerné, son rôle, et ce qui se passe quand
quelque chose échoue. Les idées derrière ce découpage (où placer une règle,
pourquoi deux classes par concept, comment tester chaque couche) sont
expliquées dans docs/04-concepts.md.

## Le vocabulaire en une page

| Mot | Ce que c'est | Exemple dans le projet |
| --- | --- | --- |
| **Couche** | Un groupe de fichiers avec une responsabilité et des règles de dépendance. Une couche « intérieure » ne connaît jamais une couche « extérieure ». | `src/Domain`, `src/Application`, `src/Infrastructure` |
| **Domain** | Le cœur métier, en PHP pur : les objets et les règles qui seraient vrais même sans Symfony, sans base, sans Ollama. | `Agent` sait construire son prompt |
| **Application** | Les **cas d'usage** : ce que l'application sait faire, étape par étape. Un cas d'usage orchestre, il ne sait ni lire une base ni appeler une API. | `SendMessageToAgents` |
| **Port** | Une interface définie par l'Application pour dire « j'ai besoin de ceci », sans dire comment c'est fait. | `ChatModelApiInterface` : « je dois pouvoir poser une question à un modèle » |
| **Adapter** | La classe de l'Infrastructure qui implémente un port avec une vraie technologie. | `OllamaChatClient` implémente `ChatModelApiInterface` avec HTTP |
| **Entité Doctrine** | Une classe dont chaque objet correspond à une ligne en base. Elle ne sort jamais de l'Infrastructure. | `Infrastructure/.../Entity/Agent.php` |
| **Repository** | L'adapter qui lit et écrit en base, et **traduit** les entités Doctrine en objets du Domain. | `AgentRepository` |
| **DTO** | Un simple porteur de données, sans règle métier, pour faire passer un résultat d'une couche à l'autre. | `AgentAnswer` (un agent et sa réponse) |
| **Value object** | Un petit objet du Domain défini par sa valeur, qui refuse d'exister s'il est invalide. | `ModelVersion` refuse une chaîne vide |
| **Faux (fake)** | Une implémentation d'un port, en mémoire, pour les tests : pas de base, pas de réseau. | `tests/Fake/InMemoryAgentRepository.php` |

**Pourquoi tout ce découpage ?** Pour pouvoir changer une technologie sans
toucher au métier (remplacer Ollama par un autre fournisseur ne demande qu'un
nouvel adapter) et pour tester chaque morceau seul, vite, sans base ni réseau.
Deptrac (`deptrac.yaml`) vérifie à chaque `composer qa` que personne ne
franchit une frontière interdite.

## Le trajet d'une question

### 1. Le navigateur demande la page

Vous ouvrez `https://localhost/conversations/6`.

- **`src/Presentation/Controller/ChatController.php`** reçoit la requête. L'attribut
  `#[Route('/conversations/{id}')]` indique à Symfony que cette méthode répond
  à cette adresse, et que `{id}` (ici 6) arrive dans le paramètre `int $id`.
- Le contrôleur demande la conversation au cas d'usage
  **`src/Application/Chat/UseCase/GetConversationById.php`**.
- *Si elle n'existe pas* : le contrôleur répond **404** (page introuvable).

### 2. Le formulaire

- **`src/Presentation/Form/ChatType.php`** décrit le formulaire : un champ `question` et un
  bouton « Envoyer ».
- **`src/Presentation/Form/Model/ChatMessageFormModel.php`** est l'objet que le formulaire
  remplit. Sa contrainte `#[Assert\NotBlank]` refuse une question vide.
- **`templates/chat/index.html.twig`** affiche la page (formulaire, puis
  réponses s'il y en a).
- *Si la question est vide* : la page revient avec un message d'erreur et le
  statut **422** (données invalides). Rien n'est enregistré.

### 3. Le cas d'usage prend le relais

Quand vous envoyez une question valide, le contrôleur appelle
**`src/Application/Chat/UseCase/SendMessageToAgents.php`** avec trois choses :
l'ID de la conversation, votre question, et la liste des codes d'agents.

Ces codes ne sont pas écrits dans le code : ils viennent du paramètre
`app.chat.agent_codes` de **`config/services.yaml`**. Changer les agents
interrogés est une décision de configuration, pas une modification de PHP.

Le cas d'usage travaille dans cet ordre, et l'ordre compte :

1. **Tout vérifier d'abord** : la conversation existe-t-elle ? chaque agent
   existe-t-il ? Si non, il s'arrête avec une exception dédiée
   (`ConversationNotFoundException`, `AgentNotFoundException`) **avant**
   d'avoir enregistré quoi que ce soit.
2. **Enregistrer votre question** (auteur `MessageAuthor::User`, écrit `me` en base).
3. **Pour chaque agent** : construire son prompt, interroger le modèle,
   enregistrer la réponse (auteur `MessageAuthor::Agent`, écrit `agent` en base).
4. **Renvoyer** la liste des réponses (`AgentAnswer`) au contrôleur.

Le cas d'usage ne sait pas *comment* on lit la base ou appelle Ollama. Il
reçoit dans son constructeur des **ports** :

| Port (Application) | Rôle | Adapter en production (Infrastructure) |
| --- | --- | --- |
| `Application/Chat/Interface/ChatConversationRepositoryInterface` | trouver une conversation | `ChatConversationRepository` (Doctrine) |
| `Application/Agent/Interface/AgentRepositoryInterface` | trouver un agent par son code | `AgentRepository` (Doctrine) |
| `Application/Chat/Interface/ChatMessageRepositoryInterface` | enregistrer un message | `ChatMessageRepository` (Doctrine) |
| `Application/Chat/Interface/ChatModelApiInterface` | poser une question à un modèle | `OllamaChatClient` (HTTP) |
| `Psr\Clock\ClockInterface` (standard PSR-20) | donner l'heure actuelle | horloge de `symfony/clock` |

Le branchement port → adapter est fait par Symfony, dans
**`config/services.yaml`** (les quatre premières lignes de `services`).

### 4. Le Domain construit le prompt

Le prompt est le texte qui dit au modèle « qui il est » avant votre question
(« Tu es un spécialiste : … Ta mission : … »).

- **`src/Domain/Agent/Agent.php`** le construit, avec `systemPrompt()`, à
  partir de ses métiers (`Job`), personnalités (`Personality`), règles et
  contextes.
- C'est **la règle métier principale du projet** : elle est dans le Domain,
  en PHP pur, et testée au caractère près (`tests/Domain/Agent/AgentTest.php`).

### 5. Les adapters font le vrai travail

**Lire un agent en base** —
`src/Infrastructure/Persistence/Doctrine/Repository/AgentRepository.php`
charge l'entité Doctrine `Agent` avec ses métiers, personnalités, instructions
et contextes, puis la **traduit** en `Domain\Agent\Agent`. Le reste de
l'application ne voit jamais une entité Doctrine.

**Interroger Ollama** — `src/Infrastructure/API/OllamaChatClient.php` envoie
une requête HTTP `POST /api/chat` avec le modèle de la conversation (par
exemple `qwen3.5:0.8b`), le prompt de l'agent et votre question.
*Si Ollama est injoignable, répond une erreur, ou renvoie une réponse
illisible* : l'adapter traduit l'erreur technique en exception du port
(`ChatModelUnreachableException` ou `InvalidChatModelResponseException`, deux
cas de `ChatModelException`). Le contrôleur l'attrape et affiche « Les agents
IA ne sont pas disponibles… » avec le statut **503**.

**Enregistrer un message** —
`src/Infrastructure/Persistence/Doctrine/Repository/ChatMessageRepository.php`
transforme le `Domain\Chat\ChatMessage` en entité Doctrine et l'écrit dans la
table `chat_message`, datée par l'horloge.

### 6. Le retour à l'écran

Le contrôleur reçoit la liste des `AgentAnswer` et la passe au template, qui
affiche pour chaque agent son nom, ses métiers, ses personnalités et sa
réponse.

## Résumé du trajet

```text
Navigateur
  → ChatController            (Présentation : HTTP, formulaire, codes d'erreur)
    → GetConversationById      (Application)
    → SendMessageToAgents      (Application : orchestre, dans le bon ordre)
      → AgentRepository        (Infrastructure : base → Domain\Agent\Agent)
      → Agent::systemPrompt()  (Domain : la règle métier)
      → OllamaChatClient       (Infrastructure : HTTP → Ollama)
      → ChatMessageRepository  (Infrastructure : Domain → base)
  ← template Twig              (affichage des réponses)
```

## Comment chaque étape est vérifiée

Tout se lance avec `docker compose exec php composer qa`.

| Ce qui est vérifié | Test | Avec quoi |
| --- | --- | --- |
| Le prompt d'un agent, au caractère près | `tests/Domain/Agent/AgentTest.php` | PHP pur |
| L'ordre et les règles du cas d'usage | `tests/Application/Chat/UseCase/SendMessageToAgentsTest.php` | faux en mémoire (`tests/Fake/`) |
| Les appels HTTP à Ollama et leurs erreurs | `tests/Infrastructure/API/OllamaChatClientTest.php` | `MockHttpClient` (faux serveur HTTP) |
| La traduction base ↔ Domain | `tests/Infrastructure/Persistence/Doctrine/Repository/` | vraie base `app_test`, chaque test annulé à la fin |
| La page entière : 200, 404, 422, 503 | `tests/Presentation/Controller/ChatControllerTest.php` | navigateur simulé, ports branchés sur les faux |

En plus des tests, `composer qa` lance :

- **PHP-CS-Fixer** : le code respecte le style standard PER.
- **PHPStan** (niveau 6) : les types sont cohérents partout, y compris avec
  le mapping Doctrine.
- **Deptrac** : aucune couche ne dépend d'une couche interdite.

## Où ajouter quoi

| Je veux… | Je crée… |
| --- | --- |
| une nouvelle règle métier | une méthode ou un objet dans `src/Domain/` + son test |
| une nouvelle action de l'application | un cas d'usage dans `src/Application/<Concept>/UseCase/` + son test avec des faux |
| un besoin vers l'extérieur (base, API) | un port dans `src/Application/<Concept>/Interface/`, son adapter dans `src/Infrastructure/`, et un faux dans `tests/Fake/` |
| une nouvelle page | une méthode de contrôleur qui appelle un cas d'usage, jamais un repository |
| un nouveau cas d'erreur | une exception dédiée dans `Exception/` de la couche qui porte la règle |
