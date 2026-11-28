<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_admin_auth();

$alert_msg = "";
$alert_type = "success";

// Ensure projects table exists
if (isset($conn) && $conn instanceof mysqli) {
    $tbl_check = @mysqli_query($conn, "SHOW TABLES LIKE 'projects'");
    if (!$tbl_check || mysqli_num_rows($tbl_check) === 0) {
        $create_sql = "CREATE TABLE IF NOT EXISTS `projects` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `project_code` varchar(30) NOT NULL UNIQUE,
          `title` varchar(150) NOT NULL,
          `client_name` varchar(100) NOT NULL,
          `client_email` varchar(100) DEFAULT NULL,
          `client_phone` varchar(30) DEFAULT NULL,
          `service_type` varchar(100) NOT NULL DEFAULT 'Reel Editing Services in Surat',
          `description` text DEFAULT NULL,
          `budget` varchar(50) DEFAULT NULL,
          `assigned_employee_id` int(11) DEFAULT NULL,
          `status` enum('Pending','In Progress','In Review','Completed','On Hold') NOT NULL DEFAULT 'In Progress',
          `progress_percent` int(3) NOT NULL DEFAULT 0,
          `start_date` date DEFAULT NULL,
          `deadline` date DEFAULT NULL,
          `drive_link` varchar(255) DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        @mysqli_query($conn, $create_sql);
    }
}

// Handle Delete Project
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id']) && isset($conn) && $conn instanceof mysqli) {
    $id = intval($_GET['id']);
    $stmt = mysqli_prepare($conn, "DELETE FROM projects WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $alert_msg = "Project #$id deleted successfully.";
        } else {
            $alert_msg = "Error deleting project: " . mysqli_error($conn);
            $alert_type = "danger";
        }
        mysqli_stmt_close($stmt);
    }
}

// Handle Add / Edit Project
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_project']) && isset($conn) && $conn instanceof mysqli) {
    $proj_id          = intval($_POST['proj_id'] ?? 0);
    $project_code     = sanitize_text($_POST['project_code'] ?? '');
    $title            = sanitize_text($_POST['title'] ?? '');
    $client_name      = sanitize_text($_POST['client_name'] ?? '');
    $client_email     = sanitize_text($_POST['client_email'] ?? '');
    $client_phone     = sanitize_text($_POST['client_phone'] ?? '');
    $service_type     = sanitize_text($_POST['service_type'] ?? 'Reel Editing Services in Surat');
    $description      = sanitize_text($_POST['description'] ?? '');
    $budget           = sanitize_text($_POST['budget'] ?? '₹15,000');
    $assigned_emp_id  = intval($_POST['assigned_employee_id'] ?? 0);
    $status           = sanitize_text($_POST['status'] ?? 'In Progress');
    $progress_percent = intval($_POST['progress_percent'] ?? 0);
    $start_date       = sanitize_text($_POST['start_date'] ?? date('Y-m-d'));
    $deadline         = sanitize_text($_POST['deadline'] ?? date('Y-m-d', strtotime('+7 days')));
    $drive_link       = safe_url($_POST['drive_link'] ?? '', '#');

    if ($assigned_emp_id <= 0) $assigned_emp_id = null;
    if ($progress_percent < 0) $progress_percent = 0;
    if ($progress_percent > 100) $progress_percent = 100;

    if (empty($project_code) || empty($title) || empty($client_name)) {
        $alert_msg = "Project Code, Title, and Client Name are required.";
        $alert_type = "danger";
    } else {
        if ($proj_id > 0) {
            // Update
            $stmt = mysqli_prepare($conn, "UPDATE projects SET project_code = ?, title = ?, client_name = ?, client_email = ?, client_phone = ?, service_type = ?, description = ?, budget = ?, assigned_employee_id = ?, status = ?, progress_percent = ?, start_date = ?, deadline = ?, drive_link = ? WHERE id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssssssssisisssi", $project_code, $title, $client_name, $client_email, $client_phone, $service_type, $description, $budget, $assigned_emp_id, $status, $progress_percent, $start_date, $deadline, $drive_link, $proj_id);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_msg = "Project " . e($title) . " updated successfully!";
                } else {
                    $alert_msg = "Database error: " . mysqli_error($conn);
                    $alert_type = "danger";
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            // Insert
            $stmt = mysqli_prepare($conn, "INSERT INTO projects (project_code, title, client_name, client_email, client_phone, service_type, description, budget, assigned_employee_id, status, progress_percent, start_date, deadline, drive_link) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssssssssisisss", $project_code, $title, $client_name, $client_email, $client_phone, $service_type, $description, $budget, $assigned_emp_id, $status, $progress_percent, $start_date, $deadline, $drive_link);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_msg = "New client project " . e($title) . " registered successfully!";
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
$edit_proj = null;
if (isset($_GET['edit']) && isset($conn) && $conn instanceof mysqli) {
    $edit_id = intval($_GET['edit']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM projects WHERE id = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $edit_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $edit_proj = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
}

// Fetch active employees for assignment dropdown
$active_employees = [];
if (isset($conn) && $conn instanceof mysqli) {
    $res = @mysqli_query($conn, "SELECT id, name, designation FROM employees WHERE status = 'Active' ORDER BY name ASC");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $active_employees[] = $r;
        }
    }
}

// Fetch projects with filter
$filter_status = trim($_GET['status'] ?? 'all');
$projects_list = [];
if (isset($conn) && $conn instanceof mysqli) {
    $sql = "SELECT p.*, e.name as editor_name,
            (SELECT COUNT(*) FROM tasks WHERE project_id = p.id) as total_tasks,
            (SELECT COUNT(*) FROM tasks WHERE project_id = p.id AND status = 'Completed') as completed_tasks
            FROM projects p 
            LEFT JOIN employees e ON p.assigned_employee_id = e.id 
            WHERE 1=1";
    if ($filter_status !== 'all' && in_array($filter_status, ['Pending', 'In Progress', 'In Review', 'Completed', 'On Hold'], true)) {
        $sql .= " AND p.status = '$filter_status'";
    }
    $sql .= " ORDER BY p.id DESC";
    $res = @mysqli_query($conn, $sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $projects_list[] = $row;
        }
    }
}

$next_proj_code = "PRJ-" . date('Y') . "-" . str_pad((count($projects_list) + 1), 3, "0", STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Progress Tracking | Sankalp Visual Studio Admin</title>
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
        <a href="projects.php" class="btn btn-sm btn-primary-orange">
            <i class="bi bi-kanban-fill me-1"></i> Projects
        </a>
        <a href="tasks.php" class="btn btn-sm btn-outline-secondary text-light">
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
        <!-- Left: Add/Edit Project Form -->
        <div class="col-lg-4">
            <div class="custom-card p-4">
                <h5 class="fw-bold text-white mb-3">
                    <?php echo $edit_proj ? 'Edit Project: ' . e($edit_proj['project_code']) : 'Create New Client Project'; ?>
                </h5>

                <form method="POST" action="projects.php">
                    <input type="hidden" name="proj_id" value="<?php echo $edit_proj['id'] ?? 0; ?>">

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Project Code *</label>
                        <input type="text" name="project_code" class="form-control" required value="<?php echo e($edit_proj['project_code'] ?? $next_proj_code); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Project Campaign Title *</label>
                        <input type="text" name="title" class="form-control" required value="<?php echo e($edit_proj['title'] ?? ''); ?>" placeholder="e.g. Surat Diamond Craft 15 Reels">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Client / Brand Name *</label>
                        <input type="text" name="client_name" class="form-control" required value="<?php echo e($edit_proj['client_name'] ?? ''); ?>" placeholder="e.g. Apex Realty Surat">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-secondary small">Client Phone</label>
                            <input type="text" name="client_phone" class="form-control" value="<?php echo e($edit_proj['client_phone'] ?? ''); ?>" placeholder="09274253388">
                        </div>
                        <div class="col-6">
                            <label class="form-label text-secondary small">Budget</label>
                            <input type="text" name="budget" class="form-control" value="<?php echo e($edit_proj['budget'] ?? '₹24,999'); ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Service Type</label>
                        <select name="service_type" class="form-select">
                            <option value="Reel Editing Services in Surat" <?php echo (($edit_proj['service_type'] ?? '') === 'Reel Editing Services in Surat') ? 'selected' : ''; ?>>Reel Editing Services in Surat</option>
                            <option value="AI Ads & Direct Response Creatives" <?php echo (($edit_proj['service_type'] ?? '') === 'AI Ads & Direct Response Creatives') ? 'selected' : ''; ?>>AI Ads & Direct Response Creatives</option>
                            <option value="Professional Video Editing (4K)" <?php echo (($edit_proj['service_type'] ?? '') === 'Professional Video Editing (4K)') ? 'selected' : ''; ?>>Professional Video Editing (4K)</option>
                            <option value="AI Film Making & Concept Videos" <?php echo (($edit_proj['service_type'] ?? '') === 'AI Film Making & Concept Videos') ? 'selected' : ''; ?>>AI Film Making & Concept Videos</option>
                            <option value="Video Shooting & On-Site Production" <?php echo (($edit_proj['service_type'] ?? '') === 'Video Shooting & On-Site Production') ? 'selected' : ''; ?>>Video Shooting & On-Site Production</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Assign Lead Video Editor</label>
                        <select name="assigned_employee_id" class="form-select">
                            <option value="0">-- Select Team Member --</option>
                            <?php foreach ($active_employees as $emp): ?>
                                <option value="<?php echo $emp['id']; ?>" <?php echo (($edit_proj['assigned_employee_id'] ?? 0) == $emp['id']) ? 'selected' : ''; ?>>
                                    <?php echo e($emp['name']); ?> (<?php echo e($emp['designation']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-secondary small">Status</label>
                            <select name="status" class="form-select">
                                <option value="Pending" <?php echo (($edit_proj['status'] ?? '') === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="In Progress" <?php echo (($edit_proj['status'] ?? 'In Progress') === 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                                <option value="In Review" <?php echo (($edit_proj['status'] ?? '') === 'In Review') ? 'selected' : ''; ?>>In Review</option>
                                <option value="Completed" <?php echo (($edit_proj['status'] ?? '') === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                                <option value="On Hold" <?php echo (($edit_proj['status'] ?? '') === 'On Hold') ? 'selected' : ''; ?>>On Hold</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-secondary small">Progress (0 - 100%)</label>
                            <input type="number" name="progress_percent" class="form-control" min="0" max="100" value="<?php echo (int)($edit_proj['progress_percent'] ?? 0); ?>">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-secondary small">Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="<?php echo e($edit_proj['start_date'] ?? date('Y-m-d')); ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label text-secondary small">Deadline *</label>
                            <input type="date" name="deadline" class="form-control" required value="<?php echo e($edit_proj['deadline'] ?? date('Y-m-d', strtotime('+7 days'))); ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Raw Footage Google Drive Link</label>
                        <input type="url" name="drive_link" class="form-control" value="<?php echo e($edit_proj['drive_link'] ?? ''); ?>" placeholder="https://drive.google.com/drive/folders/...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Project Scope & Deliverables</label>
                        <textarea name="description" rows="2" class="form-control" placeholder="Target aspect ratio, color style, music mood..."><?php echo e($edit_proj['description'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" name="save_project" class="btn-primary-orange w-100 py-2">
                        <span><?php echo $edit_proj ? 'Save Changes' : 'Create Client Project'; ?></span>
                    </button>

                    <?php if ($edit_proj): ?>
                        <a href="projects.php" class="btn btn-sm btn-outline-secondary w-100 mt-2">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Right: Projects Table & Progress Tracking -->
        <div class="col-lg-8">
            <div class="custom-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-white mb-0">Production Board (<?php echo count($projects_list); ?> Projects)</h5>
                        <small class="text-secondary">Track real-time progress, deadlines & assigned editors</small>
                    </div>

                    <!-- Status Filter Tabs -->
                    <div class="btn-group btn-group-sm">
                        <a href="projects.php?status=all" class="btn btn-outline-secondary <?php echo ($filter_status === 'all') ? 'active text-warning' : 'text-light'; ?>">All</a>
                        <a href="projects.php?status=In Progress" class="btn btn-outline-secondary <?php echo ($filter_status === 'In Progress') ? 'active text-warning' : 'text-light'; ?>">In Progress</a>
                        <a href="projects.php?status=In Review" class="btn btn-outline-secondary <?php echo ($filter_status === 'In Review') ? 'active text-warning' : 'text-light'; ?>">In Review</a>
                        <a href="projects.php?status=Completed" class="btn btn-outline-secondary <?php echo ($filter_status === 'Completed') ? 'active text-warning' : 'text-light'; ?>">Completed</a>
                    </div>
                </div>

                <?php if (empty($projects_list)): ?>
                    <p class="text-secondary small my-4 text-center">No projects found. Create one using the form on the left.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table admin-table align-middle">
                            <thead>
                                <tr>
                                    <th>Project & Client</th>
                                    <th>Assigned Lead</th>
                                    <th>Progress</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projects_list as $p): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-dark border border-warning text-warning small"><?php echo e($p['project_code']); ?></span>
                                            <strong class="text-white d-block mt-1"><?php echo e($p['title']); ?></strong>
                                            <small class="text-muted d-block"><?php echo e($p['client_name']); ?> • <span class="text-warning"><?php echo e($p['budget']); ?></span></small>
                                            <?php if (!empty($p['drive_link']) && $p['drive_link'] !== '#'): ?>
                                                <a href="<?php echo e($p['drive_link']); ?>" target="_blank" class="small text-info text-decoration-none">
                                                    <i class="bi bi-google-play me-1"></i> Raw Footage Link
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong class="text-light small d-block"><?php echo e($p['editor_name'] ?? 'Unassigned'); ?></strong>
                                            <small class="text-secondary"><?php echo (int)$p['completed_tasks']; ?> / <?php echo (int)$p['total_tasks']; ?> Tasks Done</small>
                                        </td>
                                        <td style="min-width: 140px;">
                                            <div class="d-flex justify-content-between small text-secondary mb-1">
                                                <span>Completion</span>
                                                <strong class="text-warning"><?php echo (int)$p['progress_percent']; ?>%</strong>
                                            </div>
                                            <div class="progress progress-svs">
                                                <div class="progress-bar" style="width: <?php echo (int)$p['progress_percent']; ?>%;"></div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php 
                                            $deadline_time = strtotime($p['deadline']);
                                            $diff_days = ceil(($deadline_time - time()) / 86400);
                                            ?>
                                            <div class="small fw-bold <?php echo ($diff_days < 0) ? 'text-danger' : (($diff_days <= 2) ? 'text-warning' : 'text-light'); ?>">
                                                <?php echo date("M d, Y", $deadline_time); ?>
                                            </div>
                                            <small class="text-muted" style="font-size:11px;">
                                                <?php 
                                                if ($diff_days < 0) echo abs($diff_days) . " days overdue";
                                                elseif ($diff_days == 0) echo "Due today!";
                                                else echo $diff_days . " days left";
                                                ?>
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge status-badge-<?php echo strtolower(str_replace(' ', '', $p['status'])); ?> py-1 px-2">
                                                <?php echo e($p['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                <a href="tasks.php?project_id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-info py-0 px-2" style="font-size:12px;">
                                                    <i class="bi bi-list-check me-1"></i> Tasks
                                                </a>
                                                <a href="projects.php?edit=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-warning py-0 px-2" style="font-size:12px;">
                                                    Edit
                                                </a>
                                                <a href="projects.php?action=delete&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size:12px;" onclick="return confirm('Delete project <?php echo e($p['title']); ?>? Associated tasks will also be deleted.');">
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
