1. Domain          règles et objets métier (Product, Order, Price, Quantity…)
2. Application     cas d'usage + ports (interfaces) qu'il exige
                   → testés tout de suite avec des faux en mémoire (tests/Fake/)
3. Infrastructure  entités Doctrine, repositories qui implémentent les ports, migrations
4. Présentation    contrôleurs, formulaires

À l'étape 2, ton application fonctionne déjà (EN PASSANT PAR LE CONTROLLER DU /Tests), testée, sans base de données. C'est le gain principal de cette architecture.

Tu ne modélises pas tout le Domain d'un coup avant de passer à la suite. Tu prends une fonctionnalité (ex. « ajouter un produit au panier ») et tu traverses les quatre couches pour elle seule. Puis la suivante. Pourquoi ? Parce que tu découvres les vraies règles en les implémentant, et un grand Domain conçu à l'avance sur papier se trompe toujours quelque part.