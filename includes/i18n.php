<?php
// Langue du site public : français ou anglais.
// Ordre de priorité : ?lang=xx dans l'URL (mémorisé en cookie) > cookie > langue de l'appareil (Accept-Language).
// Appareil en français -> fr ; toute autre langue -> en ; aucune info -> fr.

const LANGUES = ['fr', 'en'];
const LANGUE_DEFAUT = 'fr';

function langue(): string
{
    static $langue = null;
    if ($langue !== null) {
        return $langue;
    }
    $demandee = $_GET['lang'] ?? null;
    if (is_string($demandee) && in_array($demandee, LANGUES, true)) {
        $langue = $demandee;
        if (($_COOKIE['lang'] ?? '') !== $langue && !headers_sent()) {
            setcookie('lang', $langue, ['expires' => time() + 365 * 86400, 'path' => '/', 'samesite' => 'Lax']);
        }
        return $langue;
    }
    $cookie = $_COOKIE['lang'] ?? null;
    if (is_string($cookie) && in_array($cookie, LANGUES, true)) {
        return $langue = $cookie;
    }
    return $langue = langue_appareil($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
}

/** "fr-FR,fr;q=0.9,en;q=0.8" -> langue préférée parmi celles du site. */
function langue_appareil(string $entete): string
{
    if (trim($entete) === '') {
        return LANGUE_DEFAUT;
    }
    $choix = [];
    foreach (explode(',', $entete) as $i => $morceau) {
        $parties = explode(';', trim($morceau));
        $code = strtolower(substr(trim($parties[0]), 0, 2));
        $q = 1.0;
        foreach (array_slice($parties, 1) as $p) {
            if (preg_match('/^\s*q=([0-9.]+)/', $p, $m)) {
                $q = (float) $m[1];
            }
        }
        if ($code !== '' && $q > 0) {
            $choix[] = [$code, $q, $i];
        }
    }
    usort($choix, fn($a, $b) => [$b[1], $a[2]] <=> [$a[1], $b[2]]);
    // La première langue de l'appareil décide : français -> fr, sinon anglais
    return ($choix[0][0] ?? '') === 'fr' ? 'fr' : 'en';
}

/** Texte d'interface traduit. {param} est remplacé par $params['param']. */
function t(string $cle, array $params = [])
{
    static $textes = [];
    $l = langue();
    $textes[$l] ??= require __DIR__ . "/../lang/$l.php";
    $textes['fr'] ??= require __DIR__ . '/../lang/fr.php';
    $texte = $textes[$l][$cle] ?? $textes['fr'][$cle] ?? $cle;
    if (is_string($texte) && $params) {
        $texte = strtr($texte, array_combine(array_map(fn($k) => '{' . $k . '}', array_keys($params)), $params));
    }
    return $texte;
}

/** Échappe le texte puis passe les mots entre **…** en vert (mots forts). */
function fort(string $texte): string
{
    return preg_replace('/\*\*(.+?)\*\*/u', '<span class="vert">$1</span>', htmlspecialchars($texte));
}

/** Remplace les contenus du site par leur traduction (champ vide = on garde le français). */
function site_traduit(array $site, string $langue): array
{
    $tr = $site['traductions'][$langue] ?? null;
    if (!$tr) {
        return $site;
    }
    foreach (['accroche', 'partenariat_intro'] as $cle) {
        if (!empty($tr[$cle])) {
            $site[$cle] = $tr[$cle];
        }
    }
    if (!empty($tr['presentation'])) {
        $site['presentation'] = $tr['presentation'];
    }
    if (!empty($tr['partenariat_offres'])) {
        $site['partenariat_offres'] = $tr['partenariat_offres'];
    }
    foreach ($site['valeurs'] as $i => $bloc) {
        foreach (['titre', 'texte'] as $champ) {
            if (!empty($tr['valeurs'][$i][$champ])) {
                $site['valeurs'][$i][$champ] = $tr['valeurs'][$i][$champ];
            }
        }
    }
    return $site;
}

/** URL de la page courante dans une autre langue. */
function url_langue(string $langue): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $params = $_GET;
    unset($params['error'], $params['success']);
    $params['lang'] = $langue;
    return $chemin . '?' . http_build_query($params);
}
