<?php
/**
 * Sankalp Visual Studio - Vercel PHP Serverless Router
 */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = ltrim($uri, '/');

// Root or index
if ($path === '' || $path === 'index' || $path === 'index.php') {
    require __DIR__ . '/../index.php';
    exit;
}

$base = __DIR__ . '/../';

// Direct file match
if (file_exists($base . $path) && is_file($base . $path)) {
    require $base . $path;
    exit;
}

// File with .php extension
if (file_exists($base . $path . '.php') && is_file($base . $path . '.php')) {
    require $base . $path . '.php';
    exit;
}

// Subdirectory index.php (e.g. admin/ or employee/)
if (is_dir($base . $path) && file_exists($base . $path . '/index.php')) {
    require $base . $path . '/index.php';
    exit;
}

// Fallback to main index.php
require $base . 'index.php';