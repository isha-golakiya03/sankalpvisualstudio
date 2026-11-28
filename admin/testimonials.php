<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_admin_auth();

$alert_msg = "";
$alert_type = "success";

// Check if status column exists, else auto-add
if (isset($conn) && $conn instanceof mysqli) {
    $col_check = @mysqli_query($conn, "SHOW COLUMNS FROM testimonials LIKE 'status'");
    if (!$col_check || mysqli_num_rows($col_check) === 0) {
        @mysqli_query($conn, "ALTER TABLE `testimonials` ADD COLUMN `status` ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Approved' AFTER `review`");
        @mysqli_query($conn, "ALTER TABLE `testimonials` ADD COLUMN `admin_notes` TEXT NULL AFTER `status`");
    }
}

// Handle Approve / Reject Actions
if (isset($_GET['action']) && isset($_GET['id']) && isset($conn) && $conn instanceof mysqli) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'approve') {
        $stmt = mysqli_prepare($conn, "UPDATE testimonials SET status = 'Approved' WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                $alert_msg = "Review #$id has been APPROVED and is now live on the website!";
                
                // Log approval
                @mysqli_query($conn, "INSERT INTO review_approvals (testimonial_id, action, admin_id, notes) VALUES ($id, 'Approved', {$_SESSION['admin_id']}, 'Approved via Admin Panel')");
            }
            mysqli_stmt_close($stmt);
        }
    } elseif ($action === 'reject') {
        $stmt = mysqli_prepare($conn, "UPDATE testimonials SET status = 'Rejected' WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                $alert_msg = "Review #$id has been REJECTED and will not be displayed.";
                
                // Log rejection
                @mysqli_query($conn, "INSERT INTO review_approvals (testimonial_id, action, admin_id, notes) VALUES ($id, 'Rejected', {$_SESSION['admin_id']}, 'Rejected via Admin Panel')");
            }
            mysqli_stmt_close($stmt);
        }
    } elseif ($action === 'delete') {
        $stmt = mysqli_prepare($conn, "DELETE FROM testimonials WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                $alert_msg = "Testimonial #$id deleted successfully.";
            } else {
                $alert_msg = "Error deleting review: " . mysqli_error($conn);
                $alert_type = "danger";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// Handle Add / Edit Review Form
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_testimonial']) && isset($conn) && $conn instanceof mysqli) {
    $review_id   = intval($_POST['review_id'] ?? 0);
    $client_name = sanitize_text($_POST['client_name'] ?? '');
    $designation = sanitize_text($_POST['designation'] ?? 'Client, Surat');
    $rating      = intval($_POST['rating'] ?? 5);
    $review      = sanitize_text($_POST['review'] ?? '');
    $status      = sanitize_text($_POST['status'] ?? 'Approved');
    $admin_notes = sanitize_text($_POST['admin_notes'] ?? '');

    if ($rating < 1 || $rating > 5) $rating = 5;

    if (empty($client_name) || empty($review)) {
        $alert_msg = "Client Name and Review are required.";
        $alert_type = "danger";
    } else {
        if ($review_id > 0) {
            // Update
            $stmt = mysqli_prepare($conn, "UPDATE testimonials SET client_name = ?, designation = ?, rating = ?, review = ?, status = ?, admin_notes = ? WHERE id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssisssi", $client_name, $designation, $rating, $review, $status, $admin_notes, $review_id);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_msg = "Testimonial #$review_id updated successfully!";
                } else {
                    $alert_msg = "Database error: " . mysqli_error($conn);
                    $alert_type = "danger";
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            // Insert
            $stmt = mysqli_prepare($conn, "INSERT INTO testimonials (client_name, designation, rating, review, status, admin_notes) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssisss", $client_name, $designation, $rating, $review, $status, $admin_notes);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_msg = "New testimonial saved successfully!";
                } else {
                    $alert_msg = "Database error: " . mysqli_error($conn);
                    $alert_type = "danger";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Edit lookup
$edit_review = null;
if (isset($_GET['edit']) && isset($conn) && $conn instanceof mysqli) {
    $edit_id = intval($_GET['edit']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM testimonials WHERE id = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $edit_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $edit_review = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
}

// Filter status
$filter_status = trim($_GET['status'] ?? 'all');
$testimonials_list = [];
if (isset($conn) && $conn instanceof mysqli) {
    $sql = "SELECT * FROM testimonials WHERE 1=1";
    if ($filter_status !== 'all' && in_array($filter_status, ['Pending', 'Approved', 'Rejected'], true)) {
        $sql .= " AND status = '$filter_status'";
    }
    $sql .= " ORDER BY id DESC";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $testimonials_list[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Client Reviews | Sankalp Visual Studio Admin</title>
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
            <a href="../testimonials.php" target="_blank" class="btn btn-sm btn-outline-secondary text-light">
                <i class="bi bi-box-arrow-up-right me-1"></i> Public Reviews Page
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
        <a href="employees.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-people-fill me-1"></i> Employees
        </a>
        <a href="projects.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-kanban-fill me-1"></i> Projects
        </a>
        <a href="tasks.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-check2-square me-1"></i> Tasks
        </a>
        <a href="testimonials.php" class="btn btn-sm btn-primary-orange">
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
        <!-- Left: Form to Add/Edit Review -->
        <div class="col-lg-4">
            <div class="custom-card p-4">
                <h5 class="fw-bold text-white mb-3">
                    <?php echo $edit_review ? 'Edit Client Review #' . $edit_review['id'] : 'Add New Client Review'; ?>
                </h5>

                <form method="POST" action="testimonials.php">
                    <input type="hidden" name="review_id" value="<?php echo $edit_review['id'] ?? 0; ?>">

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Client Full Name *</label>
                        <input type="text" name="client_name" class="form-control" required value="<?php echo e($edit_review['client_name'] ?? ''); ?>" placeholder="e.g. Rahul Patel">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Designation & City</label>
                        <input type="text" name="designation" class="form-control" value="<?php echo e($edit_review['designation'] ?? 'Client, Surat'); ?>" placeholder="e.g. Textile Founder, Surat">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Star Rating (1 - 5)</label>
                        <select name="rating" class="form-select">
                            <option value="5" <?php echo (($edit_review['rating'] ?? 5) == 5) ? 'selected' : ''; ?>>★★★★★ (5 Stars - Exceptional)</option>
                            <option value="4" <?php echo (($edit_review['rating'] ?? 5) == 4) ? 'selected' : ''; ?>>★★★★☆ (4 Stars - Very Good)</option>
                            <option value="3" <?php echo (($edit_review['rating'] ?? 5) == 3) ? 'selected' : ''; ?>>★★★☆☆ (3 Stars - Average)</option>
                            <option value="2" <?php echo (($edit_review['rating'] ?? 5) == 2) ? 'selected' : ''; ?>>★★☆☆☆ (2 Stars - Fair)</option>
                            <option value="1" <?php echo (($edit_review['rating'] ?? 5) == 1) ? 'selected' : ''; ?>>★☆☆☆☆ (1 Star - Poor)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Publication Status *</label>
                        <select name="status" class="form-select">
                            <option value="Approved" <?php echo (($edit_review['status'] ?? 'Approved') === 'Approved') ? 'selected' : ''; ?>>Approved (Live on Public Website)</option>
                            <option value="Pending" <?php echo (($edit_review['status'] ?? '') === 'Pending') ? 'selected' : ''; ?>>Pending (Under Moderation)</option>
                            <option value="Rejected" <?php echo (($edit_review['status'] ?? '') === 'Rejected') ? 'selected' : ''; ?>>Rejected (Hidden)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Review Content *</label>
                        <textarea name="review" rows="4" class="form-control" required placeholder="Write or paste client feedback here..."><?php echo e($edit_review['review'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Admin Verification Notes</label>
                        <input type="text" name="admin_notes" class="form-control" value="<?php echo e($edit_review['admin_notes'] ?? ''); ?>" placeholder="e.g. Verified via WhatsApp / Google Review">
                    </div>

                    <button type="submit" name="save_testimonial" class="btn-primary-orange w-100 py-2">
                        <span><?php echo $edit_review ? 'Update Review' : 'Save & Publish Review'; ?></span>
                    </button>

                    <?php if ($edit_review): ?>
                        <a href="testimonials.php" class="btn btn-sm btn-outline-secondary w-100 mt-2">Cancel Edit</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Right: Reviews List with Filters & Approval Buttons -->
        <div class="col-lg-8">
            <div class="custom-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-white mb-0">Client Reviews Moderation</h5>
                        <small class="text-secondary">Only Approved reviews appear on the live website</small>
                    </div>

                    <!-- Status Filter Tabs -->
                    <div class="btn-group btn-group-sm">
                        <a href="testimonials.php?status=all" class="btn btn-outline-secondary <?php echo ($filter_status === 'all') ? 'active text-warning' : 'text-light'; ?>">All</a>
                        <a href="testimonials.php?status=Pending" class="btn btn-outline-secondary <?php echo ($filter_status === 'Pending') ? 'active text-warning' : 'text-light'; ?>">Pending</a>
                        <a href="testimonials.php?status=Approved" class="btn btn-outline-secondary <?php echo ($filter_status === 'Approved') ? 'active text-warning' : 'text-light'; ?>">Approved</a>
                        <a href="testimonials.php?status=Rejected" class="btn btn-outline-secondary <?php echo ($filter_status === 'Rejected') ? 'active text-warning' : 'text-light'; ?>">Rejected</a>
                    </div>
                </div>

                <?php if (empty($testimonials_list)): ?>
                    <p class="text-secondary small my-4 text-center">No reviews found matching the selected filter.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table admin-table align-middle">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Rating & Review</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($testimonials_list as $t): ?>
                                    <tr>
                                        <td style="min-width: 170px;">
                                            <strong class="text-white d-block"><?php echo e($t['client_name']); ?></strong>
                                            <small class="text-muted d-block"><?php echo e($t['designation']); ?></small>
                                            <small class="text-secondary" style="font-size:11px;"><?php echo date("M d, Y", strtotime($t['created_at'])); ?></small>
                                        </td>
                                        <td>
                                            <div class="text-warning small mb-1">
                                                <?php for ($i = 0; $i < (int)($t['rating'] ?? 5); $i++): ?>★<?php endfor; ?>
                                            </div>
                                            <p class="text-light small mb-0" style="max-width: 320px; line-height: 1.5;">
                                                "<?php echo e($t['review']); ?>"
                                            </p>
                                            <?php if (!empty($t['admin_notes'])): ?>
                                                <small class="text-info d-block mt-1"><i class="bi bi-info-circle me-1"></i>Note: <?php echo e($t['admin_notes']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $st = $t['status'] ?? 'Approved';
                                            if ($st === 'Approved') {
                                                echo '<span class="badge bg-success">Approved (Live)</span>';
                                            } elseif ($st === 'Pending') {
                                                echo '<span class="badge bg-warning text-dark">Pending Approval</span>';
                                            } else {
                                                echo '<span class="badge bg-danger">Rejected</span>';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                <?php if (($t['status'] ?? '') !== 'Approved'): ?>
                                                    <a href="testimonials.php?action=approve&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-success py-0 px-2" style="font-size:12px;">
                                                        <i class="bi bi-check-lg me-1"></i> Approve
                                                    </a>
                                                <?php endif; ?>

                                                <?php if (($t['status'] ?? '') !== 'Rejected'): ?>
                                                    <a href="testimonials.php?action=reject&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size:12px;">
                                                        <i class="bi bi-x-lg me-1"></i> Reject
                                                    </a>
                                                <?php endif; ?>

                                                <div class="d-flex gap-1 mt-1">
                                                    <a href="testimonials.php?edit=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-warning py-0 px-2" style="font-size:12px;">
                                                        Edit
                                                    </a>
                                                    <a href="testimonials.php?action=delete&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size:12px;" onclick="return confirm('Delete this review completely?');">
                                                        Delete
                                                    </a>
                                                </div>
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
