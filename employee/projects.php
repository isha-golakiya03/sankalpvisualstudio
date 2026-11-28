<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_employee_auth();

$emp_id = (int)$_SESSION['employee_id'];

// Fetch projects assigned to this employee
$projects_list = [];
if (isset($conn) && $conn instanceof mysqli) {
    $stmt = mysqli_prepare($conn, "SELECT p.*, 
            (SELECT COUNT(*) FROM tasks WHERE project_id = p.id AND employee_id = ?) as my_tasks_count,
            (SELECT COUNT(*) FROM tasks WHERE project_id = p.id AND employee_id = ? AND status = 'Completed') as my_completed_tasks_count
            FROM projects p 
            WHERE p.assigned_employee_id = ? 
            ORDER BY p.deadline ASC");
    mysqli_stmt_bind_param($stmt, "iii", $emp_id, $emp_id, $emp_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $projects_list[] = $row;
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Assigned Projects | Sankalp Visual Studio</title>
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
        <a href="tasks.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-check2-square me-1"></i> My Tasks & Deadlines
        </a>
        <a href="projects.php" class="btn btn-sm btn-primary-orange">
            <i class="bi bi-kanban-fill me-1"></i> Assigned Projects
        </a>
        <a href="submit_work.php" class="btn btn-sm btn-outline-warning">
            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Submit Work
        </a>
        <a href="profile.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-person-circle me-1"></i> My Profile
        </a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-white mb-0">Assigned Client Projects</h4>
            <small class="text-secondary">Commercial campaigns, YouTube post-productions & Instagram Reel retainers</small>
        </div>
        <span class="badge bg-dark border border-warning text-warning px-3 py-2">
            <?php echo count($projects_list); ?> Active Production Projects
        </span>
    </div>

    <?php if (empty($projects_list)): ?>
        <div class="custom-card p-5 text-center">
            <i class="bi bi-folder2-open text-secondary fs-1 mb-2 d-block"></i>
            <h5 class="text-white fw-bold">No Client Projects Currently Assigned</h5>
            <p class="text-secondary small">You will see projects here as soon as the studio manager assigns you to a client campaign.</p>
            <a href="dashboard.php" class="btn btn-sm btn-outline-warning">Back to Dashboard</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($projects_list as $prj): ?>
                <div class="col-lg-6">
                    <div class="custom-card p-4 h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-dark border border-warning text-warning"><?php echo e($prj['project_code']); ?></span>
                            <span class="badge status-badge-<?php echo strtolower(str_replace(' ', '', $prj['status'])); ?> py-1 px-2">
                                <?php echo e($prj['status']); ?>
                            </span>
                        </div>

                        <h5 class="fw-bold text-white mb-1"><?php echo e($prj['title']); ?></h5>
                        <p class="text-secondary small mb-3">
                            <strong>Client:</strong> <?php echo e($prj['client_name']); ?> • <strong>Service:</strong> <?php echo e($prj['service_type']); ?>
                        </p>

                        <?php if (!empty($prj['description'])): ?>
                            <div class="p-3 rounded-3 mb-3 small text-dim" style="background: rgba(2,20,28,0.6); border: 1px solid rgba(255,255,255,0.06); line-height: 1.6;">
                                <?php echo nl2br(e($prj['description'])); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Progress Bar -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small text-secondary mb-1">
                                <span>Overall Project Progress</span>
                                <strong class="text-warning"><?php echo (int)$prj['progress_percent']; ?>%</strong>
                            </div>
                            <div class="progress progress-svs">
                                <div class="progress-bar" style="width: <?php echo (int)$prj['progress_percent']; ?>%;"></div>
                            </div>
                        </div>

                        <!-- Metadata Row -->
                        <div class="row g-2 mb-3 small text-secondary">
                            <div class="col-6">
                                <i class="bi bi-calendar-event text-warning me-1"></i>
                                Deadline: <strong class="text-light"><?php echo date("M d, Y", strtotime($prj['deadline'])); ?></strong>
                            </div>
                            <div class="col-6">
                                <i class="bi bi-check2-circle text-success me-1"></i>
                                Tasks: <strong class="text-light"><?php echo (int)$prj['my_completed_tasks_count']; ?> / <?php echo (int)$prj['my_tasks_count']; ?> Done</strong>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-auto pt-3 border-top border-secondary d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <?php if (!empty($prj['drive_link']) && $prj['drive_link'] !== '#'): ?>
                                    <a href="<?php echo e($prj['drive_link']); ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-cloud-download me-1"></i> Access Raw Footage
                                    </a>
                                <?php endif; ?>
                            </div>
                            <a href="tasks.php?project_id=<?php echo $prj['id']; ?>" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-list-task me-1"></i> View Tasks (<?php echo (int)$prj['my_tasks_count']; ?>) →
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
