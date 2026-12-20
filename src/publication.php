<?php
// Publie ou supprime des articles via un port (aucune dependance WordPress).
require_once __DIR__ . '/github.php';
require_once __DIR__ . '/article.php';

function publication_executer(callable $http, array $reg, array $fichiers, array $port): array
{
    $bilan = ['publies' => [], 'supprimes' => [], 'erreurs' => []];
    foreach ($fichiers['a_publier'] ?? [] as $chemin) {
        try {
            $texte = github_lire($http, $reg['depot'], $chemin, $reg['branche'] ?? 'main', $reg['token'] ?? null);
            $port['enregistrer'](article_construire($texte, $chemin, $reg['racine'] ?? 'articles/'));
            $bilan['publies'][] = $chemin;
        } catch (Throwable $e) {
            $bilan['erreurs'][$chemin] = $e->getMessage();
        }
    }
    foreach ($fichiers['supprimes'] ?? [] as $chemin) {
        $port['supprimer']($chemin);
        $bilan['supprimes'][] = $chemin;
    }
    return $bilan;
}