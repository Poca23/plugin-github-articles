<?php
// Test du client GitHub avec un client HTTP simule (aucun reseau).
require __DIR__ . '/../src/github.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

$vu = [];
$liste = json_encode([
    ['type' => 'file', 'name' => 'a.md', 'path' => 'articles/fr/a.md'],
    ['type' => 'file', 'name' => 'b.txt', 'path' => 'articles/fr/b.txt'],
    ['type' => 'dir', 'name' => 'x.md', 'path' => 'articles/fr/x.md'],
]);
$http = function (string $url, array $h) use (&$vu, $liste) {
    $vu = ['url' => $url, 'h' => $h];
    return ['status' => 200, 'body' => $liste];
};

$r = github_lister($http, 'o/d', 'articles/fr', 'main', 'sec');
verifie($r === ['articles/fr/a.md'], 'seuls les fichiers .md sont listes');
verifie(in_array('Authorization: Bearer sec', $vu['h'], true), 'token en en-tete');
verifie(strpos($vu['url'], 'sec') === false, 'token absent de l url');

github_lister($http, 'o/d', 'articles/fr');
verifie(count(array_filter($vu['h'], fn($x) => strpos($x, 'Authorization') === 0)) === 0, 'depot public sans token');

$fic = fn() => ['status' => 200, 'body' => json_encode(['encoding' => 'base64', 'content' => base64_encode("# Salut\n")])];
verifie(github_lire($fic, 'o/d', 'a.md') === "# Salut\n", 'lecture base64');

$non = fn() => ['status' => 404, 'body' => '{}'];
try {
    github_lire($non, 'o/d', 'a.md');
    verifie(false, '404 doit lever une exception');
} catch (RuntimeException $e) {
    echo "erreur 404 OK\n";
}
echo "github OK\n";