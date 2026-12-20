<?php
// Test de la construction d'un article.
require __DIR__ . '/../src/article.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

$md = "---\ntitle: Salut\nstatus: published\ncategories: a, b\n---\nBonjour <b>toi</b>\n";
$a = article_construire($md, 'articles/fr/salut.md', 'articles/');
verifie($a['titre'] === 'Salut' && $a['statut'] === 'published', 'meta');
verifie($a['langue'] === 'fr' && $a['categories'] === ['a', 'b'], 'langue et categories');
verifie(strpos($a['html'], '<b>') === false, 'html echappe');
try {
    article_construire("sans front matter", 'articles/fr/x.md', 'articles/');
    verifie(false, 'front matter absent doit lever une exception');
} catch (InvalidArgumentException $e) {
    echo "article OK\n";
}