# Plugin GitHub → articles

Lit des articles Markdown d'un dépôt GitHub (public ou privé) et prépare
leur publication. Cœur en PHP pur, indépendant de WordPress.

## Prérequis

- PHP 8.1 ou plus
- Composer (uniquement pour l'alias `composer test`)
- Git

## Installation

1. Cloner le dépôt : `git clone <url-du-depot>`
2. Entrer dans le dossier du projet.
3. Installer le hook de contrôle : `sh deploy/install-hook.sh`
4. Lancer les tests : `composer test`
   Attendu : `Tous les tests sont OK`.

## Dépôt d'articles

- Dossier racine configurable (défaut : `articles/`).
- Une langue par dossier : `articles/fr/`, `articles/en/`.
- Syntaxe d'un article : voir `docs/syntaxe.md`.

## Dépôt privé et sécurité

- Le token GitHub n'est jamais écrit dans le code ni dans le dépôt.
- Le webhook est refusé si la signature HMAC SHA-256 est absente ou fausse.
- Le HTML des articles est échappé par défaut.

## Traducteurs

Les traducteurs n'ont pas de compte WordPress. Leurs droits se gèrent
dans GitHub : fork, pull request, relecture avant fusion.

## Limites connues

- La route REST WordPress et le formulaire de réglages ne sont pas
  réalisés ; seul le cœur est livré et testé.
- Un fichier supprimé puis rajouté dans un même push n'est pas géré.

## Documentation

- `docs/architecture.md` : deux couches, flux, durabilité
- `docs/decisions.md` : décisions et comparaison de plugins
- `docs/syntaxe.md` : format des articles
