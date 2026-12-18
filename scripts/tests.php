<?php
// Lance tous les tests de tests/ ; code 1 si un test échoue.
$echecs = 0;
foreach (glob(__DIR__ . '/../tests/test_*.php') as $t) {
    passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($t), $code);
    if ($code !== 0) {
        echo "ECHEC $t\n";
        $echecs++;
    }
}
echo $echecs ? "$echecs echec(s)\n" : "Tous les tests sont OK\n";
exit($echecs ? 1 : 0);