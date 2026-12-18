# Syntaxe d'un article

Un article est un fichier `.md` d'un dépôt GitHub.
Il commence par un front matter, puis le texte en Markdown.

## Front matter

Bloc placé en tête de fichier, entre deux lignes `---`.
Une ligne = un champ, au format `clé: valeur`.

```
---
title: My first article
date: 2026-12-18
status: published
template: default
categories: travel, tips
---
```

| Champ        | Obligatoire | Valeurs                                   |
| ------------ | ----------- | ----------------------------------------- |
| `title`      | oui         | texte libre                               |
| `date`       | non         | `AAAA-MM-JJ` (défaut : aujourd'hui)       |
| `status`     | non         | `draft` ou `published` (défaut : `draft`) |
| `template`   | non         | nom du gabarit (défaut : `default`)       |
| `categories` | non         | liste séparée par des virgules            |

Un champ inconnu est ignoré. Un titre absent rend l'article invalide :
il n'est pas publié et l'erreur est journalisée.

## Traducteurs

Aucun champ dédié. La langue est donnée par le dossier
(`fr/`, `en/`), l'auteur par l'historique Git. Un traducteur
n'a pas besoin de compte WordPress : il propose son texte par
fork et pull request, relu dans GitHub. Le plugin ne publie
que ce qui est fusionné.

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
