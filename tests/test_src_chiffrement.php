<?php
// Test du chiffrement (aller-retour, mauvaise cle, texte altere, nonce).
require __DIR__ . '/../src/chiffrement.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

$c = chiffrement_chiffrer('secret', 'graine');
verifie(chiffrement_dechiffrer($c, 'graine') === 'secret', 'aller-retour');
verifie(chiffrement_dechiffrer($c, 'autre') === null, 'mauvaise cle');
verifie(chiffrement_dechiffrer('pas-du-base64!', 'graine') === null, 'invalide');
verifie(chiffrement_dechiffrer(substr($c, 0, -4) . 'AAAA', 'graine') === null, 'altere');
verifie($c !== chiffrement_chiffrer('secret', 'graine'), 'nonce different');
echo "chiffrement OK\n";