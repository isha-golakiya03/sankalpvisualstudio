<?php
/**
 * Sankalp Visual Studio - Local Video Streamer
 * Allows streaming local MP4/WebM videos (e.g. D:\internship\video.mp4 or assets/videos/)
 * Supports HTTP 206 Partial Content range requests for instant HTML5 scrubbing & buffering.
 */

// Clean any previous output buffer
if (ob_get_level()) {
    @ob_end_clean();
}

$raw_file = $_GET['file'] ?? '';
$raw_file = trim((string)$raw_file);
$raw_file = trim($raw_file, " \t\n\r\0\x0B\"'");

if (empty($raw_file)) {
    http_response_code(400);
    echo "No video file specified.";
    exit;
}

// Normalize directory separators
$file_path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $raw_file);

// Check if relative path inside project
if (!preg_match('/^[a-zA-Z]:[\\\\\/]/', $file_path) && !file_exists($file_path)) {
    $alt_path = __DIR__ . DIRECTORY_SEPARATOR . ltrim($file_path, DIRECTORY_SEPARATOR);
    if (file_exists($alt_path)) {
        $file_path = $alt_path;
    }
}

// If file not found
if (!file_exists($file_path) || !is_file($file_path)) {
    http_response_code(404);
    echo "Video file not found at: " . htmlspecialchars($raw_file);
    exit;
}

// Supported video formats
$ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
$valid_exts = [
    'mp4'  => 'video/mp4',
    'webm' => 'video/webm',
    'mov'  => 'video/quicktime',
    'm4v'  => 'video/mp4',
    'ogv'  => 'video/ogg'
];

if (!isset($valid_exts[$ext])) {
    http_response_code(403);
    echo "Unsupported video format: ." . htmlspecialchars($ext);
    exit;
}

$mime = $valid_exts[$ext];
$filesize = filesize($file_path);
$offset = 0;
$length = $filesize;

// Handle HTTP Range headers for fast seeking and buffering
if (isset($_SERVER['HTTP_RANGE'])) {
    if (preg_match('/bytes=\h*(\d+)-(\d*)[\D.*]?/i', $_SERVER['HTTP_RANGE'], $matches)) {
        $offset = intval($matches[1]);
        if (!empty($matches[2])) {
            $end = intval($matches[2]);
            $length = $end - $offset + 1;
        } else {
            $length = $filesize - $offset;
        }

        http_response_code(206); // Partial Content
        header('Content-Range: bytes ' . $offset . '-' . ($offset + $length - 1) . '/' . $filesize);
    } else {
        http_response_code(416); // Range Not Satisfiable
        header('Content-Range: bytes */' . $filesize);
        exit;
    }
} else {
    http_response_code(200);
}

header('Content-Type: ' . $mime);
header('Accept-Ranges: bytes');
header('Content-Length: ' . $length);
header('Cache-Control: max-age=2592000, public');
header('Access-Control-Allow-Origin: *');

$fp = @fopen($file_path, 'rb');
if ($fp === false) {
    http_response_code(500);
    echo "Unable to read video file.";
    exit;
}

fseek($fp, $offset);

$chunk_size = 1024 * 128; // 128KB chunks
$bytes_remaining = $length;

while (!feof($fp) && $bytes_remaining > 0 && connection_status() === CONNECTION_NORMAL) {
    $read_bytes = min($chunk_size, $bytes_remaining);
    $data = fread($fp, $read_bytes);
    echo $data;
    flush();
    $bytes_remaining -= strlen($data);
}

fclose($fp);
exit;
