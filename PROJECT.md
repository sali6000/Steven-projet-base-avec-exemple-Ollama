# Documentation du projet

## 1. Présentation

Le dépôt contient une application Symfony de chat avec des agents spécialisés pilotés par un modèle de langage local via Ollama. Un visiteur saisit une question dans un formulaire web ; l’application la transmet à une liste d’agents, chacun recevant un prompt construit à partir de son métier, de sa personnalité, d’instructions et d’un contexte enregistrés en base. Les réponses sont affichées sur la page.

Le code permet d’établir cette finalité technique, mais ne documente pas de public cible formel, de cas d’usage métier précis ni de proposition de valeur commerciale. Ces éléments ne sont donc pas précisés ici.

## 2. Fonctionnalités observées

### Chat web avec plusieurs agents

- Route `GET|POST /`, nommée `app_chat`, rend le formulaire `ChatType`.
- Le formulaire contient un champ `question` et un bouton « Envoyer ». Le modèle de formulaire porte une contrainte `NotBlank`.
- Sur un POST valide, `ChatController` transmet la question à `SendMessageToAgents` avec l’identifiant de conversation `6` et les codes d’agent `agent_test` et `orne` inscrits en dur.
- Le cas d’utilisation vérifie d’abord l’existence de la conversation puis charge les agents par code. L’absence d’un des éléments provoque une `RuntimeException`.
- La question est enregistrée avec l’auteur `me`. Pour chaque agent, l’application compose un prompt, appelle le modèle configuré sur la conversation, enregistre la réponse avec l’auteur `agent` et l’identifiant de l’agent, puis retourne un `AgentAnswer`.
- Le template affiche la question, les données des agents (métiers et personnalités) et leurs réponses. Les résultats ne sont présentés qu’après soumission valide.

Les appels aux agents sont faits séquentiellement dans une boucle. Le flux ne transmet pas l’historique complet de la conversation au modèle : l’appel comprend un message système et la question courante.

### Chargement des données d’agent

`GetAgentByCode` délègue la recherche au dépôt d’agents. L’implémentation Doctrine convertit l’entité et ses associations en DTO de prompt. Le cas d’utilisation du chat n’utilise toutefois pas ce service : il appelle directement l’interface du dépôt.

### Fonctions présentes dans les modèles mais non exposées comme parcours

Le schéma et les entités décrivent des modèles IA, agents, métiers, personnalités, instructions, contextes, conversations et messages. Le code fourni ne contient pas d’interface d’administration ou de CRUD pour ces données. `GetConversationById` permet une lecture applicative isolée, mais aucune route ne l’expose dans le projet observé.

## 3. Architecture et flux

Le code est organisé en couches sous `src/` :

- `Controller/` : adaptateur HTTP Symfony. `ChatController` lie le formulaire au cas d’utilisation et prépare les variables du template.
- `Form/` : type Symfony et modèle de saisie validé.
- `Application/` : cas d’utilisation, interfaces de ports et DTO. `SendMessageToAgents` orchestre la persistance et l’appel IA.
- `Domain/Chat/` : objets immuables `ChatConversation` et `ChatMessage`, utilisés comme modèles de transfert métier vers les ports de persistance.
- `Entity/` : entités Doctrine persistées.
- `Infrastructure/API/` : client HTTP Ollama.
- `Infrastructure/Persistence/Doctrine/` : adaptateurs Doctrine des interfaces applicatives pour agents, conversations et messages.
- `Repository/` : dépôts Doctrine générés pour les autres entités, sans logique métier spécifique visible.

Les interfaces applicatives sont associées explicitement à leurs implémentations dans `config/services.yaml`. L’autowiring et l’autoconfiguration sont activés pour les services `App\`.

### Flux d’une soumission valide

1. Symfony reçoit le POST sur `/` et traite `ChatType`.
2. La contrainte `NotBlank` valide la question.
3. Le contrôleur appelle `SendMessageToAgents(6, question, [agent_test, orne])`.
4. Le dépôt de conversation convertit la ligne Doctrine en DTO domaine et fournit le numéro de version du modèle comme code Ollama.
5. Le dépôt d’agents construit un `AgentPromptData` par agent depuis les associations Doctrine.
6. Le message utilisateur est converti en entité Doctrine et persisté.
7. Pour chaque agent, le cas d’utilisation assemble un prompt à partir des noms/prompts de métiers, prompts de personnalité, règles et contextes ; appelle `ChatModelApiInterface` ; persiste la réponse.
8. Le contrôleur rend `chat/index.html.twig` avec les résultats.

Chaque `persistMessage()` appelle `flush()` immédiatement. Il n’y a pas de transaction métier explicite encadrant la question et toutes les réponses : un échec Ollama ou de persistance après une écriture peut laisser un échange partiel en base.

## 4. Domaine et données

### Entités et relations

- **Model** : code, nom, description, version et indicateur actif. Un modèle peut être associé à plusieurs agents et conversations.
- **Agent** : code, nom, description, indicateur actif et modèle facultatif. Associé à plusieurs métiers (`Job`), personnalités (`Personnality`), contextes (`Context`) et instructions (`Instruction`). Peut être lié à plusieurs messages.
- **Job** : code, nom, description, prompt, indicateur actif ; relation plusieurs-à-plusieurs avec les agents.
- **Personnality** : mêmes types de champs que Job ; relation plusieurs-à-plusieurs avec les agents.
- **Context** : mêmes types de champs que Job ; relation plusieurs-à-plusieurs avec les agents.
- **Instruction** : mêmes types de champs que Job ; relation plusieurs-à-plusieurs avec les agents.
- **ChatConversation** : titre, date de création et modèle obligatoire ; contient une collection de messages.
- **ChatMessage** : contenu texte, auteur, date de création, conversation facultative et agent facultatif.

Les relations ManyToMany sont déclarées sans logique d’ordre visible. Les indicateurs `isActive` existent, mais les recherches utilisées par le chat ne filtrent pas les agents, métiers, personnalités, contextes ou instructions inactifs. Les règles de prompt comprennent les instructions ; le HTML affiché présente métiers et personnalités mais pas contextes ni instructions.

Le terme `Personnality` est l’orthographe utilisée par les classes et le mapping existants.

### Valeurs de démonstration

`AppFixtures` crée un modèle `qwen3.5:0.8b`, deux agents (`agent_test` et `orne`), ainsi que deux métiers, personnalités, instructions et contextes. Il crée également une conversation intitulée `test de conversation`. Les valeurs de nom et description des objets créés via les helpers utilisent par défaut « aucun nom » et « aucune description ». Les fixtures ne sont exécutées automatiquement par aucun parcours HTTP visible ; elles doivent être chargées explicitement dans l’environnement approprié.

Le contrôleur utilise l’identifiant de conversation `6`, tandis que la fixture ne garantit pas cet identifiant dans une base ayant d’autres données. Le bon fonctionnement du parcours dépend donc de l’état et des identifiants réels en base.

## 5. Infrastructure et dépendances

- PHP requis : `>=8.5.12` dans `composer.json` ; l’image Docker de base utilise FrankenPHP avec PHP 8.5.
- Symfony : composants Framework, Console, Form, Validator, HttpClient, Twig, Runtime en version 8.1 ; Flex 2.
- Persistance : Doctrine ORM 3.7, DoctrineBundle 3.3, migrations 4.0 ; PostgreSQL configuré dans Docker et dans les valeurs par défaut de `DATABASE_URL`.
- Interface : rendu serveur Twig, aucune API HTTP métier ni JavaScript applicatif repéré.
- IA : client HTTP Symfony vers `/api/chat` sur `OLLAMA_BASE_URL` (par défaut `http://host.docker.internal:11434`). Le client envoie `model`, messages system/user, `think: false`, `stream: false`, `num_predict: 256`, et des délais de 600 secondes. Il attend `message.content` dans la réponse JSON.
- Docker Compose : service `php` FrankenPHP/Caddy, service PostgreSQL, Adminer exposé sur le port 8080 ; override de développement et configuration de production séparés. Ports HTTP/HTTPS par défaut 80/443, PostgreSQL publié en développement.
- Les fichiers `compose.yaml` contiennent aussi des variables et commentaires Mercure hérités du squelette, mais aucune intégration Mercure côté application n’est installée dans les dépendances observées.

La configuration Doctrine lit `DATABASE_URL`. En environnement Compose, cette valeur pointe vers le service `database`. La configuration locale du `.env` pointe vers `127.0.0.1:5432`.

## 6. Sécurité et validation

- Aucun bundle Security, authentificateur, utilisateur, mécanisme de connexion, rôle ou contrôle d’accès n’est présent dans `composer.json`, `config/bundles.php` ou les sources observées. La route de chat est donc sans authentification ni autorisation applicative visibles.
- Le formulaire bénéficie de la configuration CSRF Symfony (`csrf.yaml`, identifiant `submit`).
- La seule validation métier de la saisie observée est `NotBlank` sur la question. Aucune limite de longueur, contrainte de contenu ou limitation de débit n’est configurée dans les classes inspectées.
- Le contenu du formulaire et des réponses est rendu via les mécanismes Twig habituels ; aucun rendu explicitement non échappé n’a été repéré dans le template.
- Le client Ollama utilise le serveur désigné par configuration et n’ajoute pas de secret ni d’authentification dans la requête. Les erreurs HTTP/JSON peuvent remonter au niveau du parcours ; aucune gestion utilisateur dédiée n’est visible.
- Les valeurs par défaut de développement contiennent un secret applicatif vide dans `.env` et des identifiants PostgreSQL de développement ; Compose indique lui-même que le mot de passe doit être changé en production. Les secrets de déploiement doivent être fournis par l’environnement, conformément à la configuration du projet.

## 7. État, limites et points d’attention

### Implémenté

- Page de chat Symfony avec formulaire, validation non vide et rendu des réponses.
- Orchestration séquentielle de plusieurs agents, génération de prompts et appels Ollama.
- Persistance Doctrine des questions et réponses et des entités de configuration.
- Modèle PostgreSQL, migrations et fixture de données de démonstration.
- Conteneurisation FrankenPHP/Caddy et PostgreSQL via Compose.

### Limites visibles dans le code

- Conversation ID et codes d’agents sont codés en dur dans le contrôleur ; aucune création ni sélection de conversation/agents par l’utilisateur n’est proposée.
- Un jeu de fixtures déterministe ne garantit pas l’identifiant `6` utilisé par le contrôleur.
- Le template est un gabarit de contact réutilisé : titre « Contact », références à « Renove Construct », texte de devis/réponse et flashes ; ces contenus ne correspondent pas au chat. Le template ne montre pas les messages antérieurs.
- Le contrôleur n’envoie pas l’historique au modèle, et le client IA ne reçoit que la question courante.
- Les champs `isActive`, les paramètres descriptifs et la relation Agent→Model ne pilotent pas la sélection utilisée par le chat ; le modèle d’appel vient de la conversation.
- Le prompt assemble les métiers, personnalités, règles et contextes. Les champs descriptifs et noms de personnalité ne sont pas intégrés au texte système, même si certains sont affichés.
- Pas de gestion d’erreur fonctionnelle, de reprise, de parallélisme, de streaming ou de réponse progressive visible.
- Aucun test applicatif n’apparaît dans l’arborescence fournie ; aucune couverture de test ne peut être attestée.
- Les migrations historiques montrent plusieurs évolutions/renommages de schéma ; la définition actuelle à considérer est celle des entités et de l’ensemble des migrations, et l’état réel de la base dépend des migrations effectivement appliquées.

### Non établi / à confirmer

- Le public cible, les règles métier attendues et les scénarios de production ne sont pas précisés dans les sources.
- Le fonctionnement effectif dépend de la disponibilité du serveur Ollama, du modèle téléchargé, d’une base migrée et de données dont les identifiants concordent.
- La présence d’un déploiement réel, de supervision, sauvegardes, politique de conservation des conversations ou exigences de confidentialité n’est pas déterminable depuis le code.
- Le README à la racine décrit principalement le squelette Symfony Docker ; il ne constitue pas une documentation fonctionnelle de l’application.

## 8. Repères de navigation

- Route et orchestration HTTP : `src/Controller/ChatController.php`
- Cas d’utilisation principal : `src/Application/Chat/UseCase/SendMessageToAgents.php`
- Adaptateur Ollama : `src/Infrastructure/API/OllamaChatClient.php`
- Ports applicatifs : `src/Application/Chat/Interface/` et `src/Application/Agent/Interface/`
- Mapping des agents et conversions Doctrine : `src/Infrastructure/Persistence/Doctrine/`
- Entités : `src/Entity/`
- Objets domaine : `src/Domain/Chat/`
- Formulaire et validation : `src/Form/`
- Interface : `templates/chat/index.html.twig`
- Données de démo : `src/DataFixtures/AppFixtures.php`
- Versions et recettes : `composer.json`, `symfony.lock`
- Runtime : `compose.yaml`, `compose.override.yaml`, `compose.prod.yaml`, `Dockerfile`, `frankenphp/`
