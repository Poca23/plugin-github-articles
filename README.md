# Plugin GitHub → articles

Plugin WordPress qui lit des articles Markdown d'un dépôt GitHub (public ou privé) et les publie automatiquement après chaque commit.

Le cœur est écrit en PHP pur, sans dépendance, indépendant de WordPress. Une fine couche (l'adaptateur) le relie à WordPress.

## Fonctionnalités

| Fonctionnalité                                                     | Réalisation                                       |
| ------------------------------------------------------------------ | ------------------------------------------------- |
| Front matter : template, brouillon/publié, titre, date, catégories | `docs/syntaxe.md`                                 |
| Dépôts privés, token stocké de façon sécurisée                     | Token chiffré en base (`sodium_crypto_secretbox`) |
| Webhooks GitHub : un commit met à jour l'article                   | Route REST signée (HMAC SHA-256)                  |
| Traducteurs sans compte WordPress                                  | Droits gérés dans GitHub (fork, pull request)     |
| Structure de dossiers configurable                                 | Dossier racine réglable, une langue par dossier   |

## Prérequis

- PHP 8.1 ou plus, avec l'extension `sodium`
- WordPress, pour utiliser le plugin
- Composer (uniquement pour l'alias `composer test`)
- Git

## Installation

### Développement et tests

1. Cloner le dépôt : `git clone <url-du-depot>`
2. Entrer dans le dossier du projet.
3. Installer le hook de contrôle : `sh deploy/install-hook.sh`
4. Lancer les tests : `composer test`
   Attendu : `Tous les tests sont OK`.

### Dans WordPress

1. Copier le dossier du projet dans `wp-content/plugins/`.
2. Activer « GitHub vers articles » dans l'administration, menu Extensions.
3. Enregistrer les permaliens une fois (Réglages, Permaliens) pour que l'URL `/wp-json/` fonctionne.
4. Renseigner les réglages (voir ci-dessous).
5. Déclarer le webhook dans GitHub (voir ci-dessous).

## Réglages du plugin

Dans l'administration, menu Réglages, puis « GitHub vers articles ».

| Champ             | Rôle                                                       |
| ----------------- | ---------------------------------------------------------- |
| Dépôt             | `proprietaire/depot`                                       |
| Branche           | Branche lue (ex. `main`)                                   |
| Dossier racine    | Dossier des articles (défaut : `articles/`)                |
| Token GitHub      | Nécessaire pour un dépôt privé ; vide pour un dépôt public |
| Secret du webhook | Le même que celui saisi dans GitHub                        |

- Token et secret ne s'affichent jamais : un champ vide conserve la valeur actuelle.
- Page réservée aux administrateurs, protégée par un nonce.
- Pour un dépôt privé : créer un token « fine-grained » limité à ce dépôt, avec le seul droit Contents en lecture seule.

## Dépôt d'articles

- Dossier racine configurable (défaut : `articles/`), puis un dossier par langue : `articles/fr/`, `articles/en/`.
- Seuls les fichiers `.md` sous le dossier racine sont lus.
- Syntaxe d'un article : voir `docs/syntaxe.md`.
- Un article est retrouvé par son chemin : une modification met à jour l'article existant, sans doublon.
- Un fichier supprimé dans GitHub met l'article en corbeille (il n'est pas détruit).

## Webhook

Route REST : `POST /wp-json/ghmd/v1/webhook`.

Dans GitHub (Settings, Webhooks) :

- URL : celle de votre site suivie de la route ci-dessus ;
- type de contenu : `application/json` ;
- secret : le même que dans les réglages du plugin.

Réponses : `200` si la signature est valide, `401` si elle est absente ou fausse.

## Sécurité

- Token et secret sont chiffrés dans la base (`sodium_crypto_secretbox`), jamais en clair ; la clé est dérivée de `AUTH_KEY`, définie dans `wp-config.php`, donc hors de la base. Sans `AUTH_KEY`, l'enregistrement est refusé.
- Le webhook est refusé (401) si la signature HMAC SHA-256 est absente ou fausse, avant tout traitement.
- La route est publique par conception : GitHub ne peut pas s'authentifier à WordPress. La signature, calculée sur le corps brut, prouve l'origine de la requête.
- Le HTML des articles est échappé par défaut ; les liens n'acceptent que `http://` et `https://`.
- Le token n'est jamais écrit dans le code ni dans le dépôt.

## Traducteurs

Les traducteurs n'ont pas de compte WordPress. Leurs droits se gèrent dans GitHub : fork, pull request, relecture avant fusion. Le plugin ne publie que ce qui est fusionné. La langue vient du dossier (`fr/`, `en/`), l'auteur de l'historique Git.

## Qualité

- Tests en ligne de commande, sans réseau ni WordPress (`composer test`).
- Un fichier de test par fichier de code : `tests/test_<dossier>_<fichier>.php`.
- Hook `pre-push` et CI (GitHub Actions) : refus des fichiers de code de plus de 100 lignes ou sans test.
- Aucune dépendance externe.
- Workflow GitFlow : `main` ← `release/x.y.z` ← `develop` ← `feature/…` ou `fix/…`.

## Vérifié en réel

Test sur un WordPress réel (Docker : WordPress sur PHP 8.3, MySQL 8.0) :

- activation du plugin, formulaire de réglages ;
- token et secret chiffrés dans la base ;
- route : 401 sans signature ou avec une fausse, 200 avec une signature valide ;
- lecture d'un dépôt public, puis d'un dépôt privé avec token (404 sans token) ;
- création d'un article (catégorie, date, Markdown converti), mise à jour sans doublon, mise en corbeille.

Ce test a révélé deux défauts, corrigés : création de catégorie hors administration, et article sans auteur.

## Limites connues

- Un vrai webhook envoyé par GitHub n'a pas été testé : GitHub ne joint pas `localhost`. Le corps du webhook a été simulé et signé de la même façon.
- L'auteur des articles est l'utilisateur d'identifiant 1 (administrateur par défaut).
- Si `AUTH_KEY` change, le token et le secret deviennent indéchiffrables : ressaisir les deux (sinon 401).
- Une `AUTH_KEY` par défaut ou publique ne protège rien.
- Un fichier supprimé puis rajouté dans un même push n'est pas géré.
- Le formulaire de réglages n'a pas fait l'objet d'un audit d'accessibilité (labels associés, messages visibles).

## Documentation

- `docs/syntaxe.md` : format des articles
- `docs/architecture.md` : deux couches, flux, durabilité
- `docs/decisions.md` : décisions et comparaison de plugins
