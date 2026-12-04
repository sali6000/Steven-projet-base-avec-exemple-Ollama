Le cas d'usage dit ce que l'application fait pour une intention précise de l'utilisateur (« ajouter au panier », « valider la commande »). Ses responsabilités :

- charger les objets nécessaires par les ports ;
- appeler le Domain dans le bon ordre ;
- enregistrer les résultats ;
- parler au monde extérieur : envoyer l'e-mail de confirmation, appeler le paiement (toujours par des ports) ;
- traduire les cas « introuvable » en exceptions dédiées ;
- renvoyer un DTO à l'appelant.

exemple:  "va chercher la commande et le stock (par les ports), les met face à face, enregistre le résultat"

Le cas d'usage ne « manipule » pas les données lui-même. Il coordonne :

1. il charge ce dont il a besoin, par un port (OrderRepositoryInterface::findById()) ;
2. il demande au Domain d'agir ($order->addLine(...)), et c'est le Domain qui applique la règle ;
3. il enregistre le résultat, par un port (save()).

Pour vérifier : si tu écris un if métier dans un cas d'usage (« si le stock est à zéro… »), demande-toi s'il n'appartient pas plutôt au Domain.

// Application/Order/UseCase/AddProductToOrder.php : réunir et coordonner
$order = $this->orders->findById($orderId) ?? throw OrderNotFoundException::withId($orderId);
$stock = $this->stocks->findByProduct($productId) ?? throw StockNotFoundException::forProduct($productId);

$stock->reserve($quantity);              // le Domain décide, et lève InsufficientStockException si besoin
$order->addLine($productId, $quantity);  // le Domain décide (commande déjà validée ?)

$this->stocks->save($stock);
$this->orders->save($order);