# Syntaxe d'un article

Un article est un fichier `.md` d'un dépôt GitHub.
Il commence par un front matter, puis le texte en Markdown.

## Front matter

Bloc placé en tête de fichier, entre deux lignes `---`.
Une ligne = un champ, au format `clé: valeur`.

```
---
titre: Mon premier article
date: 2026-12-18
statut: publie
template: defaut
categories: voyage, conseils
---
```

| Champ        | Obligatoire | Valeurs                                        |
| ------------ | ----------- | ---------------------------------------------- |
| `titre`      | oui         | texte libre                                    |
| `date`       | non         | `AAAA-MM-JJ` (défaut : aujourd'hui)            |
| `statut`     | non         | `brouillon` ou `publie` (défaut : `brouillon`) |
| `template`   | non         | nom du gabarit (défaut : `defaut`)             |
| `categories` | non         | liste séparée par des virgules                 |

Un champ inconnu est ignoré. Un titre absent rend l'article invalide :
il n'est pas publié et l'erreur est journalisée.

## Markdown accepté

Sous-ensemble volontairement réduit, écrit à la main :

- titres `#` à `###`
- paragraphes (séparés par une ligne vide)
- gras `**texte**` et italique `*texte*`
- listes à puces `- élément`
- liens `[texte](https://adresse)`

Tout le reste est affiché comme du texte.

## Sécurité

Tout HTML écrit dans l'article est échappé : il s'affiche
comme du texte et n'est jamais exécuté. Les liens
n'acceptent que les adresses `http://` et `https://`.
