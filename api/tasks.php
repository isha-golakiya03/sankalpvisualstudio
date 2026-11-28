<?php
/**
 * REST API - Tasks Management & Status Updates
 * Sankalp Visual Studio
 * Role-Based Access: Admin or Employee session required
 */

header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$is_admin = is_admin_authenticated();
$is_emp   = is_employee_authenticated();

if (!$is_admin && !$is_emp) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized. Please login to continue.']);
    exit;
}

if (!isset($conn) || !$conn instanceof mysqli) {
    http_response_code(503);
    echo json_encode(['status' => 'error', 'message' => 'Database connection unavailable.']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // If employee, return only their tasks; if admin, can filter by employee_id or return all
    $employee_id = $is_emp ? (int)$_SESSION['employee_id'] : (int)($_GET['employee_id'] ?? 0);
    $status      = sanitize_text($_GET['status'] ?? 'all');

    $sql = "SELECT t.*, p.title as project_title, p.project_code, e.name as employee_name 
            FROM tasks t 
            LEFT JOIN projects p ON t.project_id = p.id 
            LEFT JOIN employees e ON t.employee_id = e.id 
            WHERE 1=1";
    $params = [];
    $types  = "";

    if ($employee_id > 0) {
        $sql .= " AND t.employee_id = ?";
        $params[] = $employee_id;
        $types .= "i";
    }

    if ($status !== 'all' && in_array($status, ['Pending', 'In Progress', 'In Review', 'Completed'], true)) {
        $sql .= " AND t.status = ?";
        $params[] = $status;
        $types .= "s";
    }

    $sql .= " ORDER BY FIELD(t.priority, 'Urgent', 'High', 'Medium', 'Low'), t.deadline ASC";

    $stmt = mysqli_prepare($conn, $sql);
    if ($types) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $tasks = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $tasks[] = $row;
    }
    mysqli_stmt_close($stmt);

    echo json_encode(['status' => 'success', 'count' => count($tasks), 'data' => $tasks]);
    exit;
}

if ($method === 'POST') {
    $action = sanitize_text($_POST['action'] ?? 'update_status');
    $task_id = (int)($_POST['task_id'] ?? 0);

    if ($task_id <= 0) {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Valid task ID required.']);
        exit;
    }

    // Verify task exists and check employee ownership if not admin
    $stmt = mysqli_prepare($conn, "SELECT id, employee_id, project_id, status FROM tasks WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $task_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $task = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if (!$task) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Task not found.']);
        exit;
    }

    if ($is_emp && (int)$task['employee_id'] !== (int)$_SESSION['employee_id']) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Access denied: You are not assigned to this task.']);
        exit;
    }

    if ($action === 'update_status') {
        $new_status = sanitize_text($_POST['status'] ?? '');
        $allowed = ['Pending', 'In Progress', 'In Review', 'Completed'];

        if (!in_array($new_status, $allowed, true)) {
            http_response_code(422);
            echo json_encode(['status' => 'error', 'message' => 'Invalid status value.']);
            exit;
        }

        $completed_at = ($new_status === 'Completed') ? date('Y-m-d H:i:s') : null;
        $stmt = mysqli_prepare($conn, "UPDATE tasks SET status = ?, completed_at = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $new_status, $completed_at, $task_id);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($success) {
            // Log update
            $emp_id = $is_emp ? (int)$_SESSION['employee_id'] : (int)$task['employee_id'];
            $note   = "Status updated to " . $new_status . " by " . ($is_emp ? e($_SESSION['employee_name']) : 'Admin');
            $up_stmt = mysqli_prepare($conn, "INSERT INTO task_updates (task_id, employee_id, update_type, notes, status_to) VALUES (?, ?, 'Status Change', ?, ?)");
            if ($up_stmt) {
                mysqli_stmt_bind_param($up_stmt, "iiss", $task_id, $emp_id, $note, $new_status);
                mysqli_stmt_execute($up_stmt);
                mysqli_stmt_close($up_stmt);
            }

            echo json_encode(['status' => 'success', 'message' => "Task #$task_id status updated to $new_status."]);
            exit;
        }
    }
}

http_response_code(405);
echo json_encode(['status' => 'error', 'message' => 'Invalid action or request.']);
