# Cycle SDLC : webhook GitHub

## 1. Spécification

Vérifier la signature HMAC d'un webhook GitHub, puis lister les fichiers
à publier ou à supprimer. Cœur PHP pur, testé en ligne de commande.

## 2. Revue critique de la spécification

- Une signature absente ou fausse doit être refusée.
- Comparaison en temps constant, pour éviter les attaques par mesure du temps.
- Limite connue : un fichier supprimé puis rajouté dans un même push
  n'est pas géré.

## 3. Test d'abord

`tests/test_src_webhook.php` écrit avant le code. Il échoue au départ
car `src/webhook.php` n'existe pas.

## 4. Implémentation

`src/webhook.php`, moins de 100 lignes.

## 5. Vérification

`composer test` : tous les tests OK. CI verte.

## 6. Regard critique

- Fait : le cœur est testé sans WordPress.
- Non fait : la route REST WordPress qui appellerait ce cœur.
- Amélioration possible : traiter l'ordre des commits d'un même push.
