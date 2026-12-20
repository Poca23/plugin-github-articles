<?php
// Test du port WordPress avec de fausses fonctions WP (sans WordPress).
$GLOBALS['posts'] = [];
$GLOBALS['corbeille'] = [];
function get_posts(array $a): array
{
    foreach ($GLOBALS['posts'] as $id => $p) {
        if ($p['meta'] === $a['meta_value']) {
            return [$id];
        }
    }
    return [];
}
function wp_insert_post(array $d)
{
    $id = $d['ID'] ?: count($GLOBALS['posts']) + 1;
    $GLOBALS['posts'][$id] = ['titre' => $d['post_title'], 'statut' => $d['post_status'], 'meta' => null];
    return $id;
}
function update_post_meta(int $id, string $k, string $v): void
{
    if ($k === 'ghmd_chemin') {
        $GLOBALS['posts'][$id]['meta'] = $v;
    }
}
function wp_create_category(string $n): int
{
    return 1;
}
function wp_trash_post(int $id): void
{
    $GLOBALS['corbeille'][] = $id;
}
function is_wp_error($x): bool
{
    return false;
}
require __DIR__ . '/../src/portwp.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

$a = [
    'chemin' => 'articles/fr/a.md',
    'titre' => 'A',
    'html' => '<p>x</p>',
    'statut' => 'published',
    'date' => '2026-12-18',
    'template' => 'default',
    'categories' => ['c'],
    'langue' => 'fr'
];
ghmd_enregistrer($a);
verifie(count($GLOBALS['posts']) === 1 && $GLOBALS['posts'][1]['statut'] === 'publish', 'creation');
$a['titre'] = 'B';
ghmd_enregistrer($a);
verifie(count($GLOBALS['posts']) === 1 && $GLOBALS['posts'][1]['titre'] === 'B', 'mise a jour sans doublon');
ghmd_supprimer('articles/fr/a.md');
verifie($GLOBALS['corbeille'] === [1], 'corbeille');
verifie(isset(ghmd_port()['enregistrer']), 'port');
echo "portwp OK\n";