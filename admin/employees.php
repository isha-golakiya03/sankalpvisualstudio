<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_admin_auth();

$alert_msg = "";
$alert_type = "success";

// Check if employees table exists
if (isset($conn) && $conn instanceof mysqli) {
    $tbl_check = @mysqli_query($conn, "SHOW TABLES LIKE 'employees'");
    if (!$tbl_check || mysqli_num_rows($tbl_check) === 0) {
        // Auto-create table if not yet migrated
        $create_sql = "CREATE TABLE IF NOT EXISTS `employees` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `employee_code` varchar(20) NOT NULL UNIQUE,
          `name` varchar(100) NOT NULL,
          `email` varchar(100) NOT NULL UNIQUE,
          `password` varchar(255) NOT NULL,
          `phone` varchar(30) NOT NULL,
          `designation` varchar(100) NOT NULL DEFAULT 'Video Editor',
          `skills` varchar(255) DEFAULT 'Adobe Premiere Pro, DaVinci Resolve',
          `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
          `avatar` varchar(255) DEFAULT NULL,
          `bio` text DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        @mysqli_query($conn, $create_sql);
    }
}

// Handle Delete Employee
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id']) && isset($conn) && $conn instanceof mysqli) {
    $id = intval($_GET['id']);
    $stmt = mysqli_prepare($conn, "DELETE FROM employees WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $alert_msg = "Employee #$id deleted successfully.";
        } else {
            $alert_msg = "Error deleting employee: " . mysqli_error($conn);
            $alert_type = "danger";
        }
        mysqli_stmt_close($stmt);
    }
}

// Handle Add / Edit Employee
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_employee']) && isset($conn) && $conn instanceof mysqli) {
    $emp_id        = intval($_POST['emp_id'] ?? 0);
    $employee_code = sanitize_text($_POST['employee_code'] ?? '');
    $name          = sanitize_text($_POST['name'] ?? '');
    $email         = sanitize_text($_POST['email'] ?? '');
    $phone         = sanitize_text($_POST['phone'] ?? '');
    $designation   = sanitize_text($_POST['designation'] ?? 'Video Editor');
    $skills        = sanitize_text($_POST['skills'] ?? 'Adobe Premiere Pro, DaVinci Resolve');
    $status        = sanitize_text($_POST['status'] ?? 'Active');
    $bio           = sanitize_text($_POST['bio'] ?? '');
    $password_raw  = trim($_POST['password'] ?? '');

    if (empty($employee_code) || empty($name) || empty($email) || empty($phone)) {
        $alert_msg = "Employee Code, Name, Email and Phone are required.";
        $alert_type = "danger";
    } elseif (!validate_email_address($email)) {
        $alert_msg = "Please provide a valid email address.";
        $alert_type = "danger";
    } else {
        if ($emp_id > 0) {
            // Update
            if (!empty($password_raw)) {
                $hash = password_hash($password_raw, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($conn, "UPDATE employees SET employee_code = ?, name = ?, email = ?, password = ?, phone = ?, designation = ?, skills = ?, status = ?, bio = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "sssssssssi", $employee_code, $name, $email, $hash, $phone, $designation, $skills, $status, $bio, $emp_id);
            } else {
                $stmt = mysqli_prepare($conn, "UPDATE employees SET employee_code = ?, name = ?, email = ?, phone = ?, designation = ?, skills = ?, status = ?, bio = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "ssssssssi", $employee_code, $name, $email, $phone, $designation, $skills, $status, $bio, $emp_id);
            }

            if ($stmt && mysqli_stmt_execute($stmt)) {
                $alert_msg = "Employee profile for " . e($name) . " updated successfully!";
                mysqli_stmt_close($stmt);
            } else {
                $alert_msg = "Database update error: " . mysqli_error($conn);
                $alert_type = "danger";
            }
        } else {
            // Insert
            if (empty($password_raw)) {
                $password_raw = "editor123"; // default fallback
            }
            $hash = password_hash($password_raw, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn, "INSERT INTO employees (employee_code, name, email, password, phone, designation, skills, status, bio) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssssss", $employee_code, $name, $email, $hash, $phone, $designation, $skills, $status, $bio);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_msg = "New employee " . e($name) . " ($employee_code) onboarded successfully!";
                } else {
                    $alert_msg = "Error creating employee: " . mysqli_error($conn);
                    $alert_type = "danger";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Edit lookup
$edit_emp = null;
if (isset($_GET['edit']) && isset($conn) && $conn instanceof mysqli) {
    $edit_id = intval($_GET['edit']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM employees WHERE id = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $edit_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $edit_emp = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
}

// Fetch all employees with project & task counts
$employees_list = [];
if (isset($conn) && $conn instanceof mysqli) {
    $sql = "SELECT e.*, 
            (SELECT COUNT(*) FROM projects WHERE assigned_employee_id = e.id) as project_count,
            (SELECT COUNT(*) FROM tasks WHERE employee_id = e.id AND status != 'Completed') as active_tasks_count
            FROM employees e 
            ORDER BY e.id ASC";
    $res = @mysqli_query($conn, $sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $employees_list[] = $row;
        }
    }
}

// Next suggested employee code
$next_code = "SVS-EMP-" . str_pad((count($employees_list) + 1), 2, "0", STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management | Sankalp Visual Studio Admin</title>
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
            <a href="../employee/login.php" target="_blank" class="btn btn-sm btn-outline-info">
                <i class="bi bi-box-arrow-up-right me-1"></i> Open Employee Portal
            </a>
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
        <a href="employees.php" class="btn btn-sm btn-primary-orange">
            <i class="bi bi-people-fill me-1"></i> Employees
        </a>
        <a href="projects.php" class="btn btn-sm btn-outline-secondary text-light">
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
        <!-- Left: Add/Edit Employee Form -->
        <div class="col-lg-4">
            <div class="custom-card p-4">
                <h5 class="fw-bold text-white mb-3">
                    <?php echo $edit_emp ? 'Edit Staff Profile: ' . e($edit_emp['name']) : 'Onboard New Video Editor / Staff'; ?>
                </h5>

                <form method="POST" action="employees.php">
                    <input type="hidden" name="emp_id" value="<?php echo $edit_emp['id'] ?? 0; ?>">

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Employee Code *</label>
                        <input type="text" name="employee_code" class="form-control" required value="<?php echo e($edit_emp['employee_code'] ?? $next_code); ?>" placeholder="e.g. SVS-EMP-04">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Full Name *</label>
                        <input type="text" name="name" class="form-control" required value="<?php echo e($edit_emp['name'] ?? ''); ?>" placeholder="e.g. Amit Vaghani">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Email Address (Login Username) *</label>
                        <input type="email" name="email" class="form-control" required value="<?php echo e($edit_emp['email'] ?? ''); ?>" placeholder="editor@sankalpvisuals.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Phone Number *</label>
                        <input type="text" name="phone" class="form-control" required value="<?php echo e($edit_emp['phone'] ?? ''); ?>" placeholder="09825000000">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Designation / Role</label>
                        <select name="designation" class="form-select">
                            <option value="Senior Reel & Shorts Editor" <?php echo (($edit_emp['designation'] ?? '') === 'Senior Reel & Shorts Editor') ? 'selected' : ''; ?>>Senior Reel & Shorts Editor</option>
                            <option value="DaVinci Colorist & Motion Designer" <?php echo (($edit_emp['designation'] ?? '') === 'DaVinci Colorist & Motion Designer') ? 'selected' : ''; ?>>DaVinci Colorist & Motion Designer</option>
                            <option value="Podcast & YouTube Video Editor" <?php echo (($edit_emp['designation'] ?? '') === 'Podcast & YouTube Video Editor') ? 'selected' : ''; ?>>Podcast & YouTube Video Editor</option>
                            <option value="Sound Engineer & SFX Specialist" <?php echo (($edit_emp['designation'] ?? '') === 'Sound Engineer & SFX Specialist') ? 'selected' : ''; ?>>Sound Engineer & SFX Specialist</option>
                            <option value="Junior Video Editor" <?php echo (($edit_emp['designation'] ?? '') === 'Junior Video Editor') ? 'selected' : ''; ?>>Junior Video Editor</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Software Skills</label>
                        <input type="text" name="skills" class="form-control" value="<?php echo e($edit_emp['skills'] ?? 'Premiere Pro, DaVinci Resolve'); ?>" placeholder="Premiere Pro, DaVinci Resolve, After Effects">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Status</label>
                        <select name="status" class="form-select">
                            <option value="Active" <?php echo (($edit_emp['status'] ?? 'Active') === 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo (($edit_emp['status'] ?? '') === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">
                            Password <?php echo $edit_emp ? '<span class="text-muted">(leave blank to keep current)</span>' : '* (default: editor123)'; ?>
                        </label>
                        <input type="password" name="password" class="form-control" placeholder="<?php echo $edit_emp ? 'Enter new password to change' : 'Default: editor123'; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Short Bio / Notes</label>
                        <textarea name="bio" rows="2" class="form-control" placeholder="Specialization, camera experience, portfolio links..."><?php echo e($edit_emp['bio'] ?? ''); ?></textarea>
                    </div>

                    <button type="submit" name="save_employee" class="btn-primary-orange w-100 py-2">
                        <span><?php echo $edit_emp ? 'Save Changes' : 'Create Employee Account'; ?></span>
                    </button>

                    <?php if ($edit_emp): ?>
                        <a href="employees.php" class="btn btn-sm btn-outline-secondary w-100 mt-2">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Right: Employees Table -->
        <div class="col-lg-8">
            <div class="custom-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-white mb-0">Post-Production Team (<?php echo count($employees_list); ?> Staff)</h5>
                        <small class="text-secondary">Role-based access: staff login via employee/login.php</small>
                    </div>
                </div>

                <?php if (empty($employees_list)): ?>
                    <p class="text-secondary small my-4 text-center">No employee records found. Create the first team member using the form.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table admin-table align-middle">
                            <thead>
                                <tr>
                                    <th>Code & Member</th>
                                    <th>Designation & Skills</th>
                                    <th>Contact</th>
                                    <th>Workload</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($employees_list as $emp): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-dark border border-warning text-warning small"><?php echo e($emp['employee_code']); ?></span>
                                            <strong class="text-white d-block mt-1"><?php echo e($emp['name']); ?></strong>
                                            <small class="text-muted" style="font-size:11px;">Joined <?php echo date("M Y", strtotime($emp['created_at'])); ?></small>
                                        </td>
                                        <td>
                                            <div class="text-light fw-bold small"><?php echo e($emp['designation']); ?></div>
                                            <small class="text-secondary d-block"><?php echo e($emp['skills']); ?></small>
                                        </td>
                                        <td>
                                            <div class="small text-warning"><?php echo e($emp['phone']); ?></div>
                                            <small class="text-muted"><?php echo e($emp['email']); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-dark border border-secondary text-info d-block mb-1">
                                                <?php echo (int)($emp['project_count'] ?? 0); ?> Projects
                                            </span>
                                            <span class="badge bg-dark border border-secondary text-warning">
                                                <?php echo (int)($emp['active_tasks_count'] ?? 0); ?> Active Tasks
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($emp['status'] === 'Active'): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="employees.php?edit=<?php echo $emp['id']; ?>" class="btn btn-sm btn-outline-warning py-1 px-2" style="font-size:12px;">
                                                    Edit
                                                </a>
                                                <a href="employees.php?action=delete&id=<?php echo $emp['id']; ?>" class="btn btn-sm btn-outline-danger py-1 px-2" style="font-size:12px;" onclick="return confirm('Delete employee <?php echo e($emp['name']); ?>? This removes their account.');">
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
