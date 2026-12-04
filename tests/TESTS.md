
Chaque couche est testée isolément, en remplaçant ce qui est autour d'elle, sauf ce qu'on teste justement.

┌───────────────┬─────────────────────────────────────────────────────────────────┬───────────────────────────────┐
│   Ce qu'on    │                        Ce qu'on remplace                        │       Ce qui reste réel       │
│     teste     │                                                                 │                               │
├───────────────┼─────────────────────────────────────────────────────────────────┼───────────────────────────────┤
│ Domain, cas   │ les ports → faux en mémoire (tests/Fake/)                       │ le Domain, l'Application      │
│ d'usage       │                                                                 │                               │
├───────────────┼─────────────────────────────────────────────────────────────────┼───────────────────────────────┤
│ Contrôleur    │ les ports → les mêmes faux (when@test)                          │ Symfony, le routage, le       │
│               │                                                                 │ formulaire, le contrôleur     │
├───────────────┼─────────────────────────────────────────────────────────────────┼───────────────────────────────┤
│ Repository    │ rien                                                            │ la vraie base de test         │
│ Doctrine      │                                                                 │                               │
├───────────────┼─────────────────────────────────────────────────────────────────┼───────────────────────────────┤
│               │ le réseau → MockHttpClient                                      │ le code du client : la        │
│ Client Ollama │ (tests/Infrastructure/API/OllamaChatClientTest.php:11)          │ requête construite, la        │
│               │                                                                 │ réponse traduite              │
└───────────────┴─────────────────────────────────────────────────────────────────┴───────────────────────────────┘

Pourquoi les repositories touchent la vraie base ? Parce qu'un repository est la conversation avec la base. Le tester avec un faux, ce serait tester le faux. Il faut vérifier que les requêtes SQL fonctionnent vraiment et que la traduction entité → Domain est juste. Pour que ces tests restent indépendants, chaque test est annulé à la fin (transaction annulée par dama/doctrine-test-bundle).

Ce que les tests apportent vraiment

Éviter la base et le réseau n'est qu'un moyen. Le but :

- une preuve : chaque comportement décrit est vérifié automatiquement ;
- un filet : quand tu modifies du code, composer qa te dit en quelques secondes si tu as cassé quelque chose ;
- de la vitesse : sans base ni réseau, des centaines de tests tournent en quelques secondes, donc tu les lances souvent.

Leur limite

Aucun test ici n'appelle le vrai Ollama, et aucun ne vérifie que les faux se comportent exactement comme les vrais repositories. Pour finir, il reste donc toujours une vérification à la main dans l'application qui tourne.

Analogie:
dans un test de cas d'usage, on teste le vigile :

- laisse-t-il entrer quelqu'un qui respecte le dress code ?
- refoule-t-il celui qui ne le respecte pas, avec la bonne raison (l'exception dédiée) ?
- note-t-il bien l'entrée dans son registre (l'enregistrement) ?

Le costume sans marque n'est qu'un figurant : il sert à mettre le vigile en situation.

Savoir si les vrais costumes de marque respectent le dress code, c'est une autre vérification, faite à part : ce sont les tests d'Infrastructure. Là, on essaie le vrai costume (le vrai repository contre la vraie base de test).

La limite à garder en tête

Si le costume sans marque respecte le dress code un peu différemment du vrai (le faux renvoie les messages triés, le vrai non), le vigile passe le test mais pourrait réagir autrement avec un vrai client. C'est le risque des faux. On le réduit en gardant les faux très simples et fidèles au contrat du port.