<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_admin_auth();

$alert_msg = "";
$alert_type = "success";

// Handle Delete Service
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id']) && isset($conn) && $conn instanceof mysqli) {
    $id = intval($_GET['id']);
    $stmt = mysqli_prepare($conn, "DELETE FROM services WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $alert_msg = "Service #$id deleted successfully.";
        } else {
            $alert_msg = "Error deleting service: " . mysqli_error($conn);
            $alert_type = "danger";
        }
        mysqli_stmt_close($stmt);
    }
}

// Handle Add / Edit Service
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_service']) && isset($conn) && $conn instanceof mysqli) {
    $service_id     = intval($_POST['service_id'] ?? 0);
    $title          = sanitize_text($_POST['title'] ?? '');
    $category       = sanitize_text($_POST['category'] ?? 'editing');
    $description    = sanitize_text($_POST['description'] ?? '');
    $icon_class     = sanitize_text($_POST['icon_class'] ?? 'bi-film');
    $badge_text     = sanitize_text($_POST['badge_text'] ?? '');
    $features       = trim($_POST['features'] ?? '');
    $starting_price = sanitize_text($_POST['starting_price'] ?? '');
    $display_order  = intval($_POST['display_order'] ?? 0);

    if (empty($title) || empty($description)) {
        $alert_msg = "Service Title and Description are required.";
        $alert_type = "danger";
    } else {
        if ($service_id > 0) {
            // Update
            $stmt = mysqli_prepare($conn, "UPDATE services SET title = ?, category = ?, description = ?, icon_class = ?, badge_text = ?, features = ?, starting_price = ?, display_order = ? WHERE id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssssii", $title, $category, $description, $icon_class, $badge_text, $features, $starting_price, $display_order, $service_id);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_msg = "Service #$service_id updated successfully!";
                } else {
                    $alert_msg = "Database error: " . mysqli_error($conn);
                    $alert_type = "danger";
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            // Insert
            $stmt = mysqli_prepare($conn, "INSERT INTO services (title, category, description, icon_class, badge_text, features, starting_price, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssssi", $title, $category, $description, $icon_class, $badge_text, $features, $starting_price, $display_order);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_msg = "New service added successfully!";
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
$edit_service = null;
if (isset($_GET['edit']) && isset($conn) && $conn instanceof mysqli) {
    $edit_id = intval($_GET['edit']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM services WHERE id = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $edit_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $edit_service = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
}

// Fetch all services
$services_list = [];
if (isset($conn) && $conn instanceof mysqli) {
    $res = mysqli_query($conn, "SELECT * FROM services ORDER BY display_order ASC, id ASC");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $services_list[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services | Sankalp Visual Studio Admin</title>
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
            <a href="../services.php" target="_blank" class="btn btn-sm btn-outline-secondary text-light">
                <i class="bi bi-box-arrow-up-right me-1"></i> Public Services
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
        <a href="services.php" class="btn btn-sm btn-primary-orange">
            <i class="bi bi-gear-wide-connected me-1"></i> Manage Services
        </a>
        <a href="portfolio.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-collection-play me-1"></i> Manage Portfolio
        </a>
        <a href="pricing.php" class="btn btn-sm btn-outline-secondary text-light">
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
        <!-- Left: Add / Edit Form -->
        <div class="col-lg-4">
            <div class="custom-card p-4">
                <h5 class="fw-bold text-white mb-3">
                    <?php if ($edit_service): ?>
                        <i class="bi bi-pencil-square text-warning me-1"></i> Edit Service #<?php echo $edit_service['id']; ?>
                    <?php else: ?>
                        <i class="bi bi-plus-circle text-warning me-1"></i> Add New Service
                    <?php endif; ?>
                </h5>

                <form method="POST" action="services.php">
                    <input type="hidden" name="service_id" value="<?php echo $edit_service['id'] ?? 0; ?>">

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Service Title *</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. 4K Drone Aerial Shoots" required value="<?php echo e($edit_service['title'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Category *</label>
                        <input type="text" name="category" class="form-control" placeholder="e.g. production, editing, reels" required value="<?php echo e($edit_service['category'] ?? 'editing'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Bootstrap Icon Class</label>
                        <input type="text" name="icon_class" class="form-control" placeholder="bi-film, bi-phone, bi-camera-reels..." value="<?php echo e($edit_service['icon_class'] ?? 'bi-film'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Badge Text</label>
                        <input type="text" name="badge_text" class="form-control" placeholder="e.g. #1 Trending or 4K Ultra HD" value="<?php echo e($edit_service['badge_text'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Starting Price</label>
                        <input type="text" name="starting_price" class="form-control" placeholder="e.g. ₹9,999 or ₹15,000 / day" value="<?php echo e($edit_service['starting_price'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Display Order (Sort)</label>
                        <input type="number" name="display_order" class="form-control" value="<?php echo intval($edit_service['display_order'] ?? 0); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Description *</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="Detailed service description..." required><?php echo e($edit_service['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Features (Separate with ||)</label>
                        <textarea name="features" rows="3" class="form-control" placeholder="Feature 1||Feature 2||Feature 3"><?php echo e($edit_service['features'] ?? ''); ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="save_service" class="btn-primary-orange flex-grow-1 py-2">
                            <span><?php echo $edit_service ? 'Update Service' : 'Save Service'; ?></span>
                            <i class="bi bi-check-circle ms-1"></i>
                        </button>
                        <?php if ($edit_service): ?>
                            <a href="services.php" class="btn btn-outline-secondary text-light">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Current Services List -->
        <div class="col-lg-8">
            <div class="custom-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-white mb-0">Active Services</h5>
                    <span class="badge bg-dark border border-secondary text-warning">
                        Total: <?php echo count($services_list); ?>
                    </span>
                </div>

                <?php if (empty($services_list)): ?>
                    <p class="text-secondary small my-4 text-center">No services found in database.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table admin-table table-hover">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Icon</th>
                                    <th>Title & Category</th>
                                    <th>Price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($services_list as $s): ?>
                                    <tr>
                                        <td>#<?php echo $s['display_order']; ?></td>
                                        <td>
                                            <i class="bi <?php echo e($s['icon_class'] ?? 'bi-film'); ?> fs-4 text-warning"></i>
                                        </td>
                                        <td>
                                            <strong class="text-white d-block"><?php echo e($s['title']); ?></strong>
                                            <small class="text-muted"><?php echo e($s['category']); ?> <?php if (!empty($s['badge_text'])) echo '• ' . e($s['badge_text']); ?></small>
                                        </td>
                                        <td>
                                            <span class="text-warning fw-bold"><?php echo e($s['starting_price'] ?? 'Quote'); ?></span>
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <a href="services.php?edit=<?php echo $s['id']; ?>" class="btn btn-sm btn-outline-warning py-0 px-2 small me-1" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="services.php?action=delete&id=<?php echo $s['id']; ?>" onclick="return confirm('Delete this service?');" class="btn btn-sm btn-outline-danger py-0 px-2 small" title="Delete">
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
