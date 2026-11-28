<?php
session_start();
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

// If already logged in as employee, redirect to employee dashboard
if (is_employee_authenticated()) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['employee_login_btn'])) {
    $login_input = trim($_POST['login_input'] ?? '');
    $password    = trim($_POST['password'] ?? '');

    if (empty($login_input) || empty($password)) {
        $error = "Please enter your employee email / code and password.";
    } else {
        if (isset($conn) && $conn instanceof mysqli) {
            $stmt = mysqli_prepare($conn, "SELECT id, employee_code, name, email, password, designation, status FROM employees WHERE email = ? OR employee_code = ? LIMIT 1");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ss", $login_input, $login_input);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                if ($emp = mysqli_fetch_assoc($result)) {
                    if ($emp['status'] !== 'Active') {
                        $error = "Your employee account is currently inactive. Please contact the studio manager.";
                    } elseif (password_verify($password, $emp['password'])) {
                        session_regenerate_id(true);
                        $_SESSION['employee_logged_in'] = true;
                        $_SESSION['employee_id']        = $emp['id'];
                        $_SESSION['employee_code']      = $emp['employee_code'];
                        $_SESSION['employee_name']      = $emp['name'];
                        $_SESSION['employee_email']     = $emp['email'];
                        $_SESSION['employee_role']      = $emp['designation'];
                        
                        header("Location: dashboard.php");
                        exit;
                    } else {
                        $error = "Invalid credentials. Please check your password.";
                    }
                } else {
                    $error = "No active employee account found with this email / code.";
                }
                mysqli_stmt_close($stmt);
            } else {
                $error = "Database query error: " . mysqli_error($conn);
            }
        } else {
            $error = "Database offline. Please start MySQL in XAMPP.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Workspace Login | Sankalp Visual Studio</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../assets/images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: radial-gradient(circle at top center, #062b3b 0%, #02141c 100%);
            padding: 20px;
        }
        .emp-login-card {
            width: 100%;
            max-width: 480px;
            padding: 40px;
            background: rgba(6, 37, 50, 0.92);
            border: 1px solid rgba(247, 185, 20, 0.35);
            border-radius: 28px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.75);
        }
        .demo-fill-btn {
            background: rgba(2, 20, 28, 0.8);
            border: 1px solid rgba(247, 185, 20, 0.25);
            color: #ffffff;
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 8px;
            text-align: left;
            transition: all 0.2s ease;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .demo-fill-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
            background: rgba(6, 37, 50, 1);
        }
    </style>
</head>
<body>

<div class="emp-login-card">
    <div class="text-center mb-4">
        <img src="../assets/images/logo.png" alt="Sankalp Visual Studio" style="width:62px;height:62px;border-radius:50%;background:#ffffff;padding:3px;margin-bottom:12px;border:1px solid var(--gold);">
        <h4 class="fw-bold text-white mb-1">Editor & Staff Workspace</h4>
        <span class="small fw-bold text-warning">Sankalp Visual Studio • Surat Post-Production</span>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'logged_out'): ?>
        <div class="alert alert-info bg-dark border-info text-info py-2 px-3 small mb-3 rounded-3">
            <i class="bi bi-info-circle me-1"></i> You have logged out safely.
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger bg-dark border-danger text-danger py-2 px-3 small mb-3 rounded-3">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo e($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="mb-3">
            <label class="form-label text-secondary small">Email or Employee Code</label>
            <div class="input-group">
                <span class="input-group-text bg-dark border-secondary text-warning"><i class="bi bi-person-badge"></i></span>
                <input type="text" name="login_input" id="loginInput" class="form-control" placeholder="e.g. rahul@sankalpvisuals.com or SVS-EMP-01" required value="<?php echo e($_POST['login_input'] ?? ''); ?>">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label text-secondary small">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-dark border-secondary text-warning"><i class="bi bi-key-fill"></i></span>
                <input type="password" name="password" id="passwordInput" class="form-control" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" name="employee_login_btn" class="btn-primary-orange w-100 py-3 mb-3">
            <span>Enter Studio Workspace →</span>
        </button>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="../index.php" class="small text-secondary text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Back to Website
            </a>
            <a href="../admin/login.php" class="small text-warning text-decoration-none">
                <i class="bi bi-shield-lock me-1"></i> Admin Portal
            </a>
        </div>

        <!-- Quick Demo Fill Section -->
        <div class="mt-4 pt-3 border-top border-secondary">
            <span class="text-secondary small d-block mb-2 fw-bold" style="font-size:11px;">
                ⚡ ONE-CLICK TEST LOGIN (Pre-seeded Staff):
            </span>
            <div class="d-flex flex-column gap-2">
                <button type="button" class="demo-fill-btn" onclick="quickFill('rahul@sankalpvisuals.com', 'editor123')">
                    <span>Rahul Verma (Senior Reel Editor)</span>
                    <strong class="text-warning">editor123</strong>
                </button>
                <button type="button" class="demo-fill-btn" onclick="quickFill('neha@sankalpvisuals.com', 'motion123')">
                    <span>Neha Sharma (DaVinci Colorist)</span>
                    <strong class="text-warning">motion123</strong>
                </button>
                <button type="button" class="demo-fill-btn" onclick="quickFill('vikram@sankalpvisuals.com', 'sound123')">
                    <span>Vikram Patel (Podcast Editor)</span>
                    <strong class="text-warning">sound123</strong>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function quickFill(user, pwd) {
    document.getElementById('loginInput').value = user;
    document.getElementById('passwordInput').value = pwd;
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
