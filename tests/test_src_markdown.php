<?php
// Test du convertisseur Markdown.
require __DIR__ . '/../src/markdown.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

function contient(string $md, string $attendu, string $msg): void
{
    $h = markdown_vers_html($md);
    verifie(strpos($h, $attendu) !== false, "$msg (obtenu : $h)");
}

contient("# T1", '<h1>T1</h1>', 'titre 1');
contient("### T3", '<h3>T3</h3>', 'titre 3');
contient("a\n\nb", '<p>a</p>', 'paragraphe');
contient("**g** et *i*", '<strong>g</strong> et <em>i</em>', 'gras italique');
contient("- a\n- b", '<ul><li>a</li><li>b</li></ul>', 'liste');
contient("[x](https://a.fr)", '<a href="https://a.fr">x</a>', 'lien https');
contient("[x](http://a.fr)", '<a href="http://a.fr">x</a>', 'lien http');

$h = markdown_vers_html("<script>alert(1)</script>");
verifie(strpos($h, '<script>') === false, 'script echappe');
verifie(strpos($h, "\x26lt;script\x26gt;") !== false, "script visible");

$h = markdown_vers_html("[x](javascript:alert(1))");
verifie(strpos($h, '<a ') === false, 'lien javascript refuse');
echo "markdown OK\n";