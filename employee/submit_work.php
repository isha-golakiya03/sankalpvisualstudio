<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_employee_auth();

$emp_id = (int)$_SESSION['employee_id'];
$alert_msg = "";
$alert_type = "success";

$selected_task_id = intval($_GET['task_id'] ?? 0);

// Handle Work Submission Form
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit_deliverable']) && isset($conn) && $conn instanceof mysqli) {
    $task_id         = intval($_POST['task_id'] ?? 0);
    $update_type     = sanitize_text($_POST['update_type'] ?? 'Work Submission');
    $submission_link = safe_url($_POST['submission_link'] ?? '', null);
    $status_to       = sanitize_text($_POST['status_to'] ?? 'In Review');
    $notes           = sanitize_text($_POST['notes'] ?? '');

    if ($task_id <= 0 || empty($notes)) {
        $alert_msg = "Please select a task and provide detailed notes describing your deliverables.";
        $alert_type = "danger";
    } else {
        // Verify task ownership
        $stmt = mysqli_prepare($conn, "SELECT id, title, project_id FROM tasks WHERE id = ? AND employee_id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "ii", $task_id, $emp_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $task = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if (!$task) {
            $alert_msg = "Unauthorized: You can only submit work for tasks assigned to you.";
            $alert_type = "danger";
        } else {
            $file_path = null;

            // Optional screenshot / preview upload
            if (isset($_FILES['deliverable_file']) && $_FILES['deliverable_file']['error'] !== UPLOAD_ERR_NO_FILE) {
                $target_dir = __DIR__ . "/../assets/images/submissions";
                $upload_res = upload_secure_file($_FILES['deliverable_file'], $target_dir, 20971520);
                if ($upload_res['success']) {
                    $file_path = 'assets/images/submissions/' . $upload_res['filename'];
                } else {
                    $alert_msg = "File upload error: " . $upload_res['error'];
                    $alert_type = "warning";
                }
            }

            // Insert into task_updates
            $stmt = mysqli_prepare($conn, "INSERT INTO task_updates (task_id, employee_id, update_type, notes, submission_link, file_path, status_to) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "iisssss", $task_id, $emp_id, $update_type, $notes, $submission_link, $file_path, $status_to);
                if (mysqli_stmt_execute($stmt)) {
                    // Update task status
                    $completed_at = ($status_to === 'Completed') ? date('Y-m-d H:i:s') : null;
                    $up_task = mysqli_prepare($conn, "UPDATE tasks SET status = ?, completed_at = ? WHERE id = ?");
                    if ($up_task) {
                        mysqli_stmt_bind_param($up_task, "ssi", $status_to, $completed_at, $task_id);
                        mysqli_stmt_execute($up_task);
                        mysqli_stmt_close($up_task);
                    }

                    $alert_msg = "Work deliverable for task '" . e($task['title']) . "' submitted successfully! Task moved to '$status_to'.";
                    $alert_type = "success";
                } else {
                    $alert_msg = "Database error: " . mysqli_error($conn);
                    $alert_type = "danger";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Fetch open tasks for dropdown
$my_tasks = [];
if (isset($conn) && $conn instanceof mysqli) {
    $stmt = mysqli_prepare($conn, "SELECT t.id, t.title, t.status, p.title as project_title, p.project_code 
                                   FROM tasks t 
                                   LEFT JOIN projects p ON t.project_id = p.id 
                                   WHERE t.employee_id = ? 
                                   ORDER BY FIELD(t.status, 'In Progress', 'In Review', 'Pending', 'Completed'), t.id DESC");
    mysqli_stmt_bind_param($stmt, "i", $emp_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $my_tasks[] = $row;
    }
    mysqli_stmt_close($stmt);
}

// Fetch recent submissions
$submissions_history = [];
if (isset($conn) && $conn instanceof mysqli) {
    $stmt = mysqli_prepare($conn, "SELECT u.*, t.title as task_title, p.project_code 
                                   FROM task_updates u 
                                   LEFT JOIN tasks t ON u.task_id = t.id 
                                   LEFT JOIN projects p ON t.project_id = p.id 
                                   WHERE u.employee_id = ? 
                                   ORDER BY u.id DESC LIMIT 10");
    mysqli_stmt_bind_param($stmt, "i", $emp_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $submissions_history[] = $row;
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Completed Work | Sankalp Visual Studio</title>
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
            <span class="text-secondary small d-none d-md-inline">Signed in: <strong class="text-white"><?php echo e($_SESSION['employee_name']); ?></strong></span>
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
        <a href="projects.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-kanban-fill me-1"></i> Assigned Projects
        </a>
        <a href="submit_work.php" class="btn btn-sm btn-primary-orange">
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

    <div class="row g-4">
        <!-- Left: Submit Deliverable Form -->
        <div class="col-lg-5">
            <div class="custom-card p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="service-icon-box mb-0 text-warning border-warning" style="width:38px;height:38px;font-size:18px;">
                        <i class="bi bi-cloud-arrow-up-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-white mb-0">Submit Completed Work</h5>
                        <small class="text-secondary">Upload cut previews, drive links & notes</small>
                    </div>
                </div>

                <form method="POST" action="submit_work.php" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label text-secondary small">Select Assigned Task *</label>
                        <select name="task_id" class="form-select" required>
                            <option value="">-- Choose Task --</option>
                            <?php foreach ($my_tasks as $t): ?>
                                <option value="<?php echo $t['id']; ?>" <?php echo ($selected_task_id == $t['id']) ? 'selected' : ''; ?>>
                                    [<?php echo e($t['project_code']); ?>] <?php echo e($t['title']); ?> (<?php echo e($t['status']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-secondary small">Submission Type</label>
                            <select name="update_type" class="form-select">
                                <option value="Work Submission" selected>Final Render Delivery</option>
                                <option value="Progress Note">Rough Cut Preview</option>
                                <option value="Status Change">Client Revision Pass</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-secondary small">Set New Status</label>
                            <select name="status_to" class="form-select">
                                <option value="In Review" selected>In Review (Ready for Client)</option>
                                <option value="Completed">Completed (Final Delivery)</option>
                                <option value="In Progress">In Progress (Partial Cut)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">
                            Video Preview Link (Google Drive / Frame.io / YouTube / Vimeo)
                        </label>
                        <input type="url" name="submission_link" class="form-control" placeholder="https://drive.google.com/file/d/... or Frame.io review link">
                        <small class="text-muted" style="font-size:11px;">Paste link to your 4K/1080p render export.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">
                            Attach Thumbnail / Render Sample / Project File (Optional)
                        </label>
                        <input type="file" name="deliverable_file" class="form-control" accept="image/*,.pdf,.zip,.mp4,.mov">
                        <small class="text-muted" style="font-size:11px;">Accepted: Images, MP4, PDF, ZIP archives (up to 20MB).</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Changelog & Editor Notes *</label>
                        <textarea name="notes" rows="4" class="form-control" required placeholder="Detail the work done: e.g. 'Applied DaVinci Resolve ACES film LUT, timed audio beats to 128 BPM, kinetic subtitles styled with yellow highlight...'"></textarea>
                    </div>

                    <button type="submit" name="submit_deliverable" class="btn-primary-orange w-100 py-3">
                        <span>Send Deliverable to Admin & Client →</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Submission History -->
        <div class="col-lg-7">
            <div class="custom-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold text-white mb-0">My Work Deliverables History</h5>
                        <small class="text-secondary">Log of past submissions & status milestones</small>
                    </div>
                    <span class="badge bg-dark border border-secondary text-warning">
                        <?php echo count($submissions_history); ?> Recorded Submissions
                    </span>
                </div>

                <?php if (empty($submissions_history)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-secondary fs-1 mb-2 d-block"></i>
                        <p class="text-secondary small mb-0">No submissions on record yet. Complete your first task and submit it above.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($submissions_history as $sub): ?>
                            <div class="p-3 rounded-3" style="background: rgba(2,20,28,0.7); border: 1px solid rgba(247,185,20,0.2);">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <span class="badge bg-dark border border-secondary text-warning small"><?php echo e($sub['project_code']); ?></span>
                                        <strong class="text-white ms-1"><?php echo e($sub['task_title'] ?? 'Task'); ?></strong>
                                    </div>
                                    <span class="badge status-badge-<?php echo strtolower(str_replace(' ', '', $sub['status_to'] ?? 'InReview')); ?> py-1 px-2">
                                        <?php echo e($sub['status_to'] ?? 'In Review'); ?>
                                    </span>
                                </div>

                                <p class="text-dim small mb-2" style="line-height: 1.6;">
                                    <?php echo nl2br(e($sub['notes'])); ?>
                                </p>

                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-2 border-top border-secondary" style="font-size:12px;">
                                    <span class="text-secondary">
                                        <i class="bi bi-clock me-1"></i> Submitted <?php echo date("M d, Y • g:i A", strtotime($sub['created_at'])); ?>
                                    </span>

                                    <div class="d-flex gap-2">
                                        <?php if (!empty($sub['submission_link'])): ?>
                                            <a href="<?php echo e($sub['submission_link']); ?>" target="_blank" class="btn btn-sm btn-outline-info py-0 px-2" style="font-size:11px;">
                                                <i class="bi bi-play-circle me-1"></i> Preview Link
                                            </a>
                                        <?php endif; ?>
                                        <?php if (!empty($sub['file_path'])): ?>
                                            <a href="../<?php echo e($sub['file_path']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2 text-light" style="font-size:11px;">
                                                <i class="bi bi-paperclip me-1"></i> Attachment
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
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
