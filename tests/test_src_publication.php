<?php
// Test de la publication avec un client HTTP et un port simules.
require __DIR__ . '/../src/publication.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

$md = fn(string $t) => [
    'status' => 200,
    'body' => json_encode(
        ['encoding' => 'base64', 'content' => base64_encode($t)]
    )
];
$http = fn(string $url) => strpos($url, 'mauvais') !== false
    ? $md("pas de front matter")
    : $md("---\ntitle: Ok\n---\nTexte");
$vu = ['e' => [], 's' => []];
$port = [
    'enregistrer' => function (array $a) use (&$vu) {
        $vu['e'][] = $a['chemin']; },
    'supprimer' => function (string $c) use (&$vu) {
        $vu['s'][] = $c; },
];
$reg = ['depot' => 'o/d', 'racine' => 'articles/'];
$f = ['a_publier' => ['articles/fr/mauvais.md', 'articles/fr/bon.md'], 'supprimes' => ['articles/fr/vieux.md']];

$b = publication_executer($http, $reg, $f, $port);
verifie($vu['e'] === ['articles/fr/bon.md'], 'le bon article est publie');
verifie(isset($b['erreurs']['articles/fr/mauvais.md']), 'erreur isolee');
verifie($vu['s'] === ['articles/fr/vieux.md'], 'suppression');
echo "publication OK\n";