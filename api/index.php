<?php
// Serverless Session Save Path
if (is_dir('/tmp')) {
    @ini_set('session.save_path', '/tmp');
}

// Set error display
ini_set('display_errors', '1');
error_reporting(E_ALL);

try {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = ltrim($uri, '/');

    if ($path === '' || $path === 'index' || $path === 'index.php') {
        require __DIR__ . '/../index.php';
        exit;
    }

    $base = __DIR__ . '/../';
    if (file_exists($base . $path) && is_file($base . $path)) {
        require $base . $path;
        exit;
    }
    if (file_exists($base . $path . '.php') && is_file($base . $path . '.php')) {
        require $base . $path . '.php';
        exit;
    }
    if (is_dir($base . $path) && file_exists($base . $path . '/index.php')) {
        require $base . $path . '/index.php';
        exit;
    }
    require $base . 'index.php';
} catch (Throwable $e) {
    echo "<h1>Sankalp Visual Studio - PHP Cloud Notice</h1>";
    echo "<p><strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>File:</strong> " . htmlspecialchars($e->getFile()) . " on line " . $e->getLine() . "</p>";
}