<?php
// Chiffrement symetrique (sodium_crypto_secretbox), sans WordPress.

function chiffrement_cle(string $graine): string
{
    return hash('sha256', $graine, true);
}

function chiffrement_chiffrer(string $clair, string $graine): string
{
    $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
    $code = sodium_crypto_secretbox($clair, $nonce, chiffrement_cle($graine));
    return base64_encode($nonce . $code);
}

// Renvoie null si le code est invalide ou si la cle est fausse.
function chiffrement_dechiffrer(string $code, string $graine): ?string
{
    $brut = base64_decode($code, true);
    if ($brut === false || strlen($brut) <= SODIUM_CRYPTO_SECRETBOX_NONCEBYTES) {
        return null;
    }
    $nonce = substr($brut, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
    $clair = sodium_crypto_secretbox_open(
        substr($brut, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),
        $nonce,
        chiffrement_cle($graine)
    );
    return $clair === false ? null : $clair;
}