<?php
// Test de la validation des reglages.
require __DIR__ . '/../src/reglages.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

$bon = ['depot' => 'a/b', 'secret' => 's'];
$r = reglages_valider($bon);
verifie($r['erreurs'] === [], 'entree valide');
verifie($r['valeurs']['branche'] === 'main', 'branche par defaut');
verifie($r['valeurs']['racine'] === 'articles/', 'racine par defaut');
verifie(reglages_valider(['depot' => 'abc', 'secret' => 's'])['erreurs'] !== [], 'depot invalide');
verifie(reglages_valider(['depot' => 'a/b'])['erreurs'] !== [], 'secret manquant');
verifie(reglages_valider([])['erreurs'] !== [], 'entree vide');
$r = reglages_valider($bon + ['racine' => 'docs']);
verifie($r['valeurs']['racine'] === 'docs/', 'slash final ajoute');
echo "reglages OK\n";