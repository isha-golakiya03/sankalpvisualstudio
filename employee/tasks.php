<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_employee_auth();

$emp_id = (int)$_SESSION['employee_id'];
$alert_msg = "";
$alert_type = "success";

// Handle Status Update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_task_status']) && isset($conn) && $conn instanceof mysqli) {
    $task_id    = intval($_POST['task_id'] ?? 0);
    $new_status = sanitize_text($_POST['new_status'] ?? '');
    $notes      = sanitize_text($_POST['status_notes'] ?? '');

    $allowed = ['Pending', 'In Progress', 'In Review', 'Completed'];
    if ($task_id > 0 && in_array($new_status, $allowed, true)) {
        // Verify task belongs to this employee
        $stmt = mysqli_prepare($conn, "SELECT id FROM tasks WHERE id = ? AND employee_id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "ii", $task_id, $emp_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $task = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if ($task) {
            $completed_at = ($new_status === 'Completed') ? date('Y-m-d H:i:s') : null;
            $stmt = mysqli_prepare($conn, "UPDATE tasks SET status = ?, completed_at = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $new_status, $completed_at, $task_id);
            if (mysqli_stmt_execute($stmt)) {
                $alert_msg = "Task #$task_id status successfully updated to '$new_status'.";

                // Log into task_updates
                $note_text = !empty($notes) ? $notes : "Status changed to $new_status by editor";
                $log_stmt = mysqli_prepare($conn, "INSERT INTO task_updates (task_id, employee_id, update_type, notes, status_to) VALUES (?, ?, 'Status Change', ?, ?)");
                if ($log_stmt) {
                    mysqli_stmt_bind_param($log_stmt, "iiss", $task_id, $emp_id, $note_text, $new_status);
                    mysqli_stmt_execute($log_stmt);
                    mysqli_stmt_close($log_stmt);
                }
            } else {
                $alert_msg = "Database update error: " . mysqli_error($conn);
                $alert_type = "danger";
            }
            mysqli_stmt_close($stmt);
        } else {
            $alert_msg = "Unauthorized task modification.";
            $alert_type = "danger";
        }
    }
}

// Filters
$filter_project = intval($_GET['project_id'] ?? 0);
$filter_status  = trim($_GET['status'] ?? 'all');

// Fetch tasks for this employee
$tasks_list = [];
if (isset($conn) && $conn instanceof mysqli) {
    $sql = "SELECT t.*, p.title as project_title, p.project_code, p.drive_link,
            (SELECT submission_link FROM task_updates WHERE task_id = t.id AND submission_link IS NOT NULL ORDER BY id DESC LIMIT 1) as my_last_submission
            FROM tasks t 
            LEFT JOIN projects p ON t.project_id = p.id 
            WHERE t.employee_id = $emp_id";

    if ($filter_project > 0) {
        $sql .= " AND t.project_id = $filter_project";
    }

    if ($filter_status !== 'all' && in_array($filter_status, ['Pending', 'In Progress', 'In Review', 'Completed'], true)) {
        $sql .= " AND t.status = '$filter_status'";
    }

    $sql .= " ORDER BY FIELD(t.priority, 'Urgent', 'High', 'Medium', 'Low'), t.deadline ASC";
    $res = @mysqli_query($conn, $sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $tasks_list[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks & Milestones | Sankalp Visual Studio</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../assets/images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background: #02141c; min-height: 100vh;">

<!-- Employee Topbar -->
<nav class="navbar navbar-dark bg-dark px-3 py-3" style="background:#031a24 !important; border-bottom: 1px solid rgba(255,255,255,0.08);">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
            <img src="../assets/images/logo.png" alt="Sankalp Visual Studio" style="width:36px;height:36px;border-radius:50%;background:#ffffff;padding:2px;">
            <span class="fw-bold fs-6">Sankalp Editor Workspace</span>
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-secondary small d-none d-md-inline">Signed in as: <strong class="text-white"><?php echo e($_SESSION['employee_name']); ?></strong></span>
            <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-lg-5 py-4">
    <!-- Employee Subnav -->
    <div class="d-flex gap-2 flex-wrap mb-4 pb-2 border-bottom border-secondary">
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-speedometer2 me-1"></i> My Dashboard
        </a>
        <a href="tasks.php" class="btn btn-sm btn-primary-orange">
            <i class="bi bi-check2-square me-1"></i> My Tasks & Deadlines
        </a>
        <a href="projects.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-kanban-fill me-1"></i> Assigned Projects
        </a>
        <a href="submit_work.php" class="btn btn-sm btn-outline-warning">
            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Submit Work
        </a>
        <a href="profile.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-person-circle me-1"></i> My Profile
        </a>
    </div>

    <?php if (!empty($alert_msg)): ?>
        <div class="alert alert-<?php echo $alert_type; ?> bg-dark border-<?php echo $alert_type; ?> text-<?php echo $alert_type; ?> p-3 mb-4 rounded-3">
            <i class="bi bi-check-circle me-1"></i> <?php echo e($alert_msg); ?>
        </div>
    <?php endif; ?>

    <div class="custom-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h4 class="fw-bold text-white mb-0">My Video Editing Tasks</h4>
                <small class="text-secondary">Update task status as you cut, color grade, and export</small>
            </div>

            <!-- Filter Pills -->
            <div class="btn-group btn-group-sm">
                <a href="tasks.php?status=all<?php echo $filter_project ? '&project_id='.$filter_project : ''; ?>" class="btn btn-outline-secondary <?php echo ($filter_status === 'all') ? 'active text-warning' : 'text-light'; ?>">All (<?php echo count($tasks_list); ?>)</a>
                <a href="tasks.php?status=Pending<?php echo $filter_project ? '&project_id='.$filter_project : ''; ?>" class="btn btn-outline-secondary <?php echo ($filter_status === 'Pending') ? 'active text-warning' : 'text-light'; ?>">Pending</a>
                <a href="tasks.php?status=In Progress<?php echo $filter_project ? '&project_id='.$filter_project : ''; ?>" class="btn btn-outline-secondary <?php echo ($filter_status === 'In Progress') ? 'active text-warning' : 'text-light'; ?>">In Progress</a>
                <a href="tasks.php?status=In Review<?php echo $filter_project ? '&project_id='.$filter_project : ''; ?>" class="btn btn-outline-secondary <?php echo ($filter_status === 'In Review') ? 'active text-warning' : 'text-light'; ?>">In Review</a>
                <a href="tasks.php?status=Completed<?php echo $filter_project ? '&project_id='.$filter_project : ''; ?>" class="btn btn-outline-secondary <?php echo ($filter_status === 'Completed') ? 'active text-warning' : 'text-light'; ?>">Completed</a>
            </div>
        </div>

        <?php if (empty($tasks_list)): ?>
            <div class="text-center py-5">
                <i class="bi bi-check2-circle text-success fs-1 mb-2 d-block"></i>
                <h5 class="text-white fw-bold">No tasks found matching this filter!</h5>
                <p class="text-secondary small">You have completed all your tasks or no tasks have been assigned yet.</p>
                <a href="tasks.php?status=all" class="btn btn-sm btn-outline-warning">View All Tasks</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table admin-table align-middle">
                    <thead>
                        <tr>
                            <th>Task & Project</th>
                            <th>Priority</th>
                            <th>Deadline & Countdown</th>
                            <th>Current Status</th>
                            <th>Update Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks_list as $t): ?>
                            <tr>
                                <td style="max-width: 320px;">
                                    <strong class="text-white d-block"><?php echo e($t['title']); ?></strong>
                                    <span class="badge bg-dark border border-secondary text-warning small"><?php echo e($t['project_code']); ?></span>
                                    <small class="text-muted ms-1"><?php echo e($t['project_title']); ?></small>
                                    <?php if (!empty($t['description'])): ?>
                                        <p class="text-secondary small mb-0 mt-1" style="font-size:12px; line-height: 1.5;"><?php echo e($t['description']); ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($t['drive_link']) && $t['drive_link'] !== '#'): ?>
                                        <a href="<?php echo e($t['drive_link']); ?>" target="_blank" class="small text-info text-decoration-none d-block mt-1">
                                            <i class="bi bi-folder-fill me-1"></i> Raw Footage Link
                                        </a>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge priority-badge-<?php echo strtolower($t['priority']); ?> py-1 px-2">
                                        <?php echo e($t['priority']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                    $dl = strtotime($t['deadline']);
                                    $diff = ceil(($dl - time()) / 86400);
                                    ?>
                                    <div class="small fw-bold <?php echo ($diff < 0 && $t['status'] !== 'Completed') ? 'text-danger' : 'text-light'; ?>">
                                        <?php echo date("M d, Y • g:i A", $dl); ?>
                                    </div>
                                    <?php if ($t['status'] !== 'Completed'): ?>
                                        <small class="text-muted" style="font-size:11px;">
                                            <?php 
                                            if ($diff < 0) echo abs($diff) . " days overdue";
                                            elseif ($diff == 0) echo "Due today!";
                                            else echo $diff . " days left";
                                            ?>
                                        </small>
                                    <?php else: ?>
                                        <small class="text-success" style="font-size:11px;">Completed</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge status-badge-<?php echo strtolower(str_replace(' ', '', $t['status'])); ?> py-1 px-2">
                                        <?php echo e($t['status']); ?>
                                    </span>
                                    <?php if (!empty($t['my_last_submission'])): ?>
                                        <a href="<?php echo e($t['my_last_submission']); ?>" target="_blank" class="small text-info d-block mt-1 text-decoration-none" style="font-size:11px;">
                                            <i class="bi bi-link-45deg"></i> Submitted Work
                                        </a>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <!-- Quick status change form -->
                                    <form method="POST" action="tasks.php" class="d-flex align-items-center gap-1">
                                        <input type="hidden" name="task_id" value="<?php echo $t['id']; ?>">
                                        <select name="new_status" class="form-select form-select-sm" style="font-size:12px; width:130px; background:rgba(2,20,28,0.9); color:#fff; border-color:rgba(247,185,20,0.3);">
                                            <option value="Pending" <?php echo ($t['status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                            <option value="In Progress" <?php echo ($t['status'] === 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                                            <option value="In Review" <?php echo ($t['status'] === 'In Review') ? 'selected' : ''; ?>>In Review</option>
                                            <option value="Completed" <?php echo ($t['status'] === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                                        </select>
                                        <button type="submit" name="update_task_status" class="btn btn-sm btn-outline-warning py-1 px-2" style="font-size:12px;">
                                            Update
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <a href="submit_work.php?task_id=<?php echo $t['id']; ?>" class="btn btn-sm btn-warning fw-bold py-1 px-3" style="font-size:12px;">
                                        <i class="bi bi-cloud-arrow-up me-1"></i> Submit Work
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
