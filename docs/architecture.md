# Architecture

Deux couches. Le cœur ne connaît pas WordPress.

## Cœur (`src/`, PHP pur)

Testé en ligne de commande, sans dépendance externe.

| Module      | Rôle                                                                |
| ----------- | ------------------------------------------------------------------- |
| frontmatter | lit le bloc `---` et valide les champs                              |
| markdown    | convertit le sous-ensemble en HTML échappé                          |
| github      | liste et lit des fichiers via l'API HTTP native                     |
| webhook     | vérifie la signature HMAC SHA-256, extrait les fichiers             |
| traitement  | signature d'abord (sinon 401), puis fichiers à publier ou supprimer |
| traductions | déduit la langue (fr, en) depuis le dossier                         |
| reglages    | valide dépôt, branche, dossier racine, token, secret                |

Le client HTTP est injecté : les tests le remplacent par des réponses simulées (aucun réseau dans les tests).

## Adaptateur WordPress (`src/wordpress.php`)

Fine couche, sans logique métier.

Réalisé :

- route REST `POST /wp-json/ghmd/v1/webhook` : lit le corps brut et l'en-tête de signature, appelle `traitement`.

Prévu, non réalisé :

- création ou mise à jour de l'article
- page de réglages : dépôt, dossier racine, token, secret
- token et secret stockés chiffrés, jamais en clair

## Flux

1. GitHub envoie un webhook après un commit.
2. L'adaptateur vérifie la signature, sinon rejet (401).
3. Le cœur lit uniquement les fichiers du commit.
4. Le front matter décide : brouillon ou publié.
5. L'adaptateur écrit l'article dans WordPress.

## Structure du dépôt d'articles

Dossier racine configurable (défaut : `articles/`), puis un dossier par langue : `articles/fr/`, `articles/en/`. Seul le dossier racine est réglable.

## Durabilité

Pour viser un autre CMS, on ne réécrit que l'adaptateur.
