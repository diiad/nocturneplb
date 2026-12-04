<?php
// Routeur pour `php -S` en local : reproduit les réécritures du .htaccess de prod.
// Usage : php -S localhost:8000 dev-router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;

if (str_contains($path, '.bak') || basename($path) === '.env' || str_starts_with($path, '/logs')) {
    http_response_code(403);
    exit('Forbidden');
}

// Fichier existant (css, img, .php appelé directement) : servi tel quel
if ($path !== '/' && is_file($file)) {
    return false;
}

// /page -> page.php
$php = __DIR__ . rtrim($path, '/') . '.php';
if ($path !== '/' && is_file($php)) {
    $_SERVER['SCRIPT_NAME'] = rtrim($path, '/') . '.php';
    chdir(dirname($php));
    require $php;
    return true;
}

// / -> index.php
if ($path === '/') {
    require __DIR__ . '/index.php';
    return true;
}

http_response_code(404);
echo 'Not found';
