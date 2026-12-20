<?php
// Test de la lecture dechiffree des reglages (fausses fonctions WP).
$GLOBALS['opt'] = [];
function get_option(string $n, $d = [])
{
    return $GLOBALS['opt'];
}
require __DIR__ . '/../src/secrets.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

verifie(ghmd_graine() === '', 'sans AUTH_KEY');
define('AUTH_KEY', 'graine');
verifie(ghmd_graine() === 'graine', 'avec AUTH_KEY');
$GLOBALS['opt'] = ['depot' => 'a/b', 'secret' => chiffrement_chiffrer('s', 'graine')];
$r = ghmd_reglages_clairs();
verifie($r['secret'] === 's' && $r['token'] === '' && $r['depot'] === 'a/b', 'dechiffre');
$GLOBALS['opt'] = ['secret' => 'pas-chiffre'];
verifie(ghmd_reglages_clairs()['secret'] === '', 'indechiffrable = vide');
echo "secrets OK\n";