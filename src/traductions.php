<?php
// Langue d'un article d'apres son dossier (voir docs/decisions.md).
function traduction_langue(string $chemin, string $racine, array $langues = ['fr', 'en']): ?string
{
    if (strpos($chemin, $racine) !== 0) {
        return null;
    }
    $parts = explode('/', substr($chemin, strlen($racine)));
    return count($parts) > 1 && in_array($parts[0], $langues, true) ? $parts[0] : null;
}