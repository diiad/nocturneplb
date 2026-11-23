<?php
// Lecture / écriture du contenu modifiable du site (table site_contenu : cle => valeur JSON).
require_once __DIR__ . '/env.php';

const SITE_CLES_MODIFIABLES = ['accroche', 'presentation', 'valeurs', 'accroche_en', 'presentation_en'];

function site_contenu_pdo(): ?PDO
{
    static $pdo = false;
    if ($pdo === false) {
        try {
            $pdo = new PDO('mysql:host=' . env('DB_HOST') . ';dbname=' . env('DB_NAME') . ';charset=utf8mb4',
                env('DB_USER'), env('DB_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        } catch (Throwable $e) {
            error_log('[site_contenu] ' . $e->getMessage());
            $pdo = null;
        }
    }
    return $pdo;
}

/** Contenu enregistré en base. Tableau vide si la base ou la table n'est pas disponible (valeurs par défaut utilisées). */
function site_contenu_lire(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $cache = [];
    $pdo = site_contenu_pdo();
    if (!$pdo) {
        return $cache;
    }
    try {
        foreach ($pdo->query('SELECT cle, valeur FROM site_contenu') as $ligne) {
            $valeur = json_decode($ligne['valeur'], true);
            if (in_array($ligne['cle'], SITE_CLES_MODIFIABLES, true) && $valeur !== null) {
                $cache[$ligne['cle']] = $valeur;
            }
        }
    } catch (Throwable $e) {
        error_log('[site_contenu] ' . $e->getMessage()); // table absente : migration 002 pas encore passée
    }
    return $cache;
}

function site_contenu_ecrire(PDO $pdo, string $cle, $valeur): void
{
    $stmt = $pdo->prepare('INSERT INTO site_contenu (cle, valeur, updated_at) VALUES (?, ?, NOW())
                           ON DUPLICATE KEY UPDATE valeur = VALUES(valeur), updated_at = NOW()');
    $stmt->execute([$cle, json_encode($valeur, JSON_UNESCAPED_UNICODE)]);
}
