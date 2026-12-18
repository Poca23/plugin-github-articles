# AGENTS.md : règles pour l'agent

## Projet

Plugin WordPress qui lit des articles Markdown d'un dépôt GitHub
(public ou privé) et les publie. Architecture : cœur PHP pur,
indépendant de WordPress, plus un adaptateur WordPress.
Détails : README.md, docs/architecture.md, docs/decisions.md,
docs/syntaxe.md.

## Technique

- PHP 8.3 natif, aucune dépendance. composer.json : alias `test` seul.
- Markdown : sous-ensemble écrit à la main, HTML échappé par défaut.
- Sécurité : signature HMAC du webhook, token jamais en clair.

## Dossiers

- src/<module>/<fichier>.php : code (le cœur ne appelle jamais WordPress).
- tests/ : un fichier `test_<module>_<fichier>.php` par fichier de src/.
- scripts/ : tests.php (lance tous les tests).
- deploy/ : check.py, config.json, hook pre-push.
- docs/ : syntaxe, architecture, decisions.
- perso/ : notes personnelles, ignoré par Git, à ne pas lire.

## Commandes

- Tous les tests : `php scripts/tests.php` ou `composer test`.
- Contrôle complet : `python3 deploy/check.py`.
- Hook : `sh deploy/install-hook.sh` (une fois par clone).

## Méthode pour toute fonctionnalité

1. Décrire d'abord, faire valider.
2. Test d'abord, qui échoue, puis le code le plus court possible.
3. Noms de fichiers en minuscules ; 100 lignes maximum par fichier.
4. Source citée pour tout code copié.
5. Documenter la décision dans docs/decisions.md.

## Règles impératives

- Être précis sur le où, le comment, le pourquoi.
- Attendre la validation avant l'étape suivante.
- Ne pas supposer un fichier non vu : le demander.
- Fichier modifié : le renvoyer complet.

## Git

GitFlow : branche feature/ ou fix/ par étape depuis develop,
commits courts en anglais, fusion avec --no-ff.
