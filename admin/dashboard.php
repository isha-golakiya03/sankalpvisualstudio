<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_admin_auth();

// Fetch counts & metrics
$total_messages   = 0;
$unread_messages  = 0;
$total_portfolio  = 0;
$total_services   = 0;
$total_plans      = 0;
$total_reviews    = 0;
$pending_reviews  = 0;
$total_employees  = 0;
$active_employees = 0;
$total_projects   = 0;
$active_projects  = 0;
$total_tasks      = 0;
$pending_tasks    = 0;
$urgent_tasks     = 0;

$recent_messages  = [];
$recent_tasks     = [];

if (isset($conn) && $conn instanceof mysqli) {
    // Total & Unread messages
    $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM messages");
    if ($res) { $row = mysqli_fetch_assoc($res); $total_messages = (int)$row['count']; }

    $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM messages WHERE status = 'Unread'");
    if ($res) { $row = mysqli_fetch_assoc($res); $unread_messages = (int)$row['count']; }

    // Total portfolio
    $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM portfolio");
    if ($res) { $row = mysqli_fetch_assoc($res); $total_portfolio = (int)$row['count']; }

    // Total services
    $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM services");
    if ($res) { $row = mysqli_fetch_assoc($res); $total_services = (int)$row['count']; }

    // Total pricing plans
    $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM pricing_plans");
    if ($res) { $row = mysqli_fetch_assoc($res); $total_plans = (int)$row['count']; }

    // Total & Pending reviews
    $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM testimonials");
    if ($res) { $row = mysqli_fetch_assoc($res); $total_reviews = (int)$row['count']; }

    $col_check = @mysqli_query($conn, "SHOW COLUMNS FROM testimonials LIKE 'status'");
    if ($col_check && mysqli_num_rows($col_check) > 0) {
        $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM testimonials WHERE status = 'Pending'");
        if ($res) { $row = mysqli_fetch_assoc($res); $pending_reviews = (int)$row['count']; }
    }

    // Employees metrics (if table exists)
    $tbl_emp = @mysqli_query($conn, "SHOW TABLES LIKE 'employees'");
    if ($tbl_emp && mysqli_num_rows($tbl_emp) > 0) {
        $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM employees");
        if ($res) { $row = mysqli_fetch_assoc($res); $total_employees = (int)$row['count']; }

        $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM employees WHERE status = 'Active'");
        if ($res) { $row = mysqli_fetch_assoc($res); $active_employees = (int)$row['count']; }
    }

    // Projects metrics (if table exists)
    $tbl_prj = @mysqli_query($conn, "SHOW TABLES LIKE 'projects'");
    if ($tbl_prj && mysqli_num_rows($tbl_prj) > 0) {
        $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM projects");
        if ($res) { $row = mysqli_fetch_assoc($res); $total_projects = (int)$row['count']; }

        $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM projects WHERE status IN ('In Progress', 'In Review')");
        if ($res) { $row = mysqli_fetch_assoc($res); $active_projects = (int)$row['count']; }
    }

    // Tasks metrics (if table exists)
    $tbl_tsk = @mysqli_query($conn, "SHOW TABLES LIKE 'tasks'");
    if ($tbl_tsk && mysqli_num_rows($tbl_tsk) > 0) {
        $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM tasks");
        if ($res) { $row = mysqli_fetch_assoc($res); $total_tasks = (int)$row['count']; }

        $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM tasks WHERE status IN ('Pending', 'In Progress')");
        if ($res) { $row = mysqli_fetch_assoc($res); $pending_tasks = (int)$row['count']; }

        $res = @mysqli_query($conn, "SELECT COUNT(*) as count FROM tasks WHERE priority = 'Urgent' AND status != 'Completed'");
        if ($res) { $row = mysqli_fetch_assoc($res); $urgent_tasks = (int)$row['count']; }

        // Recent 5 tasks with employee & project info
        $res = @mysqli_query($conn, "SELECT t.*, p.title as project_title, e.name as employee_name 
                                     FROM tasks t 
                                     LEFT JOIN projects p ON t.project_id = p.id 
                                     LEFT JOIN employees e ON t.employee_id = e.id 
                                     ORDER BY t.id DESC LIMIT 5");
        if ($res) {
            while ($r = mysqli_fetch_assoc($res)) {
                $recent_tasks[] = $r;
            }
        }
    }

    // Recent 5 messages
    $res = @mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC LIMIT 5");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $recent_messages[] = $r;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Sankalp Visual Studio</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../assets/images/logo.png">
    <!-- Bootstrap 5 CSS -->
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
            <div>
                <span class="fw-bold fs-6 d-block">Sankalp Admin Console</span>
                <span class="small text-warning" style="font-size:11px;">Surat HQ • Post-Production Studio</span>
            </div>
        </a>

        <div class="d-flex align-items-center gap-3">
            <a href="../index.php" target="_blank" class="btn btn-sm btn-outline-secondary text-light">
                <i class="bi bi-box-arrow-up-right me-1"></i> Live Site
            </a>
            <span class="text-secondary small d-none d-md-inline">Welcome, <strong class="text-white"><?php echo e($_SESSION['admin_name'] ?? 'Admin'); ?></strong></span>
            <a href="logout.php" class="btn btn-sm btn-danger">
                <i class="bi bi-power me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<!-- Main Container -->
<div class="container-fluid px-lg-5 py-4">
    <!-- Admin Subnav -->
    <div class="d-flex gap-2 flex-wrap mb-4 pb-2 border-bottom border-secondary">
        <a href="dashboard.php" class="btn btn-sm btn-primary-orange">
            <i class="bi bi-speedometer2 me-1"></i> Dashboard
        </a>
        <a href="employees.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-people-fill me-1"></i> Employees
            <?php if ($total_employees > 0): ?>
                <span class="badge bg-secondary ms-1"><?php echo $total_employees; ?></span>
            <?php endif; ?>
        </a>
        <a href="projects.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-kanban-fill me-1"></i> Projects
            <?php if ($active_projects > 0): ?>
                <span class="badge bg-warning text-dark ms-1"><?php echo $active_projects; ?> Active</span>
            <?php endif; ?>
        </a>
        <a href="tasks.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-check2-square me-1"></i> Tasks
            <?php if ($urgent_tasks > 0): ?>
                <span class="badge bg-danger ms-1"><?php echo $urgent_tasks; ?> Urgent</span>
            <?php endif; ?>
        </a>
        <a href="testimonials.php" class="btn btn-sm btn-outline-secondary text-light position-relative">
            <i class="bi bi-star-fill me-1 text-warning"></i> Reviews
            <?php if ($pending_reviews > 0): ?>
                <span class="badge bg-danger ms-1"><?php echo $pending_reviews; ?> Pending</span>
            <?php endif; ?>
        </a>
        <a href="messages.php" class="btn btn-sm btn-outline-secondary text-light position-relative">
            <i class="bi bi-envelope me-1"></i> Enquiries
            <?php if ($unread_messages > 0): ?>
                <span class="badge bg-danger ms-1"><?php echo $unread_messages; ?></span>
            <?php endif; ?>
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

    <!-- Quick Stats Grid -->
    <div class="row g-3 mb-4">
        <!-- Card 1: Enquiries -->
        <div class="col-xl-3 col-md-6">
            <div class="admin-card-stat p-3 rounded-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small text-uppercase fw-bold">Client Enquiries</span>
                    <h3 class="fw-bold text-white mb-0 mt-1"><?php echo $total_messages; ?></h3>
                    <small class="<?php echo ($unread_messages > 0) ? 'text-danger fw-bold' : 'text-muted'; ?>">
                        <?php echo $unread_messages; ?> unread leads
                    </small>
                </div>
                <div class="service-icon-box mb-0" style="width:48px;height:48px;font-size:22px;">
                    <i class="bi bi-envelope-open-fill"></i>
                </div>
            </div>
        </div>

        <!-- Card 2: Employees -->
        <div class="col-xl-3 col-md-6">
            <div class="admin-card-stat p-3 rounded-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small text-uppercase fw-bold">Editing Team</span>
                    <h3 class="fw-bold text-white mb-0 mt-1"><?php echo $total_employees; ?></h3>
                    <small class="text-success"><i class="bi bi-circle-fill" style="font-size:8px;"></i> <?php echo $active_employees; ?> Active Editors</small>
                </div>
                <div class="service-icon-box mb-0 text-info border-info" style="width:48px;height:48px;font-size:22px;">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>

        <!-- Card 3: Client Projects -->
        <div class="col-xl-3 col-md-6">
            <div class="admin-card-stat p-3 rounded-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small text-uppercase fw-bold">Active Projects</span>
                    <h3 class="fw-bold text-white mb-0 mt-1"><?php echo $total_projects; ?></h3>
                    <small class="text-warning"><?php echo $active_projects; ?> in production</small>
                </div>
                <div class="service-icon-box mb-0 text-warning border-warning" style="width:48px;height:48px;font-size:22px;">
                    <i class="bi bi-kanban-fill"></i>
                </div>
            </div>
        </div>

        <!-- Card 4: Tasks -->
        <div class="col-xl-3 col-md-6">
            <div class="admin-card-stat p-3 rounded-4 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-secondary small text-uppercase fw-bold">Assigned Tasks</span>
                    <h3 class="fw-bold text-white mb-0 mt-1"><?php echo $total_tasks; ?></h3>
                    <small class="<?php echo ($urgent_tasks > 0) ? 'text-danger fw-bold' : 'text-info'; ?>">
                        <?php echo $pending_tasks; ?> open (<?php echo $urgent_tasks; ?> urgent)
                    </small>
                </div>
                <div class="service-icon-box mb-0 text-success border-success" style="width:48px;height:48px;font-size:22px;">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Row: Reviews & Portfolio Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="admin-card-stat p-3 rounded-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="service-icon-box mb-0 text-warning border-warning" style="width:42px;height:42px;font-size:20px;">
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <div>
                        <span class="text-secondary small text-uppercase">Client Reviews</span>
                        <h4 class="fw-bold text-white mb-0"><?php echo $total_reviews; ?> Reviews</h4>
                    </div>
                </div>
                <div>
                    <?php if ($pending_reviews > 0): ?>
                        <a href="testimonials.php?status=Pending" class="btn btn-sm btn-danger py-1">
                            <?php echo $pending_reviews; ?> Pending
                        </a>
                    <?php else: ?>
                        <a href="testimonials.php" class="btn btn-sm btn-outline-warning py-1">Manage</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-card-stat p-3 rounded-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="service-icon-box mb-0" style="width:42px;height:42px;font-size:20px;">
                        <i class="bi bi-play-btn-fill"></i>
                    </div>
                    <div>
                        <span class="text-secondary small text-uppercase">Portfolio Showcase</span>
                        <h4 class="fw-bold text-white mb-0"><?php echo $total_portfolio; ?> Videos</h4>
                    </div>
                </div>
                <a href="portfolio.php" class="btn btn-sm btn-outline-warning py-1">Manage</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-card-stat p-3 rounded-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="service-icon-box mb-0 text-info border-info" style="width:42px;height:42px;font-size:20px;">
                        <i class="bi bi-film"></i>
                    </div>
                    <div>
                        <span class="text-secondary small text-uppercase">Active Services</span>
                        <h4 class="fw-bold text-white mb-0"><?php echo $total_services; ?> Packages</h4>
                    </div>
                </div>
                <a href="services.php" class="btn btn-sm btn-outline-warning py-1">Manage</a>
            </div>
        </div>
    </div>

    <!-- Operational Tables Row -->
    <div class="row g-4">
        <!-- Recent Tasks Activity -->
        <div class="col-lg-6">
            <div class="custom-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold text-white mb-0">Recent Video Editing Tasks</h5>
                        <small class="text-secondary">Assigned editor workflows & deadlines</small>
                    </div>
                    <a href="tasks.php" class="text-warning small fw-bold text-decoration-none">Manage All Tasks →</a>
                </div>

                <?php if (empty($recent_tasks)): ?>
                    <p class="text-secondary small my-4 text-center">No tasks assigned yet. Click <a href="tasks.php" class="text-warning">Assign Task</a> to create one.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table admin-table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Editor</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_tasks as $t): ?>
                                    <tr>
                                        <td>
                                            <strong class="text-white d-block"><?php echo e($t['title']); ?></strong>
                                            <small class="text-muted"><?php echo e($t['project_title'] ?? 'Direct Assignment'); ?></small>
                                        </td>
                                        <td>
                                            <span class="text-light small"><?php echo e($t['employee_name'] ?? 'Unassigned'); ?></span>
                                        </td>
                                        <td>
                                            <span class="badge priority-badge-<?php echo strtolower($t['priority']); ?> py-1 px-2">
                                                <?php echo e($t['priority']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge status-badge-<?php echo strtolower(str_replace(' ', '', $t['status'])); ?> py-1 px-2">
                                                <?php echo e($t['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Enquiries -->
        <div class="col-lg-6">
            <div class="custom-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold text-white mb-0">Recent Client Inquiries</h5>
                        <small class="text-secondary">Direct leads captured via contact.php</small>
                    </div>
                    <a href="messages.php" class="text-warning small fw-bold text-decoration-none">View All Enquiries →</a>
                </div>

                <?php if (empty($recent_messages)): ?>
                    <p class="text-secondary small my-4 text-center">No inquiries recorded yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table admin-table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Client Details</th>
                                    <th>Service</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_messages as $msg): ?>
                                    <tr>
                                        <td>
                                            <strong class="text-white d-block"><?php echo e($msg['name']); ?></strong>
                                            <small class="text-muted"><?php echo e($msg['phone']); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-dark border border-secondary text-warning small"><?php echo e($msg['service']); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($msg['status'] === 'Unread'): ?>
                                                <span class="badge bg-danger">Unread</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Read</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="messages.php?search=<?php echo urlencode($msg['name']); ?>" class="btn btn-sm btn-outline-warning py-0 px-2 small">
                                                View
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
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
