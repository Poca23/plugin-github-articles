<?php
// Valide les reglages du plugin (depot, branche, racine, token, secret).
function reglages_valider(array $e): array
{
    $v = [
        'depot' => trim($e['depot'] ?? ''),
        'branche' => trim($e['branche'] ?? '') ?: 'main',
        'racine' => rtrim(trim($e['racine'] ?? '') ?: 'articles', '/') . '/',
        'token' => trim($e['token'] ?? ''),
        'secret' => trim($e['secret'] ?? ''),
    ];
    $err = [];
    if (!preg_match('#^[\w.-]+/[\w.-]+$#', $v['depot'])) {
        $err['depot'] = 'Depot attendu au format proprietaire/depot.';
    }
    if ($v['secret'] === '') {
        $err['secret'] = 'Le secret du webhook est obligatoire.';
    }
    return ['valeurs' => $v, 'erreurs' => $err];
}