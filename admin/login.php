<?php
session_start();
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

// If already logged in, redirect to dashboard
if (is_admin_authenticated()) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['login_btn'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        if (isset($conn) && $conn instanceof mysqli) {
            $stmt = mysqli_prepare($conn, "SELECT id, username, password, full_name, email FROM admin_users WHERE username = ? LIMIT 1");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "s", $username);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                if ($user = mysqli_fetch_assoc($result)) {
                    // Password verification with password_verify
                    if (password_verify($password, $user['password'])) {
                        session_regenerate_id(true);
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_id']        = $user['id'];
                        $_SESSION['admin_username']  = $user['username'];
                        $_SESSION['admin_name']      = $user['full_name'] ?? 'Admin';
                        
                        header("Location: dashboard.php");
                        exit;
                    } else {
                        $error = "Invalid username or password.";
                    }
                } else {
                    $error = "Invalid username or password.";
                }
                mysqli_stmt_close($stmt);
            } else {
                $error = "Database query error: " . mysqli_error($conn);
            }
        } else {
            $error = "Database connection offline. Please start MySQL in XAMPP.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal Login | Sankalp Visual Studio</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../assets/images/logo.png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: #02141c;
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 42px;
            background: rgba(6, 37, 50, 0.9);
            border: 1px solid rgba(247, 185, 20, 0.35);
            border-radius: 28px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.7);
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <img src="../assets/images/logo.png" alt="Sankalp Visual Studio" style="width:58px;height:58px;border-radius:50%;background:#ffffff;padding:3px;margin-bottom:12px;">
        <h4 class="fw-bold text-white mb-1">Admin Portal</h4>
        <span class="small fw-bold" style="color:var(--gold);">Sankalp Visual Studio • Surat HQ</span>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'logged_out'): ?>
        <div class="alert alert-info bg-dark border-info text-info py-2 px-3 small mb-3">
            <i class="bi bi-info-circle me-1"></i> You have logged out successfully.
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger bg-dark border-danger text-danger py-2 px-3 small mb-3">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo e($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="mb-3">
            <label class="form-label text-secondary small">Admin Username</label>
            <div class="input-group">
                <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-person"></i></span>
                <input type="text" name="username" class="form-control" placeholder="admin" required value="<?php echo e($_POST['username'] ?? ''); ?>">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label text-secondary small">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-key"></i></span>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <div class="form-text text-muted small mt-1">Default credentials: <code>admin</code> / <code>admin123</code></div>
        </div>

        <button type="submit" name="login_btn" class="btn-primary-orange w-100 py-3">
            <span>Secure Admin Sign In</span>
            <i class="bi bi-box-arrow-in-right ms-1"></i>
        </button>
    </form>

    <div class="text-center mt-4 pt-3 border-top border-secondary">
        <a href="../index.php" class="text-secondary small text-decoration-none">
            ← Return to Public Website
        </a>
    </div>
</div>

</body>
</html>
