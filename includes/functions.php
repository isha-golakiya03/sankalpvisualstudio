<?php
/**
 * Shared Common Helper Functions & Security Library
 * Sankalp Visual Studio
 * PHP 8+ compatible with Prepared Statements, CSRF & RBAC
 */

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

if (!function_exists('e')) {
    /**
     * Escape HTML output to prevent XSS
     */
    function e($value) {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('sanitize_text')) {
    /**
     * Basic string trimming and sanitization
     */
    function sanitize_text($value) {
        return trim(strip_tags((string)($value ?? '')));
    }
}

if (!function_exists('validate_phone_number')) {
    /**
     * Validate international/Indian phone number formats
     */
    function validate_phone_number($phone) {
        $clean = preg_replace('/[\s\-\(\)\+]/', '', (string)$phone);
        return (strlen($clean) >= 7 && strlen($clean) <= 15 && ctype_digit($clean));
    }
}

if (!function_exists('validate_email_address')) {
    /**
     * Validate email syntax
     */
    function validate_email_address($email) {
        return (bool)filter_var(trim((string)$email), FILTER_VALIDATE_EMAIL);
    }
}

if (!function_exists('safe_url')) {
    /**
     * Validate external/internal URLs & local stream routes
     */
    function safe_url($url, $default = '#') {
        $url = trim((string)$url);
        $url = trim($url, " \t\n\r\0\x0B\"'");
        if (empty($url)) return $default;
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            $scheme = strtolower((string)parse_url($url, PHP_URL_SCHEME));
            if (in_array($scheme, ['http', 'https'], true)) {
                return $url;
            }
        }
        if (strpos($url, '/') === 0 || 
            strpos($url, 'stream_video.php') === 0 || 
            strpos($url, 'assets/') === 0 || 
            preg_match('/^[a-zA-Z0-9_\-\.\/\\%?&=:]+$/', $url)) {
            return $url;
        }
        return $default;
    }
}

/* ========================================================
   CSRF PROTECTION HELPERS
   ======================================================== */
if (!function_exists('csrf_token')) {
    /**
     * Generates or retrieves the active CSRF token for the session
     */
    function csrf_token() {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        if (empty($_SESSION['svs_csrf_token'])) {
            $_SESSION['svs_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['svs_csrf_token'];
    }
}

if (!function_exists('csrf_input')) {
    /**
     * Renders hidden CSRF input field
     */
    function csrf_input() {
        return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf')) {
    /**
     * Verifies CSRF token from POST request or header
     */
    function verify_csrf() {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        $submitted = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $session_token = $_SESSION['svs_csrf_token'] ?? '';
        if (empty($submitted) || empty($session_token)) {
            return false;
        }
        return hash_equals($session_token, $submitted);
    }
}

/* ========================================================
   SECURE FILE UPLOAD HELPERS
   ======================================================== */
if (!function_exists('upload_secure_image')) {
    /**
     * Secure image file uploader
     * Validates extension, MIME type, file size and prevents execution
     */
    function upload_secure_image($file, $target_dir, $max_bytes = 5242880) {
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['success' => false, 'error' => 'No file provided.'];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'File upload error code: ' . $file['error']];
        }

        if ($file['size'] > $max_bytes) {
            return ['success' => false, 'error' => 'File size exceeds maximum allowed limit (5MB).'];
        }

        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
        $original_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($original_ext, $allowed_extensions, true)) {
            return ['success' => false, 'error' => 'Only JPG, JPEG, PNG, and WebP image formats are allowed.'];
        }

        // Verify MIME type via finfo if available
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($mime, $allowed_mimes, true)) {
                return ['success' => false, 'error' => 'Invalid image content detected.'];
            }
        }

        if (!is_dir($target_dir)) {
            @mkdir($target_dir, 0755, true);
        }

        // Unique secure filename
        $new_filename = 'svs_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $original_ext;
        $destination  = rtrim($target_dir, '/\\') . DIRECTORY_SEPARATOR . $new_filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return [
                'success'  => true,
                'filename' => $new_filename,
                'path'     => $destination
            ];
        }

        return ['success' => false, 'error' => 'Failed to save uploaded file. Check directory permissions.'];
    }
}

if (!function_exists('upload_secure_file')) {
    /**
     * Upload deliverables, archives, previews, or documents
     */
    function upload_secure_file($file, $target_dir, $max_bytes = 20971520) {
        if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['success' => false, 'error' => 'No file provided.'];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'File upload error code: ' . $file['error']];
        }

        if ($file['size'] > $max_bytes) {
            return ['success' => false, 'error' => 'File size exceeds maximum allowed limit (20MB).'];
        }

        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp', 'mp4', 'mov', 'pdf', 'zip', 'rar', 'prproj', 'drp'];
        $original_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($original_ext, $allowed_extensions, true)) {
            return ['success' => false, 'error' => 'File format not allowed. Supported: Images, MP4, MOV, PDF, ZIP, Project files.'];
        }

        if (!is_dir($target_dir)) {
            @mkdir($target_dir, 0755, true);
        }

        $new_filename = 'work_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $original_ext;
        $destination  = rtrim($target_dir, '/\\') . DIRECTORY_SEPARATOR . $new_filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return [
                'success'  => true,
                'filename' => $new_filename,
                'path'     => $destination
            ];
        }

        return ['success' => false, 'error' => 'Failed to save uploaded file.'];
    }
}

/* ========================================================
   ROLE-BASED AUTHENTICATION GUARDS
   ======================================================== */
if (!function_exists('is_admin_authenticated')) {
    /**
     * Check if active admin session exists
     */
    function is_admin_authenticated() {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        return (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true);
    }
}

if (!function_exists('require_admin_auth')) {
    /**
     * Enforce admin authentication guard
     */
    function require_admin_auth() {
        if (!is_admin_authenticated()) {
            header("Location: login.php");
            exit;
        }
    }
}

if (!function_exists('is_employee_authenticated')) {
    /**
     * Check if active employee session exists
     */
    function is_employee_authenticated() {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        return (isset($_SESSION['employee_logged_in']) && $_SESSION['employee_logged_in'] === true);
    }
}

if (!function_exists('require_employee_auth')) {
    /**
     * Enforce employee authentication guard
     */
    function require_employee_auth() {
        if (!is_employee_authenticated()) {
            header("Location: login.php");
            exit;
        }
    }
}

/* ========================================================
   VIDEO URL EMBED CONVERTER (GOOGLE DRIVE, YOUTUBE, VIMEO)
   ======================================================== */
if (!function_exists('format_embed_video_url')) {
    /**
     * Converts Google Drive, YouTube, Vimeo, or local video paths (D:\..., C:\..., .mp4)
     * into playable stream or embed URLs
     */
    function format_embed_video_url($url) {
        $url = trim((string)$url);
        $clean_url = trim($url, " \t\n\r\0\x0B\"'");
        if (empty($clean_url) || $clean_url === '#') return '';

        // 1. Local files or direct video files (e.g. D:\internship\video.mp4, assets/videos/..., .mp4)
        if (preg_match('/^[a-zA-Z]:[\\\\\/]/', $clean_url) || 
            preg_match('/\.(mp4|webm|mov|m4v)(\?.*)?$/i', $clean_url) ||
            strpos($clean_url, 'assets/') === 0 ||
            strpos($clean_url, 'stream_video.php') !== false) {
            return 'stream_video.php?file=' . urlencode($clean_url);
        }

        // 2. Google Drive file/d/ID links (e.g. https://drive.google.com/file/d/1A2B3C.../view?usp=sharing)
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_\-]+)/', $clean_url, $m)) {
            return 'https://drive.google.com/file/d/' . $m[1] . '/preview';
        }

        // 3. Google Drive open?id=ID or uc?id=ID links
        if (preg_match('/drive\.google\.com\/(?:open|uc)\?id=([a-zA-Z0-9_\-]+)/', $clean_url, $m)) {
            return 'https://drive.google.com/file/d/' . $m[1] . '/preview';
        }

        // 4. YouTube links (watch?v=, shorts/, embed/, youtu.be/)
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|shorts\/|embed\/)|youtu\.be\/)([a-zA-Z0-9_\-]+)/', $clean_url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1] . '?autoplay=1&rel=0';
        }

        // 5. Vimeo links
        if (preg_match('/vimeo\.com\/(\d+)/', $clean_url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1';
        }

        return $clean_url;
    }
}
?>
