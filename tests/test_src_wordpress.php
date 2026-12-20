<?php
// Test de l'adaptateur WordPress avec de faux objets WP (sans WordPress).
class WP_REST_Request
{
    public function __construct(public string $corps, public ?string $sig)
    {
    }
    public function get_body(): string
    {
        return $this->corps;
    }
    public function get_header(string $n): ?string
    {
        return $this->sig;
    }
}
class WP_REST_Response
{
    public function __construct(public array $data, public int $status)
    {
    }
}
$GLOBALS['route'] = [];
define('AUTH_KEY', 'graine');
function get_option(string $n, $d = [])
{
    require_once __DIR__ . '/../src/chiffrement.php';
    return ['secret' => chiffrement_chiffrer('s', 'graine'), 'racine' => 'articles/'];
}
function register_rest_route(string $ns, string $r, array $a): void
{
    $GLOBALS['route'] = [$ns, $r, $a];
}
require __DIR__ . '/../src/wordpress.php';

function verifie(bool $ok, string $msg): void
{
    if (!$ok) {
        fwrite(STDERR, "ECHEC : $msg\n");
        exit(1);
    }
}

ghmd_enregistrer_route();
[$ns, $r, $a] = $GLOBALS['route'];
verifie($ns === 'ghmd/v1' && $r === '/webhook' && $a['methods'] === 'POST', 'route');
$corps = '{"commits":[]}';
$sig = 'sha256=' . hash_hmac('sha256', $corps, 's');
verifie(ghmd_route_webhook(new WP_REST_Request($corps, $sig))->status === 200, 'ok 200');
verifie(ghmd_route_webhook(new WP_REST_Request($corps, 'x'))->status === 401, 'refus 401');
echo "wordpress OK\n";