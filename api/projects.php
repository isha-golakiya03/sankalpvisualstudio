<?php
/**
 * REST API - Projects Endpoint
 * Sankalp Visual Studio
 * Supports fetching project metrics and details for dashboards
 */

header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$is_admin = is_admin_authenticated();
$is_emp   = is_employee_authenticated();

if (!$is_admin && !$is_emp) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized.']);
    exit;
}

if (!isset($conn) || !$conn instanceof mysqli) {
    http_response_code(503);
    echo json_encode(['status' => 'error', 'message' => 'Database offline.']);
    exit;
}

$employee_id = $is_emp ? (int)$_SESSION['employee_id'] : 0;
$sql = "SELECT p.*, e.name as assigned_employee_name 
        FROM projects p 
        LEFT JOIN employees e ON p.assigned_employee_id = e.id 
        WHERE 1=1";

if ($employee_id > 0) {
    $sql .= " AND p.assigned_employee_id = " . $employee_id;
}

$sql .= " ORDER BY p.id DESC";
$res = mysqli_query($conn, $sql);
$projects = [];
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $projects[] = $row;
    }
}

echo json_encode(['status' => 'success', 'count' => count($projects), 'data' => $projects]);
