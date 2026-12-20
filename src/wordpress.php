<?php
// Adaptateur WordPress : route REST du webhook (aucune logique metier).
require_once __DIR__ . '/traitement.php';
require_once __DIR__ . '/publication.php';
require_once __DIR__ . '/portwp.php';

function ghmd_route_webhook(WP_REST_Request $req): WP_REST_Response
{
    $reglages = get_option('ghmd_reglages', []);
    $reglages = is_array($reglages) ? $reglages : [];
    $res = traitement_webhook(
        $req->get_body(),
        $req->get_header('X-Hub-Signature-256'),
        $reglages
    );
    if ($res['code'] === 200 && !empty($reglages['depot'])) {
        $res['bilan'] = publication_executer('ghmd_http', $reglages, $res, ghmd_port());
    }
    return new WP_REST_Response($res, $res['code']);
}

function ghmd_enregistrer_route(): void
{
    register_rest_route('ghmd/v1', '/webhook', [
        'methods' => 'POST',
        'callback' => 'ghmd_route_webhook',
        // Publique volontairement : la securite repose sur la signature HMAC.
        'permission_callback' => '__return_true',
    ]);
}

if (function_exists('add_action')) {
    add_action('rest_api_init', 'ghmd_enregistrer_route');
}