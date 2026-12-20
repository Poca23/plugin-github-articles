# Architecture

Deux couches. Le cœur ne connaît pas WordPress.

## Cœur (`src/`, PHP pur)

Testé en ligne de commande, sans dépendance externe.

| Module      | Rôle                                                                  |
| ----------- | --------------------------------------------------------------------- |
| frontmatter | lit le bloc `---` et valide les champs                                |
| markdown    | convertit le sous-ensemble en HTML échappé                            |
| github      | liste et lit des fichiers via l'API HTTP native                       |
| webhook     | vérifie la signature HMAC SHA-256, extrait les fichiers               |
| traitement  | signature d'abord (sinon 401), puis fichiers à publier ou supprimer   |
| traductions | déduit la langue (fr, en) depuis le dossier                           |
| reglages    | valide dépôt, branche, dossier racine, token, secret                  |
| article     | transforme un fichier Markdown en article prêt à publier              |
| publication | lit les fichiers sur GitHub, appelle le port (enregistrer, supprimer) |

Le client HTTP et le port sont injectés : les tests les remplacent par des simulations (aucun réseau, aucun WordPress).

## Adaptateur WordPress (`src/wordpress.php`, `src/portwp.php`)

Fine couche, sans logique métier.

Réalisé :

- route REST `POST /wp-json/ghmd/v1/webhook` : lit le corps brut et l'en-tête de signature, appelle `traitement`, puis `publication` si la signature est valide.
- port : création ou mise à jour de l'article (`wp_insert_post`), retrouvé par son chemin (méta `ghmd_chemin`) ; suppression = mise en corbeille.
- client HTTP (`wp_remote_get`) pour lire GitHub.
- `src/wordpress.php`, `src/portwp.php`, `src/pagereglages.php` : page de réglages (administrateurs seulement, nonce) : dépôt, branche, dossier racine, token, secret ; validation par reglages.

Prévu, non réalisé :

- page de réglages : dépôt, dossier racine, token, secret
- token et secret stockés chiffrés, jamais en clair

## Flux

1. GitHub envoie un webhook après un commit.
2. L'adaptateur vérifie la signature, sinon rejet (401).
3. Le cœur lit uniquement les fichiers du commit.
4. Le front matter décide : brouillon ou publié.
5. Le port écrit l'article dans WordPress.

## Structure du dépôt d'articles

Dossier racine configurable (défaut : `articles/`), puis un dossier par langue : `articles/fr/`, `articles/en/`. Seul le dossier racine est réglable.

## Durabilité

Pour viser un autre CMS, on ne réécrit que l'adaptateur et le port.
