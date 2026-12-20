# Décisions

Chaque décision tient en une ligne avec son pourquoi. Révisable si besoin, avec trace dans l'historique Git.

| Décision                                                                  | Pourquoi                                                                                                   |
| ------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| Cœur en PHP pur, séparé de WordPress                                      | testable en ligne de commande, durable, adaptable à un autre CMS                                           |
| Markdown : sous-ensemble écrit à la main                                  | aucune dépendance, surface d'attaque réduite, HTML échappé                                                 |
| Aucune dépendance externe                                                 | code minimal, installation simple, rien à maintenir                                                        |
| Champs du front matter en anglais                                         | usage courant, lisible par tous les contributeurs                                                          |
| Aucun champ « traducteur »                                                | la langue vient du dossier, l'auteur de l'historique Git                                                   |
| Un seul réglage de structure : le dossier racine                          | un champ, un test ; défaut `articles/`                                                                     |
| Signature HMAC SHA-256 du webhook                                         | refuser toute requête qui ne vient pas de GitHub                                                           |
| Route REST publique, protégée par la signature                            | GitHub ne peut pas s'authentifier à WordPress ; la signature, calculée sur le corps brut, prouve l'origine |
| Adaptateur sans logique, testé avec de faux objets WordPress              | la sécurité reste dans le cœur ; le test tourne en CLI sans WordPress                                      |
| Token et secret chiffrés (sodium), clé dérivée de AUTH_KEY                | une fuite de la base ne révèle pas le token, la clé reste dans wp-config.php                               |
| Tests nommés `test_<dossier>_<fichier>.php`                               | un test par fichier, vérifiable par le hook et la CI                                                       |
| Limite de 100 lignes pour le code, `.md` exemptés                         | code lisible et modulaire, docs libres                                                                     |
| Port injecté pour la publication                                          | le cœur ne connaît pas WordPress                                                                           |
| Article retrouvé par son chemin (méta ghmd_chemin)                        | mise à jour sans doublon                                                                                   |
| Chiffrement dans un module du cœur, lecture de AUTH_KEY dans l'adaptateur | le cœur reste testable sans WordPress                                                                      |

## Plugins similaires

Cinq plugins ont été repérés, puis filtrés : trois conservés. Fonctions annoncées sur leurs fiches, sans audit du code.

| Plugin            | Ce qu'il fait                                | Ce que nous cherchons en plus        |
| ----------------- | -------------------------------------------- | ------------------------------------ |
| Repo Bridge Forge | Markdown + front matter, webhook HMAC        | cœur découplé et testé               |
| Git it Write      | publie des Markdown, mise à jour par webhook | signature, dépôts privés, tests      |
| Markdown Webhook  | récupère une archive du dépôt                | mise à jour ciblée d'un seul article |

Écartés : « WordPress <--> GitHub Sync » (échange en HTML, testé jusqu'à WordPress 4.8) et « Documents from Git » (fiche peu détaillée).
