# Vision

## Ce que fait l'application aujourd'hui
Un formulaire permet de poser une question à des agents IA, qui répondent
via une API (Ollama). L'historique des conversations est conservé en base
avec Doctrine.

## À quoi elle me sert, et à qui d'autre elle pourrait servir
C'est ma base propre, opérationnelle, encadrée et professionnelle. Un
développeur pro doit pouvoir la récupérer, la comprendre grâce à un exemple
d'utilisation, et partir dans la direction de son choix sur des fondations
solides et conventionnelles, côté frontend comme backend.

## Direction
Quoi que je construise dessus, l'IA doit m'encadrer : architecture, façon de
faire et logique d'intégration doivent rester exemplaires et conventionnelles.

## Hors périmètre (proposé, à valider)
- Faire du chat un produit riche en fonctionnalités : il n'est qu'un exemple.

## Choix techniques
- Décidés : architecture hexagonale (Domain, Application, Infrastructure),
  mapper entre Domain et entités Doctrine, PHPStan niveau 6, Deptrac,
  PHPUnit avec faux en mémoire, tout via Docker.
- Encore ouverts : ModelVersion ou identifiant stable pour désigner un modèle ;
  second fournisseur d'IA ; modèle de Domain pour Agent ; frontend (à définir).