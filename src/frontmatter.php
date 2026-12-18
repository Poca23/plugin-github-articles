<?php
// Lit le front matter d'un article (voir docs/syntaxe.md).
function frontmatter_lire(string $texte): array
{
    if (!preg_match('/\A---\R(.*?)\R---\R?(.*)\z/s', $texte, $m)) {
        throw new InvalidArgumentException('front matter absent');
    }
    $brut = [];
    foreach (preg_split('/\R/', $m[1]) as $ligne) {
        $p = explode(':', $ligne, 2);
        if (count($p) === 2) {
            $brut[trim($p[0])] = trim($p[1]);
        }
    }
    if (($brut['title'] ?? '') === '') {
        throw new InvalidArgumentException('title manquant');
    }
    $meta = [
        'title' => $brut['title'],
        'date' => $brut['date'] ?? date('Y-m-d'),
        'status' => $brut['status'] ?? 'draft',
        'template' => $brut['template'] ?? 'default',
        'categories' => array_values(array_filter(
            array_map('trim', explode(',', $brut['categories'] ?? ''))
        )),
    ];
    if (!in_array($meta['status'], ['draft', 'published'], true)) {
        throw new InvalidArgumentException('status invalide');
    }
    $d = DateTime::createFromFormat('Y-m-d', $meta['date']);
    if (!$d || $d->format('Y-m-d') !== $meta['date']) {
        throw new InvalidArgumentException('date invalide');
    }
    return ['meta' => $meta, 'corps' => $m[2]];
}