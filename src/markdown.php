<?php
// Convertit un sous-ensemble de Markdown en HTML (voir docs/syntaxe.md).
function markdown_en_ligne(string $t): string
{
    $t = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $t);
    $t = preg_replace('/\*(.+?)\*/', '<em>$1</em>', $t);
    return preg_replace(
        '/\[([^\]]+)\]\((https?:\/\/[^\s)"]+)\)/',
        '<a href="$2">$1</a>',
        $t
    );
}

function markdown_vers_html(string $md): string
{
    $md = htmlspecialchars($md, ENT_QUOTES, 'UTF-8');
    $html = [];
    foreach (preg_split('/\R{2,}/', trim($md)) as $bloc) {
        $lignes = preg_split('/\R/', trim($bloc));
        if (preg_match('/^(#{1,3}) (.+)$/', $lignes[0], $m) && count($lignes) === 1) {
            $n = strlen($m[1]);
            $html[] = "<h$n>" . markdown_en_ligne($m[2]) . "</h$n>";
        } elseif (preg_match('/^- /', $lignes[0])) {
            $items = array_map(
                fn($l) => '<li>' . markdown_en_ligne(substr($l, 2)) . '</li>',
                $lignes
            );
            $html[] = '<ul>' . implode('', $items) . '</ul>';
        } elseif ($bloc !== '') {
            $html[] = '<p>' . markdown_en_ligne(implode(' ', $lignes)) . '</p>';
        }
    }
    return implode("\n", $html);
}