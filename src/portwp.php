<?php
// Port WordPress : client HTTP et ecriture des articles (aucune logique metier).

function ghmd_http(string $url, array $entetes): array
{
    $h = [];
    foreach ($entetes as $ligne) {
        [$k, $v] = explode(': ', $ligne, 2);
        $h[$k] = $v;
    }
    $r = wp_remote_get($url, ['headers' => $h, 'timeout' => 10]);
    if (is_wp_error($r)) {
        return ['status' => 0, 'body' => ''];
    }
    return ['status' => wp_remote_retrieve_response_code($r), 'body' => wp_remote_retrieve_body($r)];
}

function ghmd_trouver(string $chemin): int
{
    $ids = get_posts([
        'post_type' => 'post',
        'post_status' => 'any',
        'numberposts' => 1,
        'fields' => 'ids',
        'meta_key' => 'ghmd_chemin',
        'meta_value' => $chemin,
    ]);
    return $ids ? (int) $ids[0] : 0;
}

function ghmd_categorie(string $nom): int
{
    if (!function_exists('wp_create_category')) {
        require_once ABSPATH . 'wp-admin/includes/taxonomy.php';
    }
    return (int) wp_create_category($nom);
}

function ghmd_enregistrer(array $a): void
{
    $id = wp_insert_post([
        'ID' => ghmd_trouver($a['chemin']),
        'post_title' => $a['titre'],
        'post_content' => $a['html'],
        'post_status' => $a['statut'] === 'published' ? 'publish' : 'draft',
        'post_date' => $a['date'] . ' 00:00:00',
        'post_type' => 'post',
        'post_author' => 1,
        'post_category' => array_map('ghmd_categorie', $a['categories']),
    ]);
    if ($id && !is_wp_error($id)) {
        update_post_meta($id, 'ghmd_chemin', $a['chemin']);
        update_post_meta($id, 'ghmd_template', $a['template']);
        update_post_meta($id, 'ghmd_langue', (string) $a['langue']);
    }
}

function ghmd_supprimer(string $chemin): void
{
    $id = ghmd_trouver($chemin);
    if ($id) {
        wp_trash_post($id);
    }
}

function ghmd_port(): array
{
    return ['enregistrer' => 'ghmd_enregistrer', 'supprimer' => 'ghmd_supprimer'];
}