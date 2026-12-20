<?php
// Construit un article publiable a partir d'un fichier markdown.
require_once __DIR__ . '/frontmatter.php';
require_once __DIR__ . '/markdown.php';
require_once __DIR__ . '/traductions.php';

function article_construire(string $texte, string $chemin, string $racine): array
{
    $f = frontmatter_lire($texte);
    return [
        'chemin' => $chemin,
        'langue' => traduction_langue($chemin, $racine),
        'titre' => $f['meta']['title'],
        'date' => $f['meta']['date'],
        'statut' => $f['meta']['status'],
        'template' => $f['meta']['template'],
        'categories' => $f['meta']['categories'],
        'html' => markdown_vers_html($f['corps']),
    ];
}