<?php
/**
 * Database Connection File
 * Sankalp Visual Studio
 * Compatible with XAMPP (MySQL/MariaDB, PHP 8+)
 */

// Environment Variable support for Cloud Deployment (Vercel, Railway, etc.)
// Defaults automatically to Localhost XAMPP if no env variables exist
$host     = getenv('DB_HOST') ?: (getenv('MYSQL_HOST') ?: "localhost");
$username = getenv('DB_USER') ?: (getenv('MYSQL_USER') ?: "root");
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : (getenv('MYSQL_PASSWORD') !== false ? getenv('MYSQL_PASSWORD') : "");
$database = getenv('DB_NAME') ?: (getenv('MYSQL_DATABASE') ?: "sankalp_visual_studio");
$port     = intval(getenv('DB_PORT') ?: (getenv('MYSQL_PORT') ?: 3306));

// Suppress raw driver errors to handle connection gracefully
mysqli_report(MYSQLI_REPORT_OFF);

$conn = @mysqli_connect($host, $username, $password, $database, $port);

$db_connected = false;
$db_error = "";

if ($conn && !mysqli_connect_errno()) {
    $db_connected = true;
    mysqli_set_charset($conn, "utf8mb4");
} else {
    $db_connected = false;
    $db_error = mysqli_connect_error() ?: "Unable to connect to MySQL database.";
}

/**
 * Returns active MySQLi connection or null
 */
if (!function_exists('get_db')) {
    function get_db() {
        global $conn, $db_connected;
        return ($db_connected && $conn instanceof mysqli) ? $conn : null;
    }
}
?>