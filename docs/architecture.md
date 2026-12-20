# Architecture

Deux couches. Le cœur ne connaît pas WordPress.

## Vue d'ensemble

| Couche               | Fichiers                                                                                     | Rôle                                        |
| -------------------- | -------------------------------------------------------------------------------------------- | ------------------------------------------- |
| Cœur (PHP pur)       | `src/`                                                                                       | Logique métier, testée en ligne de commande |
| Adaptateur WordPress | `src/wordpress.php`, `src/portwp.php`, `src/pagereglages.php`, `src/secrets.php`, `ghmd.php` | Branche le cœur sur WordPress               |

## Cœur (PHP pur)

Testé en ligne de commande, sans dépendance externe.

| Module      | Rôle                                                                                                                      |
| ----------- | ------------------------------------------------------------------------------------------------------------------------- |
| frontmatter | lit le bloc `---` et valide les champs                                                                                    |
| markdown    | convertit le sous-ensemble en HTML échappé                                                                                |
| github      | liste et lit des fichiers via l'API HTTP native                                                                           |
| webhook     | vérifie la signature HMAC SHA-256, extrait les fichiers                                                                   |
| traitement  | signature d'abord (sinon 401), puis fichiers à publier ou supprimer                                                       |
| traductions | déduit la langue (fr, en) depuis le dossier                                                                               |
| reglages    | valide dépôt, branche, dossier racine, token, secret                                                                      |
| article     | transforme un fichier Markdown en article prêt à publier                                                                  |
| publication | lit les fichiers sur GitHub, appelle le port (enregistrer, supprimer) ; une erreur sur un fichier n'arrête pas les autres |
| chiffrement | chiffre et déchiffre (`sodium_crypto_secretbox`), clé dérivée d'une graine                                                |

Le client HTTP et le port sont injectés : les tests les remplacent par des simulations (aucun réseau, aucun WordPress).

## Adaptateur WordPress

Fine couche, sans logique métier.

| Fichier                | Rôle                                                                                                                                                                                                                                          |
| ---------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `ghmd.php`             | en-tête du plugin, charge l'adaptateur                                                                                                                                                                                                        |
| `src/wordpress.php`    | route REST `POST /wp-json/ghmd/v1/webhook` : lit le corps brut et l'en-tête de signature, appelle `traitement`, puis `publication` si la signature est valide                                                                                 |
| `src/portwp.php`       | port : création ou mise à jour de l'article (`wp_insert_post`), retrouvé par son chemin (méta `ghmd_chemin`) ; suppression = mise en corbeille ; client HTTP (`wp_remote_get`) ; création des catégories ; auteur par défaut = administrateur |
| `src/pagereglages.php` | page de réglages (administrateurs seulement, nonce) : dépôt, branche, dossier racine, token, secret ; validation par `reglages`, chiffrement avant enregistrement                                                                             |
| `src/secrets.php`      | lit `AUTH_KEY`, déchiffre token et secret pour la route                                                                                                                                                                                       |

## Flux

1. GitHub envoie un webhook après un commit.
2. L'adaptateur déchiffre le secret, vérifie la signature, sinon rejet (401).
3. Le cœur lit uniquement les fichiers du commit (ajoutés, modifiés, supprimés sous le dossier racine).
4. Le front matter décide : brouillon ou publié.
5. Le port écrit l'article dans WordPress, ou le met en corbeille s'il a été supprimé.

## Structure du dépôt d'articles

Dossier racine configurable (défaut : `articles/`), puis un dossier par langue : `articles/fr/`, `articles/en/`. Seul le dossier racine est réglable.

## Sécurité

- Signature HMAC SHA-256 vérifiée avant tout traitement ; route publique par conception.
- Token et secret chiffrés en base ; la clé est dérivée de `AUTH_KEY` (`wp-config.php`), hors de la base.
- HTML des articles échappé par défaut ; liens limités à `http://` et `https://`.

## Vérification en réel

L'adaptateur a été testé sur un WordPress réel (Docker) : route, réglages, chiffrement, création, mise à jour sans doublon, corbeille, dépôt privé avec token. Ce test a conduit à deux correctifs dans `portwp.php` (catégories hors administration, auteur). Un vrai webhook émis par GitHub reste non testé.

## Durabilité

Pour viser un autre CMS, on ne réécrit que l'adaptateur et le port : le cœur, ses règles et ses tests restent identiques.
