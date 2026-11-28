<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_admin_auth();

$alert_msg = "";
$alert_type = "success";

// Handle Actions: Mark as Read / Mark as Contacted / Delete
if (isset($_GET['action']) && isset($_GET['id']) && isset($conn) && $conn instanceof mysqli) {
    $id = intval($_GET['id']);
    
    if ($_GET['action'] === 'delete') {
        $stmt = mysqli_prepare($conn, "DELETE FROM messages WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                $alert_msg = "Enquiry #$id deleted successfully.";
            } else {
                $alert_msg = "Could not delete enquiry: " . mysqli_error($conn);
                $alert_type = "danger";
            }
            mysqli_stmt_close($stmt);
        }
    } elseif ($_GET['action'] === 'mark_read') {
        $stmt = mysqli_prepare($conn, "UPDATE messages SET status = 'Read' WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                $alert_msg = "Enquiry #$id marked as Read.";
            }
            mysqli_stmt_close($stmt);
        }
    } elseif ($_GET['action'] === 'mark_contacted') {
        $stmt = mysqli_prepare($conn, "UPDATE messages SET status = 'Contacted' WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                $alert_msg = "Enquiry #$id marked as Contacted.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// Search and Status Filters
$filter_status = trim($_GET['status'] ?? 'all');
$search_query  = trim($_GET['search'] ?? '');

$all_messages = [];
if (isset($conn) && $conn instanceof mysqli) {
    $sql = "SELECT * FROM messages WHERE 1=1";
    $params = [];
    $types  = "";

    if ($filter_status !== 'all' && in_array($filter_status, ['Unread', 'Read', 'Contacted'], true)) {
        $sql .= " AND status = ?";
        $params[] = $filter_status;
        $types .= "s";
    }

    if (!empty($search_query)) {
        $sql .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ? OR subject LIKE ? OR message LIKE ?)";
        $searchTerm = "%" . $search_query . "%";
        for ($i = 0; $i < 5; $i++) {
            $params[] = $searchTerm;
            $types .= "s";
        }
    }

    $sql .= " ORDER BY id DESC";

    if (!empty($params)) {
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            while ($r = mysqli_fetch_assoc($res)) {
                $all_messages[] = $r;
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        $res = mysqli_query($conn, $sql);
        if ($res) {
            while ($r = mysqli_fetch_assoc($res)) {
                $all_messages[] = $r;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Enquiries & Leads | Sankalp Visual Studio</title>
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
            <a href="../contact.php" target="_blank" class="btn btn-sm btn-outline-secondary text-light">
                <i class="bi bi-box-arrow-up-right me-1"></i> Public Contact Form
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
        <a href="messages.php" class="btn btn-sm btn-primary-orange">
            <i class="bi bi-envelope me-1"></i> Enquiries & Leads
        </a>
        <a href="services.php" class="btn btn-sm btn-outline-secondary text-light">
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

    <!-- Filter & Search Toolbar -->
    <div class="custom-card p-3 mb-4">
        <form method="GET" action="messages.php" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search by name, email, phone, message..." value="<?php echo e($search_query); ?>">
                </div>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="all" <?php if ($filter_status === 'all') echo 'selected'; ?>>All Enquiries (Status)</option>
                    <option value="Unread" <?php if ($filter_status === 'Unread') echo 'selected'; ?>>Unread Only</option>
                    <option value="Read" <?php if ($filter_status === 'Read') echo 'selected'; ?>>Read</option>
                    <option value="Contacted" <?php if ($filter_status === 'Contacted') echo 'selected'; ?>>Contacted</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary-orange w-100">
                    <i class="bi bi-filter"></i> Apply
                </button>
                <?php if (!empty($search_query) || $filter_status !== 'all'): ?>
                    <a href="messages.php" class="btn btn-outline-secondary text-light">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Enquiries Table -->
    <div class="custom-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
                <h4 class="fw-bold text-white mb-0">Client Enquiries & Leads</h4>
                <small class="text-secondary">Captured from contact.php in Surat</small>
            </div>
            <span class="badge bg-dark border border-secondary text-warning px-3 py-2">
                Total Leads: <?php echo count($all_messages); ?>
            </span>
        </div>

        <?php if (empty($all_messages)): ?>
            <div class="p-5 text-center text-secondary">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                <p>No enquiries found matching your search or filter.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table admin-table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date / Time</th>
                            <th>Client Info</th>
                            <th>Subject & Service</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_messages as $row): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td class="small text-secondary" style="white-space:nowrap;">
                                    <?php echo date("M d, Y", strtotime($row['created_at'])); ?><br>
                                    <small><?php echo date("h:i A", strtotime($row['created_at'])); ?></small>
                                </td>
                                <td>
                                    <strong class="text-white d-block"><?php echo e($row['name']); ?></strong>
                                    <div class="small my-1">
                                        <a href="tel:<?php echo e($row['phone']); ?>" class="text-warning text-decoration-none me-2">
                                            📞 <?php echo e($row['phone']); ?>
                                        </a>
                                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $row['phone']); ?>?text=Hello%20<?php echo urlencode($row['name']); ?>,%20thank%20you%20for%20contacting%20Sankalp%20Visual%20Studio." target="_blank" class="badge bg-success text-decoration-none">
                                            WhatsApp
                                        </a>
                                    </div>
                                    <small class="text-muted">
                                        <a href="mailto:<?php echo e($row['email']); ?>" class="text-secondary text-decoration-none">
                                            ✉️ <?php echo e($row['email']); ?>
                                        </a>
                                    </small>
                                </td>
                                <td>
                                    <div class="fw-bold text-light"><?php echo e($row['subject'] ?? 'Enquiry'); ?></div>
                                    <span class="badge bg-dark border border-secondary text-warning small mt-1">
                                        <?php echo e($row['service']); ?>
                                    </span>
                                </td>
                                <td style="max-width: 280px;">
                                    <div class="small text-light" style="max-height: 90px; overflow-y: auto;">
                                        <?php echo nl2br(e($row['message'])); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($row['status'] === 'Unread'): ?>
                                        <span class="badge bg-danger">Unread</span>
                                    <?php elseif ($row['status'] === 'Contacted'): ?>
                                        <span class="badge bg-primary">Contacted</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Read</span>
                                    <?php endif; ?>
                                </td>
                                <td style="white-space:nowrap;">
                                    <?php if ($row['status'] === 'Unread'): ?>
                                        <a href="messages.php?action=mark_read&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info py-0 px-2 small me-1" title="Mark as Read">
                                            ✓ Read
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($row['status'] !== 'Contacted'): ?>
                                        <a href="messages.php?action=mark_contacted&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-success py-0 px-2 small me-1" title="Mark as Contacted">
                                            ✓ Done
                                        </a>
                                    <?php endif; ?>
                                    <a href="messages.php?action=delete&id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to permanently delete this lead?');" class="btn btn-sm btn-outline-danger py-0 px-2 small" title="Delete">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
