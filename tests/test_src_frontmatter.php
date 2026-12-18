<?php
// Test du front matter (aucun reseau).
require __DIR__ . '/../src/frontmatter.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

function refuse(string $texte, string $msg): void
{
    try {
        frontmatter_lire($texte);
    } catch (InvalidArgumentException $e) {
        return;
    }
    verifie(false, $msg);
}

$ok = "---\ntitle: Mon titre\ndate: 2026-12-18\nstatus: published\n"
    . "template: large\ncategories: a, b ,c\ninconnu: x\n---\nCorps\n";
$r = frontmatter_lire($ok);
verifie($r['meta']['title'] === 'Mon titre', 'titre');
verifie($r['meta']['date'] === '2026-12-18', 'date');
verifie($r['meta']['status'] === 'published', 'statut');
verifie($r['meta']['template'] === 'large', 'template');
verifie($r['meta']['categories'] === ['a', 'b', 'c'], 'categories sans espaces');
verifie(!isset($r['meta']['inconnu']), 'champ inconnu ignore');
verifie(trim($r['corps']) === 'Corps', 'corps');

$d = frontmatter_lire("---\ntitle: T\n---\nx")['meta'];
verifie($d['status'] === 'draft', 'defaut draft');
verifie($d['template'] === 'default', 'defaut template');
verifie($d['categories'] === [], 'defaut categories');
verifie($d['date'] === date('Y-m-d'), 'defaut date');

refuse("pas de bloc", 'bloc absent');
refuse("---\nstatus: draft\n---\nx", 'titre absent');
refuse("---\ntitle: T\nstatus: autre\n---\nx", 'statut invalide');
refuse("---\ntitle: T\ndate: 18/12/2026\n---\nx", 'date invalide');
echo "frontmatter OK\n";