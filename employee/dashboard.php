<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_employee_auth();

$emp_id = (int)$_SESSION['employee_id'];

// Fetch employee profile details
$employee = null;
if (isset($conn) && $conn instanceof mysqli) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM employees WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $emp_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $employee = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
}

// Fetch metrics
$total_assigned_projects = 0;
$total_tasks             = 0;
$pending_tasks           = 0;
$in_progress_tasks       = 0;
$in_review_tasks         = 0;
$completed_tasks         = 0;
$urgent_tasks            = 0;

$my_active_tasks = [];
$my_projects     = [];
$recent_updates  = [];

if (isset($conn) && $conn instanceof mysqli) {
    // Projects count
    $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM projects WHERE assigned_employee_id = $emp_id");
    if ($res) { $r = mysqli_fetch_assoc($res); $total_assigned_projects = (int)$r['count']; }

    // Task counts
    $res = @mysqli_query($conn, "SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress,
        SUM(CASE WHEN status = 'In Review' THEN 1 ELSE 0 END) as in_review,
        SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed,
        SUM(CASE WHEN priority = 'Urgent' AND status != 'Completed' THEN 1 ELSE 0 END) as urgent
        FROM tasks WHERE employee_id = $emp_id");
    if ($res) {
        $r = mysqli_fetch_assoc($res);
        $total_tasks       = (int)($r['total'] ?? 0);
        $pending_tasks     = (int)($r['pending'] ?? 0);
        $in_progress_tasks = (int)($r['in_progress'] ?? 0);
        $in_review_tasks   = (int)($r['in_review'] ?? 0);
        $completed_tasks   = (int)($r['completed'] ?? 0);
        $urgent_tasks      = (int)($r['urgent'] ?? 0);
    }

    // Active tasks (urgent/pending/progress/review)
    $stmt = mysqli_prepare($conn, "SELECT t.*, p.title as project_title, p.project_code, p.drive_link 
                                   FROM tasks t 
                                   LEFT JOIN projects p ON t.project_id = p.id 
                                   WHERE t.employee_id = ? AND t.status != 'Completed' 
                                   ORDER BY FIELD(t.priority, 'Urgent', 'High', 'Medium', 'Low'), t.deadline ASC LIMIT 6");
    mysqli_stmt_bind_param($stmt, "i", $emp_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $my_active_tasks[] = $row;
    }
    mysqli_stmt_close($stmt);

    // Active projects
    $stmt = mysqli_prepare($conn, "SELECT * FROM projects WHERE assigned_employee_id = ? ORDER BY deadline ASC LIMIT 3");
    mysqli_stmt_bind_param($stmt, "i", $emp_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $my_projects[] = $row;
    }
    mysqli_stmt_close($stmt);

    // Recent work updates
    $stmt = mysqli_prepare($conn, "SELECT u.*, t.title as task_title 
                                   FROM task_updates u 
                                   LEFT JOIN tasks t ON u.task_id = t.id 
                                   WHERE u.employee_id = ? 
                                   ORDER BY u.id DESC LIMIT 4");
    mysqli_stmt_bind_param($stmt, "i", $emp_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $recent_updates[] = $row;
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Workspace Dashboard | Sankalp Visual Studio</title>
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
            <img src="../assets/images/logo.png" alt="Sankalp Visual Studio" style="width:36px;height:36px;border-radius:50%;background:#ffffff;padding:2px;border:1px solid var(--gold);">
            <div>
                <span class="fw-bold fs-6 d-block">Sankalp Editor Workspace</span>
                <span class="small text-warning" style="font-size:11px;">Surat HQ • Creative Staff Portal</span>
            </div>
        </a>

        <div class="d-flex align-items-center gap-3">
            <a href="../index.php" target="_blank" class="btn btn-sm btn-outline-secondary text-light">
                <i class="bi bi-box-arrow-up-right me-1"></i> Live Website
            </a>
            <div class="d-none d-md-flex align-items-center gap-2">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--gold);color:#02141c;font-weight:bold;display:flex;align-items:center;justify-content:center;">
                    <?php echo strtoupper(substr($_SESSION['employee_name'] ?? 'E', 0, 1)); ?>
                </div>
                <div>
                    <span class="text-white small fw-bold d-block"><?php echo e($_SESSION['employee_name']); ?></span>
                    <span class="badge bg-dark border border-secondary text-warning" style="font-size:10px;"><?php echo e($_SESSION['employee_code']); ?></span>
                </div>
            </div>
            <a href="logout.php" class="btn btn-sm btn-danger">
                <i class="bi bi-power me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid px-lg-5 py-4">
    <!-- Employee Subnav -->
    <div class="d-flex gap-2 flex-wrap mb-4 pb-2 border-bottom border-secondary">
        <a href="dashboard.php" class="btn btn-sm btn-primary-orange">
            <i class="bi bi-speedometer2 me-1"></i> My Dashboard
        </a>
        <a href="tasks.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-check2-square me-1"></i> My Tasks & Deadlines
            <?php if ($pending_tasks > 0): ?>
                <span class="badge bg-warning text-dark ms-1"><?php echo $pending_tasks; ?></span>
            <?php endif; ?>
        </a>
        <a href="projects.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-kanban-fill me-1"></i> Assigned Projects
            <span class="badge bg-secondary ms-1"><?php echo $total_assigned_projects; ?></span>
        </a>
        <a href="submit_work.php" class="btn btn-sm btn-outline-warning">
            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Submit Work
        </a>
        <a href="profile.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-person-circle me-1"></i> My Profile
        </a>
    </div>

    <!-- Personal Welcome Banner -->
    <div class="custom-card p-4 mb-4 rounded-4" style="background: linear-gradient(135deg, rgba(6,37,50,0.9) 0%, rgba(2,20,28,0.95) 100%); border-color: rgba(247,185,20,0.35);">
        <div class="row align-items-center g-3">
            <div class="col-md-8">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:58px;height:58px;border-radius:50%;background:rgba(247,185,20,0.15);border:2px solid var(--gold);display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:24px;font-weight:bold;flex-shrink:0;">
                        <?php echo strtoupper(substr($_SESSION['employee_name'] ?? 'E', 0, 1)); ?>
                    </div>
                    <div>
                        <h4 class="fw-bold text-white mb-1">
                            Welcome Back, <?php echo e($_SESSION['employee_name']); ?>!
                        </h4>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge bg-dark border border-warning text-warning"><?php echo e($_SESSION['employee_code']); ?></span>
                            <span class="text-secondary small"><?php echo e($employee['designation'] ?? $_SESSION['employee_role']); ?></span>
                            <span class="text-secondary small">• Surat Post-Production Studio</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="submit_work.php" class="btn-primary-orange py-2 px-4 d-inline-block text-decoration-none">
                    <i class="bi bi-upload me-1"></i> Submit Completed Work →
                </a>
            </div>
        </div>
    </div>

    <!-- Key Metrics Stats Row -->
    <div class="row g-3 mb-4">
        <!-- Card 1: Assigned Projects -->
        <div class="col-xl-3 col-sm-6">
            <div class="admin-card-stat p-3 rounded-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small text-uppercase fw-bold">Assigned Projects</span>
                    <h3 class="fw-bold text-white mb-0 mt-1"><?php echo $total_assigned_projects; ?></h3>
                    <small class="text-warning">Client production sets</small>
                </div>
                <div class="service-icon-box mb-0 text-warning border-warning" style="width:48px;height:48px;font-size:22px;">
                    <i class="bi bi-kanban"></i>
                </div>
            </div>
        </div>

        <!-- Card 2: Open Tasks -->
        <div class="col-xl-3 col-sm-6">
            <div class="admin-card-stat p-3 rounded-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small text-uppercase fw-bold">Tasks In Progress</span>
                    <h3 class="fw-bold text-white mb-0 mt-1"><?php echo ($pending_tasks + $in_progress_tasks); ?></h3>
                    <small class="<?php echo ($urgent_tasks > 0) ? 'text-danger fw-bold' : 'text-info'; ?>">
                        <?php echo $urgent_tasks; ?> Urgent Priority
                    </small>
                </div>
                <div class="service-icon-box mb-0 text-info border-info" style="width:48px;height:48px;font-size:22px;">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>

        <!-- Card 3: Under Review -->
        <div class="col-xl-3 col-sm-6">
            <div class="admin-card-stat p-3 rounded-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small text-uppercase fw-bold">Under Client Review</span>
                    <h3 class="fw-bold text-white mb-0 mt-1"><?php echo $in_review_tasks; ?></h3>
                    <small class="text-secondary">Awaiting feedback / sign-off</small>
                </div>
                <div class="service-icon-box mb-0 text-light border-secondary" style="width:48px;height:48px;font-size:22px;">
                    <i class="bi bi-eye-fill"></i>
                </div>
            </div>
        </div>

        <!-- Card 4: Completed -->
        <div class="col-xl-3 col-sm-6">
            <div class="admin-card-stat p-3 rounded-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small text-uppercase fw-bold">Completed Tasks</span>
                    <h3 class="fw-bold text-white mb-0 mt-1"><?php echo $completed_tasks; ?></h3>
                    <small class="text-success"><i class="bi bi-check2-all"></i> Successfully Delivered</small>
                </div>
                <div class="service-icon-box mb-0 text-success border-success" style="width:48px;height:48px;font-size:22px;">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Tasks Queue & Deadlines -->
    <div class="row g-4">
        <!-- Left: Active Tasks -->
        <div class="col-lg-8">
            <div class="custom-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-white mb-0">My Active Tasks & Milestones</h5>
                        <small class="text-secondary">Keep an eye on deadlines and update your progress</small>
                    </div>
                    <a href="tasks.php" class="text-warning small fw-bold text-decoration-none">View All My Tasks →</a>
                </div>

                <?php if (empty($my_active_tasks)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-check-circle-fill text-success fs-1 mb-2 d-block"></i>
                        <h6 class="text-white fw-bold">All caught up!</h6>
                        <p class="text-secondary small">You have no pending tasks right now. Great job!</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table admin-table align-middle">
                            <thead>
                                <tr>
                                    <th>Task & Project</th>
                                    <th>Priority</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($my_active_tasks as $t): ?>
                                    <tr>
                                        <td>
                                            <strong class="text-white d-block"><?php echo e($t['title']); ?></strong>
                                            <span class="badge bg-dark border border-secondary text-warning small"><?php echo e($t['project_code']); ?></span>
                                            <small class="text-muted ms-1"><?php echo e($t['project_title']); ?></small>
                                            <?php if (!empty($t['drive_link']) && $t['drive_link'] !== '#'): ?>
                                                <a href="<?php echo e($t['drive_link']); ?>" target="_blank" class="small text-info text-decoration-none d-block mt-1">
                                                    <i class="bi bi-folder-fill me-1"></i> Raw Footage Folder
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
                                            <div class="small fw-bold <?php echo ($diff < 0) ? 'text-danger' : (($diff <= 1) ? 'text-warning' : 'text-light'); ?>">
                                                <?php echo date("M d, g:i A", $dl); ?>
                                            </div>
                                            <small class="text-muted" style="font-size:11px;">
                                                <?php 
                                                if ($diff < 0) echo abs($diff) . "d overdue";
                                                elseif ($diff == 0) echo "Due today!";
                                                else echo $diff . "d left";
                                                ?>
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge status-badge-<?php echo strtolower(str_replace(' ', '', $t['status'])); ?> py-1 px-2">
                                                <?php echo e($t['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                <a href="submit_work.php?task_id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-warning py-1 px-2" style="font-size:12px;">
                                                    <i class="bi bi-cloud-arrow-up me-1"></i> Submit Work
                                                </a>
                                                <a href="tasks.php" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size:11px;">
                                                    Change Status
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

        <!-- Right: Assigned Projects Progress & Recent Submissions -->
        <div class="col-lg-4">
            <!-- Projects Progress -->
            <div class="custom-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-white mb-0">Assigned Client Projects</h6>
                    <a href="projects.php" class="small text-warning text-decoration-none">View All →</a>
                </div>

                <?php if (empty($my_projects)): ?>
                    <p class="text-secondary small mb-0">No active client projects assigned yet.</p>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($my_projects as $prj): ?>
                            <div class="p-3 rounded-3" style="background: rgba(2,20,28,0.7); border: 1px solid rgba(255,255,255,0.06);">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <strong class="text-white small"><?php echo e($prj['title']); ?></strong>
                                    <span class="badge status-badge-<?php echo strtolower(str_replace(' ', '', $prj['status'])); ?> py-0 px-1" style="font-size:10px;">
                                        <?php echo e($prj['status']); ?>
                                    </span>
                                </div>
                                <div class="small text-secondary mb-2"><?php echo e($prj['client_name']); ?> • Due <?php echo date("M d", strtotime($prj['deadline'])); ?></div>
                                <div class="d-flex justify-content-between small text-secondary mb-1" style="font-size:11px;">
                                    <span>Progress</span>
                                    <span class="text-warning"><?php echo (int)$prj['progress_percent']; ?>%</span>
                                </div>
                                <div class="progress progress-svs">
                                    <div class="progress-bar" style="width: <?php echo (int)$prj['progress_percent']; ?>%;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Recent Submissions History -->
            <div class="custom-card p-4">
                <h6 class="fw-bold text-white mb-3">My Recent Submissions</h6>

                <?php if (empty($recent_updates)): ?>
                    <p class="text-secondary small mb-0">No work deliverables submitted yet. Use <a href="submit_work.php" class="text-warning">Submit Work</a> when you finish a cut.</p>
                <?php else: ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($recent_updates as $up): ?>
                            <div class="p-2 rounded-2 border-bottom border-secondary small">
                                <div class="d-flex justify-content-between">
                                    <strong class="text-light"><?php echo e($up['task_title'] ?? 'Task Submission'); ?></strong>
                                    <span class="badge bg-dark text-warning"><?php echo e($up['status_to'] ?? 'Update'); ?></span>
                                </div>
                                <p class="text-secondary mb-1 mt-1" style="font-size:12px;"><?php echo e($up['notes']); ?></p>
                                <?php if (!empty($up['submission_link'])): ?>
                                    <a href="<?php echo e($up['submission_link']); ?>" target="_blank" class="text-info text-decoration-none" style="font-size:11px;">
                                        <i class="bi bi-link-45deg"></i> View Preview Link
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
