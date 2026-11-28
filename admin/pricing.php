<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_admin_auth();

$alert_msg = "";
$alert_type = "success";

// Handle Delete Plan
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id']) && isset($conn) && $conn instanceof mysqli) {
    $id = intval($_GET['id']);
    $stmt = mysqli_prepare($conn, "DELETE FROM pricing_plans WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $alert_msg = "Pricing plan #$id deleted successfully.";
        } else {
            $alert_msg = "Error deleting plan: " . mysqli_error($conn);
            $alert_type = "danger";
        }
        mysqli_stmt_close($stmt);
    }
}

// Handle Add / Edit Plan
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_plan']) && isset($conn) && $conn instanceof mysqli) {
    $plan_id        = intval($_POST['plan_id'] ?? 0);
    $name           = sanitize_text($_POST['name'] ?? '');
    $price          = sanitize_text($_POST['price'] ?? '');
    $billing_period = sanitize_text($_POST['billing_period'] ?? '/ month');
    $description    = sanitize_text($_POST['description'] ?? '');
    $features       = trim($_POST['features'] ?? '');
    $is_featured    = isset($_POST['is_featured']) ? 1 : 0;
    $badge_text     = sanitize_text($_POST['badge_text'] ?? '');
    $display_order  = intval($_POST['display_order'] ?? 0);

    if (empty($name) || empty($price)) {
        $alert_msg = "Plan Name and Price are required.";
        $alert_type = "danger";
    } else {
        if ($plan_id > 0) {
            // Update
            $stmt = mysqli_prepare($conn, "UPDATE pricing_plans SET name = ?, price = ?, billing_period = ?, description = ?, features = ?, is_featured = ?, badge_text = ?, display_order = ? WHERE id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssisii", $name, $price, $billing_period, $description, $features, $is_featured, $badge_text, $display_order, $plan_id);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_msg = "Pricing plan #$plan_id updated successfully!";
                } else {
                    $alert_msg = "Database error: " . mysqli_error($conn);
                    $alert_type = "danger";
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            // Insert
            $stmt = mysqli_prepare($conn, "INSERT INTO pricing_plans (name, price, billing_period, description, features, is_featured, badge_text, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssisi", $name, $price, $billing_period, $description, $features, $is_featured, $badge_text, $display_order);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_msg = "New pricing plan created successfully!";
                } else {
                    $alert_msg = "Database error: " . mysqli_error($conn);
                    $alert_type = "danger";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Edit item lookup
$edit_plan = null;
if (isset($_GET['edit']) && isset($conn) && $conn instanceof mysqli) {
    $edit_id = intval($_GET['edit']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM pricing_plans WHERE id = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $edit_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $edit_plan = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
}

// Fetch all plans
$plans_list = [];
if (isset($conn) && $conn instanceof mysqli) {
    $res = mysqli_query($conn, "SELECT * FROM pricing_plans ORDER BY display_order ASC, id ASC");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $plans_list[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Pricing Plans | Sankalp Visual Studio Admin</title>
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
            <span class="fw-bold fs-6">Sankalp Admin Console</span>
        </a>

        <div class="d-flex align-items-center gap-3">
            <a href="../pricing.php" target="_blank" class="btn btn-sm btn-outline-secondary text-light">
                <i class="bi bi-box-arrow-up-right me-1"></i> Public Pricing
            </a>
            <a href="logout.php" class="btn btn-sm btn-danger">
                <i class="bi bi-power"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <!-- Subnav -->
    <div class="d-flex gap-2 flex-wrap mb-4 pb-2 border-bottom border-secondary">
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-speedometer2 me-1"></i> Dashboard
        </a>
        <a href="messages.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-envelope me-1"></i> Enquiries
        </a>
        <a href="services.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-gear-wide-connected me-1"></i> Manage Services
        </a>
        <a href="portfolio.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-collection-play me-1"></i> Manage Portfolio
        </a>
        <a href="pricing.php" class="btn btn-sm btn-primary-orange">
            <i class="bi bi-tags me-1"></i> Pricing Plans
        </a>
        <a href="testimonials.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-star-fill me-1"></i> Testimonials
        </a>
    </div>

    <?php if (!empty($alert_msg)): ?>
        <div class="alert alert-<?php echo $alert_type; ?> bg-dark border-<?php echo $alert_type; ?> text-<?php echo $alert_type; ?> py-2 px-3 mb-4">
            <?php echo $alert_msg; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Left: Form -->
        <div class="col-lg-4">
            <div class="custom-card p-4">
                <h5 class="fw-bold text-white mb-3">
                    <?php if ($edit_plan): ?>
                        <i class="bi bi-pencil-square text-warning me-1"></i> Edit Plan #<?php echo $edit_plan['id']; ?>
                    <?php else: ?>
                        <i class="bi bi-plus-circle text-warning me-1"></i> Add Pricing Plan
                    <?php endif; ?>
                </h5>

                <form method="POST" action="pricing.php">
                    <input type="hidden" name="plan_id" value="<?php echo $edit_plan['id'] ?? 0; ?>">

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Plan Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Growth Video Engine" required value="<?php echo e($edit_plan['name'] ?? ''); ?>">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <label class="form-label small text-secondary">Price *</label>
                            <input type="text" name="price" class="form-control" placeholder="e.g. ₹24,999" required value="<?php echo e($edit_plan['price'] ?? ''); ?>">
                        </div>
                        <div class="col-5">
                            <label class="form-label small text-secondary">Period</label>
                            <input type="text" name="billing_period" class="form-control" placeholder="/ month" value="<?php echo e($edit_plan['billing_period'] ?? '/ month'); ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Badge Ribbon (Optional)</label>
                        <input type="text" name="badge_text" class="form-control" placeholder="e.g. RECOMMENDED or POPULAR" value="<?php echo e($edit_plan['badge_text'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Display Sort Order</label>
                        <input type="number" name="display_order" class="form-control" value="<?php echo intval($edit_plan['display_order'] ?? 0); ?>">
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="chkFeatured" <?php if (!empty($edit_plan['is_featured'])) echo 'checked'; ?>>
                        <label class="form-check-label small text-light" for="chkFeatured">Highlight / Recommended Plan</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Short Description</label>
                        <textarea name="description" rows="2" class="form-control" placeholder="Brief target audience description..."><?php echo e($edit_plan['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Deliverables (Separate with ||)</label>
                        <textarea name="features" rows="4" class="form-control" placeholder="20 Viral Reels||DaVinci Color Grading||24h Turnaround" required><?php echo e($edit_plan['features'] ?? ''); ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="save_plan" class="btn-primary-orange flex-grow-1 py-2">
                            <span><?php echo $edit_plan ? 'Update Plan' : 'Save Plan'; ?></span>
                            <i class="bi bi-check-circle ms-1"></i>
                        </button>
                        <?php if ($edit_plan): ?>
                            <a href="pricing.php" class="btn btn-outline-secondary text-light">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Current Plans Table -->
        <div class="col-lg-8">
            <div class="custom-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-white mb-0">Active Pricing Packages</h5>
                    <span class="badge bg-dark border border-secondary text-warning">
                        Total: <?php echo count($plans_list); ?>
                    </span>
                </div>

                <?php if (empty($plans_list)): ?>
                    <p class="text-secondary small my-4 text-center">No plans found in database.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table admin-table table-hover">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Plan Name</th>
                                    <th>Price</th>
                                    <th>Ribbon</th>
                                    <th>Featured</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($plans_list as $pl): ?>
                                    <tr>
                                        <td>#<?php echo $pl['display_order']; ?></td>
                                        <td>
                                            <strong class="text-white d-block"><?php echo e($pl['name']); ?></strong>
                                            <small class="text-muted"><?php echo e($pl['description'] ?? ''); ?></small>
                                        </td>
                                        <td>
                                            <span class="text-warning fw-bold"><?php echo e($pl['price']); ?></span>
                                            <small class="text-muted"><?php echo e($pl['billing_period']); ?></small>
                                        </td>
                                        <td>
                                            <?php if (!empty($pl['badge_text'])): ?>
                                                <span class="badge bg-warning text-dark"><?php echo e($pl['badge_text']); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted small">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($pl['is_featured']): ?>
                                                <span class="badge bg-success">Yes</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">No</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <a href="pricing.php?edit=<?php echo $pl['id']; ?>" class="btn btn-sm btn-outline-warning py-0 px-2 small me-1" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="pricing.php?action=delete&id=<?php echo $pl['id']; ?>" onclick="return confirm('Delete this pricing plan?');" class="btn btn-sm btn-outline-danger py-0 px-2 small" title="Delete">
                                                <i class="bi bi-trash"></i>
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
