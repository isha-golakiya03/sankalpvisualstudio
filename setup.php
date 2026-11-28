<?php
/**
 * One-Click Database Initialization & Status Helper
 * Sankalp Visual Studio
 * Supports Full Schema Init & Incremental Migration for XAMPP
 */
$host     = "localhost";
$username = "root";
$password = "";
$dbname   = "sankalp_visual_studio";

$message = "";
$status_type = "info";

// Test connection
$raw_conn = @mysqli_connect($host, $username, $password);
$db_exists = false;
$table_counts = [];

if ($raw_conn) {
    // 1. Full Database Init
    if (isset($_POST['init_database'])) {
        $sql_file = __DIR__ . "/database.sql";
        if (file_exists($sql_file)) {
            $sql_content = file_get_contents($sql_file);
            mysqli_set_charset($raw_conn, "utf8mb4");

            if (mysqli_multi_query($raw_conn, $sql_content)) {
                do {
                    if ($res = mysqli_store_result($raw_conn)) {
                        mysqli_free_result($res);
                    }
                } while (mysqli_more_results($raw_conn) && mysqli_next_result($raw_conn));

                $message = "Database `sankalp_visual_studio` and all 11 tables initialized successfully with seed data!";
                $status_type = "success";
            } else {
                $message = "SQL execution error: " . mysqli_error($raw_conn);
                $status_type = "danger";
            }
        }
    }

    // 2. Incremental Migration
    if (isset($_POST['run_migration'])) {
        $sql_file = __DIR__ . "/database_migration.sql";
        if (file_exists($sql_file)) {
            $sql_content = file_get_contents($sql_file);
            mysqli_set_charset($raw_conn, "utf8mb4");

            if (mysqli_multi_query($raw_conn, $sql_content)) {
                do {
                    if ($res = mysqli_store_result($raw_conn)) {
                        mysqli_free_result($res);
                    }
                } while (mysqli_more_results($raw_conn) && mysqli_next_result($raw_conn));

                $message = "Incremental migration applied successfully! All employee, project, task & review approval modules ready without data loss.";
                $status_type = "success";
            } else {
                $message = "Migration error: " . mysqli_error($raw_conn);
                $status_type = "danger";
            }
        }
    }

    // Check tables
    if (@mysqli_select_db($raw_conn, $dbname)) {
        $db_exists = true;
        $tables = [
            'admin_users',
            'employees',
            'projects',
            'tasks',
            'task_updates',
            'review_approvals',
            'messages',
            'services',
            'portfolio',
            'pricing_plans',
            'testimonials'
        ];
        foreach ($tables as $t) {
            $q = @mysqli_query($raw_conn, "SELECT COUNT(*) as count FROM `$t`");
            if ($q) {
                $r = mysqli_fetch_assoc($q);
                $table_counts[$t] = $r['count'] . ' records';
            } else {
                $table_counts[$t] = 'Not created yet';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Database Setup & Diagnostic Helper | Sankalp Visual Studio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #02141c; color: #fff; padding: 40px 0; }
        .box { background: rgba(6,37,50,0.85); border: 1px solid rgba(247,185,20,0.3); border-radius: 20px; padding: 35px; }
    </style>
</head>
<body>
<div class="container" style="max-width: 820px;">
    <div class="box">
        <div class="d-flex align-items-center gap-3 mb-4">
            <img src="assets/images/logo.png" style="width:52px;height:52px;border-radius:50%;background:#fff;padding:2px;border:1px solid var(--gold);">
            <div>
                <h3 class="fw-bold mb-0 text-white">Database Diagnostic & Setup Helper</h3>
                <span style="color:var(--gold);">Sankalp Visual Studio • Full Stack XAMPP Auto-Config</span>
            </div>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $status_type; ?> bg-dark border-<?php echo $status_type; ?> text-<?php echo $status_type; ?> mb-4 rounded-3 p-3">
                <i class="bi bi-info-circle me-1"></i> <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="mb-4">
            <h5 class="fw-bold text-white mb-2">Connection Status:</h5>
            <?php if ($raw_conn): ?>
                <div class="badge bg-success p-2 mb-2">✓ MySQL Server Running (localhost:3306)</div>
                <?php if ($db_exists): ?>
                    <div class="badge bg-info p-2 mb-2">✓ Database `sankalp_visual_studio` Connected</div>
                <?php else: ?>
                    <div class="badge bg-warning text-dark p-2 mb-2">Database not created yet</div>
                <?php endif; ?>
            <?php else: ?>
                <div class="badge bg-danger p-2 mb-2">✗ Cannot connect to MySQL (Make sure MySQL is started in XAMPP)</div>
            <?php endif; ?>
        </div>

        <?php if ($db_exists && !empty($table_counts)): ?>
            <div class="mb-4">
                <h5 class="fw-bold text-white mb-2">Tables Status (Full Stack Architecture):</h5>
                <div class="row g-2">
                    <?php foreach ($table_counts as $tbl => $status): ?>
                        <div class="col-sm-6">
                            <div class="p-2 px-3 rounded-2 d-flex justify-content-between align-items-center" style="background:rgba(2,20,28,0.7); border:1px solid rgba(255,255,255,0.06); font-size:13px;">
                                <strong class="text-white"><?php echo $tbl; ?></strong>
                                <span class="badge <?php echo strpos($status, 'records') !== false ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $status; ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="d-flex gap-3 flex-wrap pt-3 border-top border-secondary">
            <form method="POST">
                <button type="submit" name="init_database" class="btn-primary-orange py-2 px-4" onclick="return confirm('Initialize complete database with all tables and sample records?');">
                    <span>Run Full Database Init (database.sql)</span>
                </button>
            </form>

            <form method="POST">
                <button type="submit" name="run_migration" class="btn btn-outline-warning py-2 px-4">
                    <i class="bi bi-arrow-repeat me-1"></i> Run Migration (database_migration.sql)
                </button>
            </form>
        </div>

        <div class="mt-4 pt-3 border-top border-secondary small text-secondary d-flex justify-content-between flex-wrap gap-2">
            <a href="index.php" class="text-warning text-decoration-none"><i class="bi bi-house-door me-1"></i> Public Website</a>
            <a href="admin/login.php" class="text-warning text-decoration-none"><i class="bi bi-shield-lock me-1"></i> Admin Portal (admin / admin123)</a>
            <a href="employee/login.php" class="text-warning text-decoration-none"><i class="bi bi-person-badge me-1"></i> Employee Portal (rahul@sankalpvisuals.com / editor123)</a>
        </div>
    </div>
</div>
</body>
</html>
