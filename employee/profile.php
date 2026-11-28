<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_employee_auth();

$emp_id = (int)$_SESSION['employee_id'];
$profile_msg = "";
$profile_type = "success";
$pwd_msg = "";
$pwd_type = "success";

// Handle Profile Update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_profile']) && isset($conn) && $conn instanceof mysqli) {
    $name  = sanitize_text($_POST['name'] ?? '');
    $phone = sanitize_text($_POST['phone'] ?? '');
    $bio   = sanitize_text($_POST['bio'] ?? '');

    if (empty($name) || empty($phone)) {
        $profile_msg = "Name and Phone Number are required.";
        $profile_type = "danger";
    } elseif (!validate_phone_number($phone)) {
        $profile_msg = "Please provide a valid phone number.";
        $profile_type = "danger";
    } else {
        $avatar_path = null;
        if (isset($_FILES['avatar_image']) && $_FILES['avatar_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $target_dir = __DIR__ . "/../assets/images/avatars";
            $res = upload_secure_image($_FILES['avatar_image'], $target_dir, 3145728);
            if ($res['success']) {
                $avatar_path = 'assets/images/avatars/' . $res['filename'];
            } else {
                $profile_msg = "Avatar upload failed: " . $res['error'];
                $profile_type = "warning";
            }
        }

        if ($avatar_path) {
            $stmt = mysqli_prepare($conn, "UPDATE employees SET name = ?, phone = ?, bio = ?, avatar = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssssi", $name, $phone, $bio, $avatar_path, $emp_id);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE employees SET name = ?, phone = ?, bio = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssi", $name, $phone, $bio, $emp_id);
        }

        if ($stmt && mysqli_stmt_execute($stmt)) {
            $_SESSION['employee_name'] = $name;
            $profile_msg = "Profile details updated successfully!";
            $profile_type = "success";
            mysqli_stmt_close($stmt);
        } else {
            $profile_msg = "Database update error: " . mysqli_error($conn);
            $profile_type = "danger";
        }
    }
}

// Handle Change Password
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['change_password']) && isset($conn) && $conn instanceof mysqli) {
    $current_pwd = trim($_POST['current_password'] ?? '');
    $new_pwd     = trim($_POST['new_password'] ?? '');
    $confirm_pwd = trim($_POST['confirm_password'] ?? '');

    if (empty($current_pwd) || empty($new_pwd) || empty($confirm_pwd)) {
        $pwd_msg = "All password fields are required.";
        $pwd_type = "danger";
    } elseif ($new_pwd !== $confirm_pwd) {
        $pwd_msg = "New password and confirmation do not match.";
        $pwd_type = "danger";
    } elseif (strlen($new_pwd) < 6) {
        $pwd_msg = "New password must be at least 6 characters long.";
        $pwd_type = "danger";
    } else {
        // Fetch current password hash
        $stmt = mysqli_prepare($conn, "SELECT password FROM employees WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "i", $emp_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $curr = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        if ($curr && password_verify($current_pwd, $curr['password'])) {
            $new_hash = password_hash($new_pwd, PASSWORD_DEFAULT);
            $up = mysqli_prepare($conn, "UPDATE employees SET password = ? WHERE id = ?");
            mysqli_stmt_bind_param($up, "si", $new_hash, $emp_id);
            if (mysqli_stmt_execute($up)) {
                $pwd_msg = "Password updated securely! Please use your new password next time you log in.";
                $pwd_type = "success";
            } else {
                $pwd_msg = "Could not update password: " . mysqli_error($conn);
                $pwd_type = "danger";
            }
            mysqli_stmt_close($up);
        } else {
            $pwd_msg = "Current password is incorrect. Verification failed.";
            $pwd_type = "danger";
        }
    }
}

// Fetch current employee data
$employee = null;
$stats_completed_tasks = 0;
$stats_assigned_projects = 0;
if (isset($conn) && $conn instanceof mysqli) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM employees WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $emp_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $employee = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    $r = @mysqli_query($conn, "SELECT COUNT(*) as c FROM tasks WHERE employee_id = $emp_id AND status = 'Completed'");
    if ($r) { $row = mysqli_fetch_assoc($r); $stats_completed_tasks = (int)$row['c']; }

    $r = @mysqli_query($conn, "SELECT COUNT(*) as c FROM projects WHERE assigned_employee_id = $emp_id");
    if ($r) { $row = mysqli_fetch_assoc($r); $stats_assigned_projects = (int)$row['c']; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Sankalp Visual Studio Workspace</title>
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
        <a href="submit_work.php" class="btn btn-sm btn-outline-warning">
            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Submit Work
        </a>
        <a href="profile.php" class="btn btn-sm btn-primary-orange">
            <i class="bi bi-person-circle me-1"></i> My Profile
        </a>
    </div>

    <div class="row g-4">
        <!-- Left: Profile Summary Card -->
        <div class="col-lg-4">
            <div class="custom-card p-4 text-center">
                <div class="mx-auto mb-3" style="width:90px;height:90px;border-radius:50%;background:rgba(247,185,20,0.15);border:3px solid var(--gold);display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:36px;font-weight:bold;overflow:hidden;">
                    <?php if (!empty($employee['avatar'])): ?>
                        <img src="../<?php echo e($employee['avatar']); ?>" alt="<?php echo e($employee['name']); ?>" style="width:100%;height:100%;object-fit:cover;">
                    <?php else: ?>
                        <?php echo strtoupper(substr($employee['name'] ?? 'E', 0, 1)); ?>
                    <?php endif; ?>
                </div>

                <h5 class="fw-bold text-white mb-1"><?php echo e($employee['name']); ?></h5>
                <span class="badge bg-dark border border-warning text-warning mb-2"><?php echo e($employee['employee_code']); ?></span>
                <p class="text-secondary small mb-3"><?php echo e($employee['designation']); ?></p>

                <div class="p-3 rounded-3 text-start small mb-3" style="background:rgba(2,20,28,0.7); border:1px solid rgba(255,255,255,0.06);">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Email:</span>
                        <strong class="text-light"><?php echo e($employee['email']); ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Phone:</span>
                        <strong class="text-light"><?php echo e($employee['phone']); ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Studio Status:</span>
                        <span class="badge bg-success">Active Editor</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary">Joined:</span>
                        <span class="text-light"><?php echo date("M Y", strtotime($employee['created_at'])); ?></span>
                    </div>
                </div>

                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="p-2 rounded-2" style="background:rgba(6,37,50,0.6);border:1px solid rgba(247,185,20,0.2);">
                            <h4 class="fw-bold text-warning mb-0"><?php echo $stats_assigned_projects; ?></h4>
                            <small class="text-secondary" style="font-size:11px;">Projects</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded-2" style="background:rgba(6,37,50,0.6);border:1px solid rgba(247,185,20,0.2);">
                            <h4 class="fw-bold text-success mb-0"><?php echo $stats_completed_tasks; ?></h4>
                            <small class="text-secondary" style="font-size:11px;">Completed Cuts</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Edit Details & Security -->
        <div class="col-lg-8">
            <!-- Edit Profile Form -->
            <div class="custom-card p-4 mb-4">
                <h5 class="fw-bold text-white mb-3">Edit Personal Information</h5>

                <?php if (!empty($profile_msg)): ?>
                    <div class="alert alert-<?php echo $profile_type; ?> bg-dark border-<?php echo $profile_type; ?> text-<?php echo $profile_type; ?> p-3 mb-3 rounded-3">
                        <?php echo e($profile_msg); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="profile.php" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">Full Name *</label>
                            <input type="text" name="name" class="form-control" required value="<?php echo e($employee['name'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">Phone Number *</label>
                            <input type="text" name="phone" class="form-control" required value="<?php echo e($employee['phone'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">Email (Login Identity)</label>
                            <input type="email" class="form-control" disabled value="<?php echo e($employee['email'] ?? ''); ?>" style="background:rgba(2,20,28,0.5); opacity:0.7;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">Upload Profile Avatar (JPG/PNG)</label>
                            <input type="file" name="avatar_image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-secondary small">Bio & Specializations</label>
                            <textarea name="bio" rows="3" class="form-control" placeholder="Tell the studio team about your editing workflow, cameras you shoot on, DaVinci Resolve color palettes..."><?php echo e($employee['bio'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" name="update_profile" class="btn-primary-orange py-2 px-4">
                                <span>Save Profile Changes</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Change Password Form -->
            <div class="custom-card p-4">
                <h5 class="fw-bold text-white mb-3">
                    <i class="bi bi-shield-lock-fill text-warning me-1"></i> Security & Password
                </h5>

                <?php if (!empty($pwd_msg)): ?>
                    <div class="alert alert-<?php echo $pwd_type; ?> bg-dark border-<?php echo $pwd_type; ?> text-<?php echo $pwd_type; ?> p-3 mb-3 rounded-3">
                        <?php echo e($pwd_msg); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="profile.php">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label text-secondary small">Current Password *</label>
                            <input type="password" name="current_password" class="form-control" required placeholder="••••••••">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small">New Password (min 6 chars) *</label>
                            <input type="password" name="new_password" class="form-control" required placeholder="••••••••">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small">Confirm New Password *</label>
                            <input type="password" name="confirm_password" class="form-control" required placeholder="••••••••">
                        </div>
                        <div class="col-12">
                            <button type="submit" name="change_password" class="btn btn-outline-warning py-2 px-4">
                                <span>Update Secure Password</span>
                            </button>
                            <small class="text-secondary ms-3"><i class="bi bi-info-circle me-1"></i> Passwords are protected using standard bcrypt hashing.</small>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
