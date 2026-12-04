# Concepts

Ce document explique les idées derrière l'architecture, avec un exemple
volontairement différent du projet : la vente de produits (commande, stock,
produit). Le code de ce document est **illustratif** : il n'existe pas dans
`src/`. Pour le trajet réel d'une requête dans le projet, voir
docs/03-guide-du-code.md.

## Dans quel ordre construire

| Étape | Couche | Contenu |
| --- | --- | --- |
| 1 | Domain | règles et objets métier (`Product`, `Order`, `Price`, `Quantity`…) |
| 2 | Application | cas d'usage et ports (interfaces) dont ils ont besoin, testés tout de suite avec des faux en mémoire (`tests/Fake/`) |
| 3 | Infrastructure | entités Doctrine, repositories qui implémentent les ports, migrations |
| 4 | Présentation | contrôleurs, formulaires |

**Pourquoi les ports avant Doctrine ?** C'est le cas d'usage qui dit ce dont
il a besoin (« trouve-moi une commande par son identifiant ») ; Doctrine vient
ensuite satisfaire ce besoin. Commencer par les entités, c'est laisser les
tables dicter la forme du métier.

**Après l'étape 2, le comportement est complet et vérifié, sans base ni
réseau.** Le test appelle le cas d'usage exactement comme le ferait un
contrôleur : il prend la place de l'appelant, il ne passe par aucun
contrôleur. Les faux de `tests/Fake/` prennent, eux, la place de
l'Infrastructure. Personne ne peut encore utiliser l'application (pas de
page), mais tout ce qu'elle doit faire est prouvé.

**Une tranche à la fois.** On ne modélise pas tout le Domain d'avance : on
prend une fonctionnalité (« ajouter un produit au panier ») et on traverse les
quatre couches pour elle seule, puis la suivante. Les vraies règles se
découvrent en les implémentant ; un grand Domain conçu sur papier se trompe
toujours quelque part.

## Le Domain dit ce que le métier permet

Le Domain ne contient pas seulement des données, il contient des **règles** :

- données : un produit a un nom et un prix ;
- règles : un prix ne peut pas être négatif ; on ne commande pas un produit
  hors stock ; une commande validée ne se modifie plus ; le total est la
  somme des lignes.

Il **décide** (« 5 demandés, 3 disponibles : refusé ») et ignore tout du
reste : il ne sait pas qu'une base existe, ni qu'un e-mail doit partir.

La règle vit dans l'objet qui la protège :

```php
// Domain/Stock/Stock.php
public function reserve(Quantity $quantity): void
{
    if ($quantity->isGreaterThan($this->available)) {
        throw InsufficientStockException::forProduct($this->productId, $quantity, $this->available);
    }
    $this->available = $this->available->minus($quantity);
}
```

**Pourquoi pas dans le cas d'usage ?** Plusieurs cas d'usage réservent du
stock : commande d'un client, commande passée par un administrateur, import
en masse. Écrite dans l'un d'eux, la règle doit être recopiée dans les
autres, et le jour où l'un l'oublie, on vend ce qu'on n'a pas. Dans le
Domain, aucun chemin ne la contourne : on ne peut pas réduire un `Stock` sans
passer par `reserve()`.

> Le test : si un autre cas d'usage pouvait oublier la règle, elle est au
> mauvais endroit.

## Le cas d'usage dit ce que l'application fait

Un cas d'usage correspond à une intention de l'utilisateur (« ajouter au
panier », « valider la commande »). Il ne décide pas, il **coordonne** :

- il charge les objets nécessaires, par les ports ;
- il demande au Domain d'agir, dans le bon ordre ;
- il enregistre les résultats, par les ports ;
- il parle au monde extérieur (e-mail de confirmation, paiement), toujours
  par des ports ;
- il traduit les cas « introuvable » en exceptions dédiées ;
- il renvoie un DTO à l'appelant.

```php
// Application/Order/UseCase/AddProductToOrder.php
$order = $this->orders->findById($orderId) ?? throw OrderNotFoundException::withId($orderId);
$stock = $this->stocks->findByProduct($productId) ?? throw StockNotFoundException::forProduct($productId);

$stock->reserve($quantity);              // le Domain décide
$order->addLine($productId, $quantity);  // le Domain décide (commande déjà validée ?)

$this->stocks->save($stock);
$this->orders->save($order);
```

> Le test : un `if` métier dans un cas d'usage (« si le stock est à
> zéro… ») appartient probablement au Domain.

Le contrôleur n'est qu'une porte d'entrée parmi d'autres : une commande
console ou une API appelleraient le même cas d'usage. C'est pourquoi il ne
contient aucune logique métier.

## Entité Doctrine et objet du Domain : deux classes

Chaque concept enregistré existe en deux exemplaires :

- l'objet du **Domain** (`src/Domain/Chat/ChatConversation.php`), en PHP pur ;
- l'**entité Doctrine** (`src/Infrastructure/Persistence/Doctrine/Entity/ChatConversation.php`),
  qui porte les attributs `#[ORM\...]` décrivant la table.

Le repository traduit de l'une à l'autre : entité vers Domain à la lecture,
Domain vers entité avant `persist()` et `flush()` à l'écriture.

D'autres projets n'ont qu'une classe, celle du Domain, et décrivent la table
dans un fichier XML à part : moins de code, mais Doctrine impose alors ses
contraintes au Domain (collections Doctrine, propriétés écrites sans passer
par le constructeur), et ce couplage échappe à Deptrac. Ce projet a choisi
deux classes : la frontière se voit dans le code et l'outil la vérifie.

On extrait la traduction dans une classe « mapper » dédiée seulement quand
elle sert à plusieurs endroits ou devient assez complexe pour mériter son
propre test.

Les value objects (`ModelVersion`) sont rangés avec leur concept
(`Domain/Chat/`), pas dans un dossier `ValueObject/` : ce qui change ensemble
vit ensemble.

## Tester chaque couche

Chaque couche est testée isolément : on remplace ce qui l'entoure, sauf ce
qu'on teste justement.

| Ce qu'on teste | Ce qu'on remplace | Ce qui reste réel |
| --- | --- | --- |
| Domain, cas d'usage | les ports, par des faux en mémoire (`tests/Fake/`) | le Domain, l'Application |
| Contrôleur | les ports, par les mêmes faux (`when@test` dans `config/services.yaml`) | Symfony, le routage, le formulaire, le contrôleur |
| Repository Doctrine | rien | la vraie base de test |
| Client Ollama | le réseau, par `MockHttpClient` | le code du client : la requête construite, la réponse traduite |

**Pourquoi les repositories touchent la vraie base ?** Un repository *est*
la conversation avec la base : le tester avec un faux, ce serait tester le
faux. Chaque test est annulé à la fin (transaction annulée par
dama/doctrine-test-bundle), pour rester indépendant des autres.

**Ce que les tests apportent.** Éviter la base et le réseau n'est qu'un
moyen. Le but : une **preuve** (chaque comportement est vérifié
automatiquement), un **filet** (`composer qa` signale en quelques secondes ce
qu'une modification a cassé) et de la **vitesse** (on les lance souvent).

**Ce qu'un test de cas d'usage vérifie.** Imaginez un vigile à l'entrée d'une
boîte de nuit, qui applique un dress code. Le test vérifie le vigile (le cas
d'usage) : laisse-t-il entrer qui respecte le dress code, refoule-t-il les
autres avec la bonne raison (l'exception dédiée), note-t-il l'entrée dans son
registre (l'enregistrement) ? Le faux est un costume sans marque qui respecte
le dress code (le port) : un figurant qui met le vigile en situation. Savoir
si les vrais costumes de marque (les vrais adapters) respectent le dress
code, c'est une autre vérification : les tests d'Infrastructure.

**Leur limite.** Aucun test n'appelle le vrai Ollama, et aucun ne vérifie que
les faux se comportent exactement comme les vrais repositories. Si un faux
respecte le port un peu différemment du vrai (il trie les messages, le vrai
non), le cas d'usage passe le test mais pourrait réagir autrement en
production. On réduit ce risque en gardant les faux très simples et fidèles
au contrat du port, et on termine toujours par une vérification à la main
dans l'application qui tourne.
