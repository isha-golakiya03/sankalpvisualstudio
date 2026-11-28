<?php
/**
 * REST API - Contact / Enquiry Endpoint
 * Sankalp Visual Studio
 * Receives AJAX contact inquiries and stores in `messages` table
 */

header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed.']);
    exit;
}

$name    = sanitize_text($_POST['name'] ?? '');
$email   = sanitize_text($_POST['email'] ?? '');
$phone   = sanitize_text($_POST['phone'] ?? '');
$subject = sanitize_text($_POST['subject'] ?? 'Website Video Editing Enquiry');
$service = sanitize_text($_POST['service'] ?? 'Reel Editing Services in Surat');
$message = sanitize_text($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($phone) || empty($message)) {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields (Name, Email, Phone, Message).']);
    exit;
}

if (!validate_email_address($email)) {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => 'Please provide a valid email address.']);
    exit;
}

if (!validate_phone_number($phone)) {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => 'Please provide a valid contact phone number.']);
    exit;
}

if (!isset($conn) || !$conn instanceof mysqli) {
    http_response_code(503);
    echo json_encode(['status' => 'error', 'message' => 'Database connection offline. Please reach Sankalp Visual Studio directly at 82005 15412.']);
    exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO messages (name, email, phone, subject, service, message, status) VALUES (?, ?, ?, ?, ?, ?, 'Unread')");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssssss", $name, $email, $phone, $subject, $service, $message);
    if (mysqli_stmt_execute($stmt)) {
        $insert_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        echo json_encode([
            'status'     => 'success',
            'message'    => "Thank you, " . e($name) . "! Your enquiry has been received. Our video director will connect with you within 2 business hours.",
            'enquiry_id' => $insert_id
        ]);
        exit;
    }
    mysqli_stmt_close($stmt);
}

http_response_code(500);
echo json_encode(['status' => 'error', 'message' => 'Could not save enquiry due to a server error.']);
