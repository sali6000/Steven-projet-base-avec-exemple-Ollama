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
- Décidé, pas encore appliqué : l'identité d'une conversation sera un UUID v7
  généré par l'application (symfony/uid), pour que le Domain puisse créer une
  conversation avant qu'elle soit enregistrée. Appliqué avec le premier cas
  d'usage de création de conversation, avec une migration de
  `chat_conversation.id` et de la clé étrangère de `chat_message`. Rien ne
  crée de conversation aujourd'hui : le faire avant serait du code inutilisé.
- Décidé : Agent est un objet du Domain (avec Job et Personality) qui porte
  la règle métier principale, la construction de son prompt système
  (`Agent::systemPrompt()`).
- Encore ouverts : ModelVersion ou identifiant stable pour désigner un modèle ;
  second fournisseur d'IA ; frontend (à définir).
