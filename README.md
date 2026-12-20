# Plugin GitHub → articles

Lit des articles Markdown d'un dépôt GitHub (public ou privé) et prépare leur publication. Cœur en PHP pur, indépendant de WordPress.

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

## Webhook

Route REST : `POST /wp-json/ghmd/v1/webhook`. Dans GitHub (Settings, Webhooks), choisir le type `application/json` et saisir le même secret que dans les réglages du plugin.
Réponses : `200` si la signature est valide, `401` si elle est absente ou fausse.

## Dépôt privé et sécurité

- Le token GitHub n'est jamais écrit dans le code ni dans le dépôt.
- Le webhook est refusé (401) si la signature HMAC SHA-256 est absente ou fausse, avant tout traitement.
- La route est publique par conception : GitHub ne peut pas s'authentifier à WordPress. La signature prouve l'origine de la requête.
- Le HTML des articles est échappé par défaut.

## Traducteurs

Les traducteurs n'ont pas de compte WordPress. Leurs droits se gèrent dans GitHub : fork, pull request, relecture avant fusion.

## Limites connues

- Le webhook est reçu et vérifié, mais la création ou la mise à jour de l'article dans WordPress n'est pas encore réalisée.
- Le formulaire de réglages WordPress et le chiffrement du token et du secret ne sont pas réalisés.
- La route REST est testée avec de faux objets WordPress, pas encore sur un WordPress réel.
- Un fichier supprimé puis rajouté dans un même push n'est pas géré.

## Documentation

- `docs/architecture.md` : deux couches, flux, durabilité
- `docs/decisions.md` : décisions et comparaison de plugins
- `docs/syntaxe.md` : format des articles
