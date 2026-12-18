<?php
// Client GitHub : API contents. Le client HTTP est injecte (testable sans reseau).
// Doc : https://docs.github.com/en/rest/repos/contents

function github_entetes(?string $token): array
{
    $h = ['User-Agent: plugin-github-articles', 'Accept: application/vnd.github+json'];
    if ($token) {
        $h[] = 'Authorization: Bearer ' . $token;
    }
    return $h;
}

function github_appel(callable $http, string $depot, string $chemin, string $branche, ?string $token): array
{
    $url = 'https://api.github.com/repos/' . $depot . '/contents/' . $chemin
        . '?ref=' . rawurlencode($branche);
    $rep = $http($url, github_entetes($token));
    if (($rep['status'] ?? 0) !== 200) {
        throw new RuntimeException('GitHub : statut ' . ($rep['status'] ?? 0));
    }
    $data = json_decode($rep['body'] ?? '', true);
    if (!is_array($data)) {
        throw new RuntimeException('GitHub : reponse invalide');
    }
    return $data;
}

function github_lister(callable $http, string $depot, string $dossier, string $branche = 'main', ?string $token = null): array
{
    $noms = [];
    foreach (github_appel($http, $depot, $dossier, $branche, $token) as $f) {
        if (($f['type'] ?? '') === 'file' && substr($f['name'], -3) === '.md') {
            $noms[] = $f['path'];
        }
    }
    return $noms;
}

function github_lire(callable $http, string $depot, string $fichier, string $branche = 'main', ?string $token = null): string
{
    $f = github_appel($http, $depot, $fichier, $branche, $token);
    if (($f['encoding'] ?? '') !== 'base64') {
        throw new RuntimeException('GitHub : encodage inattendu');
    }
    return base64_decode($f['content'], true) ?: '';
}