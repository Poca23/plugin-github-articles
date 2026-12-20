<?php
// Traite un webhook : signature d'abord, fichiers ensuite.
require_once __DIR__ . '/webhook.php';

function traitement_webhook(string $corps, ?string $entete, array $reglages): array
{
    if (!webhook_signature_valide($corps, $entete, $reglages['secret'] ?? '')) {
        return ['code' => 401, 'a_publier' => [], 'supprimes' => []];
    }
    $f = webhook_fichiers($corps, $reglages['racine'] ?? 'articles/');
    return ['code' => 200] + $f;
}