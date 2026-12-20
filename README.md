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

## Réglages du plugin

Dans l'administration WordPress, menu Réglages, puis « GitHub vers articles »
Saisir dépôt, branche, dossier racine, token et secret. Token et secret restent vides à l'affichage : un champ vide conserve la valeur actuelle.
Token et secret sont chiffrés (sodium_crypto_secretbox) avec une clé dérivée de AUTH_KEY, définie dans wp-config.php ; sans AUTH_KEY, l'enregistrement est refusé.

## Dépôt privé et sécurité

- Le token et le secret sont chiffrés dans la base, jamais en clair ; la clé vient de wp-config.php, pas de la base.
- Le webhook est refusé (401) si la signature HMAC SHA-256 est absente ou fausse, avant tout traitement.
- La route est publique par conception : GitHub ne peut pas s'authentifier à WordPress. La signature prouve l'origine de la requête.
- Le HTML des articles est échappé par défaut.

## Traducteurs

Les traducteurs n'ont pas de compte WordPress. Leurs droits se gèrent dans GitHub : fork, pull request, relecture avant fusion.

## Limites connues

- La publication est testée avec de fausses fonctions WordPress, pas encore sur un WordPress réel.
- Un fichier supprimé puis rajouté dans un même push n'est pas géré.
- Un fichier supprimé dans GitHub est mis en corbeille, pas détruit.
- Si AUTH_KEY change, ressaisir le token et le secret (sinon 401). » Ajouter : « Une AUTH_KEY par défaut ou publique ne protège rien.

## Documentation

- `docs/architecture.md` : deux couches, flux, durabilité
- `docs/decisions.md` : décisions et comparaison de plugins
- `docs/syntaxe.md` : format des articles
