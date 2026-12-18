<?php
// Test de fumee : verifie que PHP et le lanceur fonctionnent.
if (PHP_VERSION_ID < 80000) {
    fwrite(STDERR, "PHP 8 requis\n");
    exit(1);
}
echo "smoke OK\n";