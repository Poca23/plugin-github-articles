# Décisions

Chaque décision tient en une ligne avec son pourquoi. Révisable si besoin, avec trace dans l'historique Git.

## Architecture

| Décision                                                                                         | Pourquoi                                                                                     |
| ------------------------------------------------------------------------------------------------ | -------------------------------------------------------------------------------------------- |
| Cœur en PHP pur, séparé de WordPress                                                             | testable en ligne de commande, durable, adaptable à un autre CMS                             |
| Adaptateur sans logique, testé avec de faux objets WordPress, puis vérifié sur un WordPress réel | la sécurité reste dans le cœur ; le test tourne en CLI, le test réel confirme le branchement |
| Port injecté pour la publication                                                                 | le cœur ne connaît pas WordPress                                                             |
| Chiffrement dans un module du cœur, lecture de `AUTH_KEY` dans l'adaptateur                      | le cœur reste testable sans WordPress                                                        |
| Aucune dépendance externe                                                                        | code minimal, installation simple, rien à maintenir                                          |

## Articles et contenu

| Décision                                                                             | Pourquoi                                                                                                                                  |
| ------------------------------------------------------------------------------------ | ----------------------------------------------------------------------------------------------------------------------------------------- |
| Markdown : sous-ensemble écrit à la main                                             | aucune dépendance, surface d'attaque réduite, HTML échappé                                                                                |
| Champs du front matter en anglais                                                    | usage courant, lisible par tous les contributeurs                                                                                         |
| Aucun champ « traducteur »                                                           | la langue vient du dossier, l'auteur de l'historique Git                                                                                  |
| Un seul réglage de structure : le dossier racine                                     | un champ, un test ; défaut `articles/`                                                                                                    |
| Article retrouvé par son chemin (méta `ghmd_chemin`)                                 | mise à jour sans doublon                                                                                                                  |
| Fichier supprimé dans GitHub = article mis en corbeille                              | une suppression par erreur reste récupérable                                                                                              |
| Catégories créées à la volée ; fichier d'administration chargé si la fonction manque | la route REST s'exécute hors administration, où `wp_create_category` est absente (bogue trouvé au test réel)                              |
| Auteur de l'article = utilisateur d'identifiant 1                                    | un article sans auteur s'affichait sans signature (défaut trouvé au test réel) ; limite connue si l'administrateur a un autre identifiant |

## Sécurité

| Décision                                                                | Pourquoi                                                                                                   |
| ----------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| Signature HMAC SHA-256 du webhook                                       | refuser toute requête qui ne vient pas de GitHub                                                           |
| Route REST publique, protégée par la signature                          | GitHub ne peut pas s'authentifier à WordPress ; la signature, calculée sur le corps brut, prouve l'origine |
| Token et secret chiffrés (sodium), clé dérivée de `AUTH_KEY`            | une fuite de la base ne révèle pas le token, la clé reste dans `wp-config.php`                             |
| Champs token et secret jamais réaffichés ; vide = inchangé              | pas de fuite par le formulaire, pas de ressaisie à chaque enregistrement                                   |
| Token GitHub « fine-grained », un seul dépôt, Contents en lecture seule | droits minimaux pour un dépôt privé                                                                        |
| Page de réglages réservée aux administrateurs, avec nonce               | éviter l'accès non autorisé et les requêtes forgées                                                        |

## Qualité et organisation

| Décision                                                         | Pourquoi                                                                   |
| ---------------------------------------------------------------- | -------------------------------------------------------------------------- |
| Tests nommés `test_<dossier>_<fichier>.php`                      | un test par fichier, vérifiable par le hook et la CI                       |
| Limite de 100 lignes pour le code, `.md` exemptés                | code lisible et modulaire, docs libres                                     |
| GitFlow : une branche par étape depuis `develop`                 | historique lisible, CI par branche                                         |
| Test réel sur WordPress (Docker) avec un webhook simulé et signé | GitHub ne joint pas `localhost` ; la signature simulée suit le même calcul |

## Plugins similaires

Cinq plugins ont été repérés, puis filtrés : trois conservés. Fonctions annoncées sur leurs fiches, sans audit du code.

| Plugin            | Ce qu'il fait                                | Ce que nous cherchons en plus        |
| ----------------- | -------------------------------------------- | ------------------------------------ |
| Repo Bridge Forge | Markdown + front matter, webhook HMAC        | cœur découplé et testé               |
| Git it Write      | publie des Markdown, mise à jour par webhook | signature, dépôts privés, tests      |
| Markdown Webhook  | récupère une archive du dépôt                | mise à jour ciblée d'un seul article |

Écartés : « WordPress <--> GitHub Sync » (échange en HTML, testé jusqu'à WordPress 4.8) et « Documents from Git » (fiche peu détaillée).
