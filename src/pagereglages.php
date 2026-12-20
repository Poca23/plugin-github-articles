<?php
// Adaptateur WordPress : page de reglages (la validation est dans reglages.php).
require_once __DIR__ . '/reglages.php';
require_once __DIR__ . '/secrets.php';

function ghmd_champ(string $nom, string $libelle, string $val, string $type = 'text'): string
{
    $id = 'ghmd_' . $nom;
    return '<p><label for="' . $id . '">' . esc_html($libelle) . '</label><br>'
        . '<input id="' . $id . '" name="' . $nom . '" type="' . $type
        . '" value="' . esc_attr($val) . '" class="regular-text"></p>';
}

function ghmd_sauver_reglages(array $post): array
{
    $anciens = get_option('ghmd_reglages', []);
    $anciens = is_array($anciens) ? $anciens : [];
    $res = reglages_valider($post);
    foreach (['token', 'secret'] as $k) {
        if ($res['valeurs'][$k] === '' && !empty($anciens[$k])) {
            $res['valeurs'][$k] = $anciens[$k];
            unset($res['erreurs'][$k]);
        } elseif ($res['valeurs'][$k] !== '' && ghmd_graine() !== '') {
            $res['valeurs'][$k] = chiffrement_chiffrer($res['valeurs'][$k], ghmd_graine());
        }
    }
    if (ghmd_graine() === '') {
        $res['erreurs']['cle'] = 'AUTH_KEY absente de wp-config.php : enregistrement refuse.';
    }
    if (!$res['erreurs']) {
        update_option('ghmd_reglages', $res['valeurs']);
    }
    return $res;
}

function ghmd_page(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $erreurs = [];
    $v = get_option('ghmd_reglages', []);
    if (!empty($_POST['ghmd_envoi']) && check_admin_referer('ghmd_reglages')) {
        $res = ghmd_sauver_reglages(wp_unslash($_POST));
        $erreurs = $res['erreurs'];
        $v = $res['valeurs'];
        if (!$erreurs) {
            echo '<div class="notice notice-success"><p>Reglages enregistres.</p></div>';
        }
    }
    foreach ($erreurs as $e) {
        echo '<div class="notice notice-error"><p>' . esc_html($e) . '</p></div>';
    }
    echo '<div class="wrap"><h1>GitHub vers articles</h1><form method="post">';
    wp_nonce_field('ghmd_reglages');
    echo '<input type="hidden" name="ghmd_envoi" value="1">';
    echo ghmd_champ('depot', 'Depot (proprietaire/depot)', $v['depot'] ?? '');
    echo ghmd_champ('branche', 'Branche', $v['branche'] ?? 'main');
    echo ghmd_champ('racine', 'Dossier racine', $v['racine'] ?? 'articles/');
    echo ghmd_champ('token', 'Token GitHub (vide = inchange)', '', 'password');
    echo ghmd_champ('secret', 'Secret du webhook (vide = inchange)', '', 'password');
    echo '<p><button class="button button-primary">Enregistrer</button></p></form></div>';
}

if (function_exists('add_action')) {
    add_action('admin_menu', function () {
        add_options_page('GitHub vers articles', 'GitHub vers articles', 'manage_options', 'ghmd', 'ghmd_page');
    });
}