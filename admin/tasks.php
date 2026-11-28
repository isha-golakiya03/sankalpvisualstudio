<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_admin_auth();

$alert_msg = "";
$alert_type = "success";

// Ensure tasks table exists
if (isset($conn) && $conn instanceof mysqli) {
    $tbl_check = @mysqli_query($conn, "SHOW TABLES LIKE 'tasks'");
    if (!$tbl_check || mysqli_num_rows($tbl_check) === 0) {
        $create_sql = "CREATE TABLE IF NOT EXISTS `tasks` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `project_id` int(11) NOT NULL,
          `employee_id` int(11) NOT NULL,
          `title` varchar(150) NOT NULL,
          `description` text DEFAULT NULL,
          `priority` enum('Low','Medium','High','Urgent') NOT NULL DEFAULT 'Medium',
          `status` enum('Pending','In Progress','In Review','Completed') NOT NULL DEFAULT 'Pending',
          `deadline` datetime DEFAULT NULL,
          `completed_at` datetime DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        @mysqli_query($conn, $create_sql);
    }
}

// Handle Delete Task
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id']) && isset($conn) && $conn instanceof mysqli) {
    $id = intval($_GET['id']);
    $stmt = mysqli_prepare($conn, "DELETE FROM tasks WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $alert_msg = "Task #$id deleted successfully.";
        } else {
            $alert_msg = "Error deleting task: " . mysqli_error($conn);
            $alert_type = "danger";
        }
        mysqli_stmt_close($stmt);
    }
}

// Handle Quick Status Mark (e.g. Mark Completed / Approve Work)
if (isset($_GET['action']) && $_GET['action'] === 'mark_completed' && isset($_GET['id']) && isset($conn) && $conn instanceof mysqli) {
    $id = intval($_GET['id']);
    $stmt = mysqli_prepare($conn, "UPDATE tasks SET status = 'Completed', completed_at = NOW() WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $alert_msg = "Task #$id marked as Completed!";
        }
        mysqli_stmt_close($stmt);
    }
}

// Handle Add / Edit Task
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_task']) && isset($conn) && $conn instanceof mysqli) {
    $task_id     = intval($_POST['task_id'] ?? 0);
    $project_id  = intval($_POST['project_id'] ?? 0);
    $employee_id = intval($_POST['employee_id'] ?? 0);
    $title       = sanitize_text($_POST['title'] ?? '');
    $description = sanitize_text($_POST['description'] ?? '');
    $priority    = sanitize_text($_POST['priority'] ?? 'Medium');
    $status      = sanitize_text($_POST['status'] ?? 'Pending');
    $deadline    = sanitize_text($_POST['deadline'] ?? date('Y-m-d H:i:s', strtotime('+3 days')));

    if ($project_id <= 0 || $employee_id <= 0 || empty($title)) {
        $alert_msg = "Project, Assigned Editor, and Task Title are required.";
        $alert_type = "danger";
    } else {
        $completed_at = ($status === 'Completed') ? date('Y-m-d H:i:s') : null;

        if ($task_id > 0) {
            // Update
            $stmt = mysqli_prepare($conn, "UPDATE tasks SET project_id = ?, employee_id = ?, title = ?, description = ?, priority = ?, status = ?, deadline = ?, completed_at = ? WHERE id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "iissssssi", $project_id, $employee_id, $title, $description, $priority, $status, $deadline, $completed_at, $task_id);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_msg = "Task #$task_id updated successfully!";
                } else {
                    $alert_msg = "Database update error: " . mysqli_error($conn);
                    $alert_type = "danger";
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            // Insert
            $stmt = mysqli_prepare($conn, "INSERT INTO tasks (project_id, employee_id, title, description, priority, status, deadline, completed_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "iissssss", $project_id, $employee_id, $title, $description, $priority, $status, $deadline, $completed_at);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_msg = "New task assigned to editor successfully!";
                } else {
                    $alert_msg = "Database error: " . mysqli_error($conn);
                    $alert_type = "danger";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Edit lookup
$edit_task = null;
if (isset($_GET['edit']) && isset($conn) && $conn instanceof mysqli) {
    $edit_id = intval($_GET['edit']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM tasks WHERE id = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $edit_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $edit_task = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
}

// Fetch active projects for dropdown
$projects_list = [];
if (isset($conn) && $conn instanceof mysqli) {
    $res = @mysqli_query($conn, "SELECT id, project_code, title FROM projects ORDER BY id DESC");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $projects_list[] = $r;
        }
    }
}

// Fetch active employees for dropdown
$employees_list = [];
if (isset($conn) && $conn instanceof mysqli) {
    $res = @mysqli_query($conn, "SELECT id, name, designation FROM employees WHERE status = 'Active' ORDER BY name ASC");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $employees_list[] = $r;
        }
    }
}

// Filters
$filter_project  = intval($_GET['project_id'] ?? 0);
$filter_employee = intval($_GET['employee_id'] ?? 0);
$filter_status   = trim($_GET['status'] ?? 'all');
$filter_priority = trim($_GET['priority'] ?? 'all');

$tasks_list = [];
if (isset($conn) && $conn instanceof mysqli) {
    $sql = "SELECT t.*, p.title as project_title, p.project_code, e.name as editor_name,
            (SELECT COUNT(*) FROM task_updates WHERE task_id = t.id) as updates_count,
            (SELECT submission_link FROM task_updates WHERE task_id = t.id AND submission_link IS NOT NULL ORDER BY id DESC LIMIT 1) as latest_link,
            (SELECT notes FROM task_updates WHERE task_id = t.id ORDER BY id DESC LIMIT 1) as latest_notes
            FROM tasks t 
            LEFT JOIN projects p ON t.project_id = p.id 
            LEFT JOIN employees e ON t.employee_id = e.id 
            WHERE 1=1";
    if ($filter_project > 0) $sql .= " AND t.project_id = $filter_project";
    if ($filter_employee > 0) $sql .= " AND t.employee_id = $filter_employee";
    if ($filter_status !== 'all' && in_array($filter_status, ['Pending', 'In Progress', 'In Review', 'Completed'], true)) {
        $sql .= " AND t.status = '$filter_status'";
    }
    if ($filter_priority !== 'all' && in_array($filter_priority, ['Urgent', 'High', 'Medium', 'Low'], true)) {
        $sql .= " AND t.priority = '$filter_priority'";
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
    <title>Assign & Track Tasks | Sankalp Visual Studio Admin</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../assets/images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background: #02141c; min-height: 100vh;">

<!-- Admin Topbar -->
<nav class="navbar navbar-dark bg-dark px-3 py-3" style="background:#031a24 !important; border-bottom: 1px solid rgba(255,255,255,0.08);">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
            <img src="../assets/images/logo.png" alt="Sankalp Visual Studio" style="width:36px;height:36px;border-radius:50%;background:#ffffff;padding:2px;">
            <span class="fw-bold fs-6">Sankalp Admin Console</span>
        </a>

        <div class="d-flex align-items-center gap-3">
            <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-lg-5 py-4">
    <!-- Admin Subnav -->
    <div class="d-flex gap-2 flex-wrap mb-4 pb-2 border-bottom border-secondary">
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-speedometer2 me-1"></i> Dashboard
        </a>
        <a href="employees.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-people-fill me-1"></i> Employees
        </a>
        <a href="projects.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-kanban-fill me-1"></i> Projects
        </a>
        <a href="tasks.php" class="btn btn-sm btn-primary-orange">
            <i class="bi bi-check2-square me-1"></i> Tasks
        </a>
        <a href="testimonials.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-star-fill me-1"></i> Client Reviews
        </a>
        <a href="messages.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-envelope me-1"></i> Enquiries
        </a>
        <a href="portfolio.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-collection-play me-1"></i> Portfolio
        </a>
        <a href="services.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-film me-1"></i> Services
        </a>
        <a href="pricing.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-tags me-1"></i> Pricing
        </a>
    </div>

    <?php if (!empty($alert_msg)): ?>
        <div class="alert alert-<?php echo $alert_type; ?> bg-dark border-<?php echo $alert_type; ?> text-<?php echo $alert_type; ?> p-3 mb-4 rounded-3">
            <i class="bi bi-check-circle me-1"></i> <?php echo e($alert_msg); ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Left: Assign / Edit Task Form -->
        <div class="col-lg-4">
            <div class="custom-card p-4">
                <h5 class="fw-bold text-white mb-3">
                    <?php echo $edit_task ? 'Edit Task #' . $edit_task['id'] : 'Assign New Editing Task'; ?>
                </h5>

                <form method="POST" action="tasks.php">
                    <input type="hidden" name="task_id" value="<?php echo $edit_task['id'] ?? 0; ?>">

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Associated Project *</label>
                        <select name="project_id" class="form-select" required>
                            <option value="">-- Choose Client Project --</option>
                            <?php foreach ($projects_list as $prj): ?>
                                <option value="<?php echo $prj['id']; ?>" <?php echo (($edit_task['project_id'] ?? $filter_project) == $prj['id']) ? 'selected' : ''; ?>>
                                    [<?php echo e($prj['project_code']); ?>] <?php echo e($prj['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Assign To Video Editor *</label>
                        <select name="employee_id" class="form-select" required>
                            <option value="">-- Choose Team Member --</option>
                            <?php foreach ($employees_list as $emp): ?>
                                <option value="<?php echo $emp['id']; ?>" <?php echo (($edit_task['employee_id'] ?? $filter_employee) == $emp['id']) ? 'selected' : ''; ?>>
                                    <?php echo e($emp['name']); ?> (<?php echo e($emp['designation']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Task Title *</label>
                        <input type="text" name="title" class="form-control" required value="<?php echo e($edit_task['title'] ?? ''); ?>" placeholder="e.g. Kinetic Subtitles & Trending Audio Sync">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-secondary small">Priority</label>
                            <select name="priority" class="form-select">
                                <option value="Urgent" <?php echo (($edit_task['priority'] ?? '') === 'Urgent') ? 'selected' : ''; ?>>Urgent (High Speed)</option>
                                <option value="High" <?php echo (($edit_task['priority'] ?? '') === 'High') ? 'selected' : ''; ?>>High</option>
                                <option value="Medium" <?php echo (($edit_task['priority'] ?? 'Medium') === 'Medium') ? 'selected' : ''; ?>>Medium</option>
                                <option value="Low" <?php echo (($edit_task['priority'] ?? '') === 'Low') ? 'selected' : ''; ?>>Low</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-secondary small">Status</label>
                            <select name="status" class="form-select">
                                <option value="Pending" <?php echo (($edit_task['status'] ?? 'Pending') === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="In Progress" <?php echo (($edit_task['status'] ?? '') === 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                                <option value="In Review" <?php echo (($edit_task['status'] ?? '') === 'In Review') ? 'selected' : ''; ?>>In Review</option>
                                <option value="Completed" <?php echo (($edit_task['status'] ?? '') === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Deadline (Date & Time) *</label>
                        <input type="datetime-local" name="deadline" class="form-control" required value="<?php echo !empty($edit_task['deadline']) ? date('Y-m-d\TH:i', strtotime($edit_task['deadline'])) : date('Y-m-d\TH:i', strtotime('+3 days')); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Task Description & Instructions</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="Specify cut pacing, LUT to use, audio ducking, render settings..."><?php echo e($edit_task['description'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" name="save_task" class="btn-primary-orange w-100 py-2">
                        <span><?php echo $edit_task ? 'Update Task' : 'Assign Task to Editor'; ?></span>
                    </button>

                    <?php if ($edit_task): ?>
                        <a href="tasks.php" class="btn btn-sm btn-outline-secondary w-100 mt-2">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Right: Tasks List & Deliverables Review -->
        <div class="col-lg-8">
            <div class="custom-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-white mb-0">Task Assignment Queue (<?php echo count($tasks_list); ?> Tasks)</h5>
                        <small class="text-secondary">Assigned workflows, editor submissions & deliverable previews</small>
                    </div>

                    <!-- Status Filters -->
                    <div class="btn-group btn-group-sm">
                        <a href="tasks.php?status=all" class="btn btn-outline-secondary <?php echo ($filter_status === 'all') ? 'active text-warning' : 'text-light'; ?>">All</a>
                        <a href="tasks.php?status=Pending" class="btn btn-outline-secondary <?php echo ($filter_status === 'Pending') ? 'active text-warning' : 'text-light'; ?>">Pending</a>
                        <a href="tasks.php?status=In Progress" class="btn btn-outline-secondary <?php echo ($filter_status === 'In Progress') ? 'active text-warning' : 'text-light'; ?>">In Progress</a>
                        <a href="tasks.php?status=In Review" class="btn btn-outline-secondary <?php echo ($filter_status === 'In Review') ? 'active text-warning' : 'text-light'; ?>">In Review</a>
                        <a href="tasks.php?status=Completed" class="btn btn-outline-secondary <?php echo ($filter_status === 'Completed') ? 'active text-warning' : 'text-light'; ?>">Completed</a>
                    </div>
                </div>

                <?php if (empty($tasks_list)): ?>
                    <p class="text-secondary small my-4 text-center">No tasks match the active filter criteria.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table admin-table align-middle">
                            <thead>
                                <tr>
                                    <th>Task & Project</th>
                                    <th>Assigned Editor</th>
                                    <th>Priority</th>
                                    <th>Deadline</th>
                                    <th>Status & Submissions</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasks_list as $t): ?>
                                    <tr>
                                        <td>
                                            <strong class="text-white d-block"><?php echo e($t['title']); ?></strong>
                                            <span class="badge bg-dark border border-secondary text-warning small"><?php echo e($t['project_code'] ?? 'PRJ'); ?></span>
                                            <small class="text-muted ms-1"><?php echo e($t['project_title']); ?></small>
                                            <?php if (!empty($t['description'])): ?>
                                                <p class="text-secondary small mb-0 mt-1" style="font-size:12px;"><?php echo e($t['description']); ?></p>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong class="text-light small d-block"><?php echo e($t['editor_name'] ?? 'Unassigned'); ?></strong>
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
                                                <?php echo date("M d, g:i A", $dl); ?>
                                            </div>
                                            <?php if ($t['status'] !== 'Completed'): ?>
                                                <small class="text-muted" style="font-size:11px;">
                                                    <?php 
                                                    if ($diff < 0) echo abs($diff) . "d overdue";
                                                    elseif ($diff == 0) echo "Due today!";
                                                    else echo $diff . "d left";
                                                    ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge status-badge-<?php echo strtolower(str_replace(' ', '', $t['status'])); ?> py-1 px-2 d-block text-center mb-1">
                                                <?php echo e($t['status']); ?>
                                            </span>

                                            <!-- Deliverables submitted by editor -->
                                            <?php if (!empty($t['latest_link'])): ?>
                                                <a href="<?php echo e($t['latest_link']); ?>" target="_blank" class="btn btn-sm btn-outline-info py-0 px-2 d-block text-truncate" style="font-size:11px;" title="<?php echo e($t['latest_notes']); ?>">
                                                    <i class="bi bi-play-circle me-1"></i> Preview Work
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                <?php if ($t['status'] !== 'Completed'): ?>
                                                    <a href="tasks.php?action=mark_completed&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-success py-0 px-2" style="font-size:12px;">
                                                        <i class="bi bi-check-lg me-1"></i> Approve
                                                    </a>
                                                <?php endif; ?>
                                                <a href="tasks.php?edit=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-warning py-0 px-2" style="font-size:12px;">
                                                    Edit
                                                </a>
                                                <a href="tasks.php?action=delete&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size:12px;" onclick="return confirm('Delete task #<?php echo $t['id']; ?>?');">
                                                    Delete
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
