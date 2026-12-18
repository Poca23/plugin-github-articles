<?php
// Test du webhook (signature HMAC + fichiers modifies).
require __DIR__ . '/../src/webhook.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

$corps = '{"a":1}';
$bon = 'sha256=' . hash_hmac('sha256', $corps, 'secret');

verifie(webhook_signature_valide($corps, $bon, 'secret'), 'signature valide');
verifie(!webhook_signature_valide($corps, 'sha256=faux', 'secret'), 'signature fausse');
verifie(!webhook_signature_valide($corps, null, 'secret'), 'signature absente');
verifie(!webhook_signature_valide($corps, $bon, ''), 'secret vide');
verifie(!webhook_signature_valide($corps . 'x', $bon, 'secret'), 'corps modifie');

$push = json_encode([
    'commits' => [
        ['added' => ['articles/fr/a.md'], 'modified' => ['articles/en/b.md', 'README.txt'], 'removed' => []],
        ['added' => [], 'modified' => ['articles/fr/a.md'], 'removed' => ['articles/fr/c.md']],
    ]
]);
$f = webhook_fichiers($push, 'articles/');
sort($f['a_publier']);
verifie($f['a_publier'] === ['articles/en/b.md', 'articles/fr/a.md'], 'fichiers a publier');
verifie($f['supprimes'] === ['articles/fr/c.md'], 'fichiers supprimes');

$vide = webhook_fichiers('pas du json', 'articles/');
verifie($vide['a_publier'] === [] && $vide['supprimes'] === [], 'json invalide');
echo "webhook OK\n";