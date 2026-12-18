<?php
// Webhook GitHub : signature HMAC et fichiers modifies.
// Doc : https://docs.github.com/en/webhooks/using-webhooks/validating-webhook-deliveries

function webhook_signature_valide(string $corps, ?string $entete, string $secret): bool
{
    if ($entete === null || $entete === '' || $secret === '') {
        return false;
    }
    $attendu = 'sha256=' . hash_hmac('sha256', $corps, $secret);
    return hash_equals($attendu, $entete);
}

function webhook_fichiers(string $json, string $racine): array
{
    $res = ['a_publier' => [], 'supprimes' => []];
    $data = json_decode($json, true);
    foreach (($data['commits'] ?? []) as $c) {
        foreach (array_merge($c['added'] ?? [], $c['modified'] ?? []) as $f) {
            if (webhook_est_article($f, $racine)) {
                $res['a_publier'][$f] = $f;
            }
        }
        foreach ($c['removed'] ?? [] as $f) {
            if (webhook_est_article($f, $racine)) {
                $res['supprimes'][$f] = $f;
            }
        }
    }
    return ['a_publier' => array_values($res['a_publier']), 'supprimes' => array_values($res['supprimes'])];
}

function webhook_est_article(string $f, string $racine): bool
{
    return strpos($f, $racine) === 0 && substr($f, -3) === '.md';
}