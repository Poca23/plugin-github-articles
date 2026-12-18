<?php
// Test de la detection de langue par dossier.
require __DIR__ . '/../src/traductions.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

verifie(traduction_langue('articles/fr/a.md', 'articles/') === 'fr', 'langue fr');
verifie(traduction_langue('articles/en/sous/b.md', 'articles/') === 'en', 'langue en');
verifie(traduction_langue('articles/de/a.md', 'articles/') === null, 'langue inconnue');
verifie(traduction_langue('articles/a.md', 'articles/') === null, 'sans dossier');
verifie(traduction_langue('autre/fr/a.md', 'articles/') === null, 'hors racine');
echo "traductions OK\n";