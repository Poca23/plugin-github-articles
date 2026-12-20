<?php
// Test de l'enregistrement des reglages avec de fausses fonctions WP.
$GLOBALS['opt'] = ['secret' => 'ancien', 'token' => 'tk'];
$GLOBALS['maj'] = 0;
function get_option(string $n, $d = [])
{
    return $GLOBALS['opt'];
}
function update_option(string $n, $v): void
{
    $GLOBALS['opt'] = $v;
    $GLOBALS['maj']++;
}
require __DIR__ . '/../src/pagereglages.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

$r = ghmd_enregistrer(['depot' => 'invalide']);
verifie(isset($r['erreurs']['depot']) && $GLOBALS['maj'] === 0, 'depot invalide refuse');
$r = ghmd_enregistrer(['depot' => 'a/b', 'secret' => '']);
verifie(!$r['erreurs'] && $GLOBALS['maj'] === 1, 'enregistre');
verifie($GLOBALS['opt']['secret'] === 'ancien', 'secret conserve');
verifie($GLOBALS['opt']['token'] === 'tk', 'token conserve');
$r = ghmd_enregistrer(['depot' => 'a/b', 'secret' => 'neuf']);
verifie($GLOBALS['opt']['secret'] === 'neuf', 'secret remplace');
echo "pagereglages OK\n";