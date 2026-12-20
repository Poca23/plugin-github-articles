<?php
// Test du traitement du webhook (signature puis fichiers).
require __DIR__ . '/../src/traitement.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

$reg = ['secret' => 'secret', 'racine' => 'articles/'];
$corps = json_encode(['commits' => [['added' => ['articles/fr/a.md']]]]);
$bon = 'sha256=' . hash_hmac('sha256', $corps, 'secret');

$ok = traitement_webhook($corps, $bon, $reg);
verifie($ok['code'] === 200 && $ok['a_publier'] === ['articles/fr/a.md'], 'signature valide');
$faux = traitement_webhook($corps, 'sha256=faux', $reg);
verifie($faux['code'] === 401 && $faux['a_publier'] === [], 'signature fausse');
verifie(traitement_webhook($corps, null, $reg)['code'] === 401, 'signature absente');
verifie(traitement_webhook($corps, $bon, [])['code'] === 401, 'secret non regle');
echo "traitement OK\n";