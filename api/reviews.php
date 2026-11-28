<?php
/**
 * REST API - Testimonials / Reviews Endpoint
 * Sankalp Visual Studio
 * Supports GET (Fetch approved reviews) & POST (Submit review)
 */

header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if (!isset($conn) || !$conn instanceof mysqli) {
        http_response_code(503);
        echo json_encode(['status' => 'error', 'message' => 'Database connection offline.']);
        exit;
    }

    $col_check = @mysqli_query($conn, "SHOW COLUMNS FROM testimonials LIKE 'status'");
    $has_status = ($col_check && mysqli_num_rows($col_check) > 0);
    $query = $has_status 
        ? "SELECT id, client_name, designation, rating, review, client_image, created_at FROM testimonials WHERE status = 'Approved' ORDER BY id DESC" 
        : "SELECT id, client_name, designation, rating, review, client_image, created_at FROM testimonials ORDER BY id DESC";

    $result = mysqli_query($conn, $query);
    $reviews = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $reviews[] = [
                'id'           => (int)$row['id'],
                'client_name'  => e($row['client_name']),
                'designation'  => e($row['designation']),
                'rating'       => (int)$row['rating'],
                'review'       => e($row['review']),
                'client_image' => $row['client_image'] ? e($row['client_image']) : null,
                'created_at'   => $row['created_at']
            ];
        }
    }

    echo json_encode(['status' => 'success', 'count' => count($reviews), 'data' => $reviews]);
    exit;
}

if ($method === 'POST') {
    // CSRF verification check
    if (!verify_csrf()) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Invalid or expired CSRF security token.']);
        exit;
    }

    $client_name = sanitize_text($_POST['client_name'] ?? '');
    $designation = sanitize_text($_POST['designation'] ?? 'Client, Surat');
    $rating      = intval($_POST['rating'] ?? 5);
    $review      = sanitize_text($_POST['review'] ?? '');

    if ($rating < 1 || $rating > 5) {
        $rating = 5;
    }

    if (empty($client_name) || empty($review)) {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Name and review message are required.']);
        exit;
    }

    if (strlen($client_name) < 2) {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Please enter a valid full name.']);
        exit;
    }

    if (strlen($review) < 10) {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Review must be at least 10 characters long.']);
        exit;
    }

    if (!isset($conn) || !$conn instanceof mysqli) {
        http_response_code(503);
        echo json_encode(['status' => 'error', 'message' => 'Database connection unavailable.']);
        exit;
    }

    $client_image = null;
    if (isset($_FILES['client_photo']) && $_FILES['client_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $target_dir = __DIR__ . '/../assets/images/avatars';
        $upload = upload_secure_image($_FILES['client_photo'], $target_dir, 3145728);
        if ($upload['success']) {
            $client_image = 'assets/images/avatars/' . $upload['filename'];
        }
    }

    $col_check = @mysqli_query($conn, "SHOW COLUMNS FROM testimonials LIKE 'status'");
    $has_status = ($col_check && mysqli_num_rows($col_check) > 0);

    if ($has_status) {
        $stmt = mysqli_prepare($conn, "INSERT INTO testimonials (client_name, designation, rating, review, client_image, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
        mysqli_stmt_bind_param($stmt, "ssiss", $client_name, $designation, $rating, $review, $client_image);
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO testimonials (client_name, designation, rating, review, client_image) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssiss", $client_name, $designation, $rating, $review, $client_image);
    }

    if ($stmt && mysqli_stmt_execute($stmt)) {
        $new_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        echo json_encode([
            'status'  => 'success',
            'id'      => $new_id,
            'message' => 'Thank you! Your review has been submitted and is awaiting admin approval.'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to save review in database.']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed.']);
