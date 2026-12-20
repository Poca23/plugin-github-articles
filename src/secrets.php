<?php
// Adaptateur WordPress : lecture et ecriture chiffrees des reglages.
require_once __DIR__ . '/chiffrement.php';

function ghmd_graine(): string
{
    return defined('AUTH_KEY') ? (string) AUTH_KEY : '';
}

// Reglages avec token et secret dechiffres ; '' si indechiffrable.
function ghmd_reglages_clairs(): array
{
    $r = get_option('ghmd_reglages', []);
    $r = is_array($r) ? $r : [];
    foreach (['token', 'secret'] as $k) {
        $r[$k] = ($r[$k] ?? '') === '' || ghmd_graine() === ''
            ? '' : (chiffrement_dechiffrer($r[$k], ghmd_graine()) ?? '');
    }
    return $r;
}