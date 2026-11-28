<?php
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_admin_auth();

$alert_msg = "";
$alert_type = "success";

// Handle Delete Project
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id']) && isset($conn) && $conn instanceof mysqli) {
    $id = intval($_GET['id']);
    $stmt = mysqli_prepare($conn, "DELETE FROM portfolio WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $alert_msg = "Project #$id removed from portfolio.";
        } else {
            $alert_msg = "Could not delete project: " . mysqli_error($conn);
            $alert_type = "danger";
        }
        mysqli_stmt_close($stmt);
    }
}

// Handle Add or Edit Project
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_project']) && isset($conn) && $conn instanceof mysqli) {
    $project_id   = intval($_POST['project_id'] ?? 0);
    $title        = sanitize_text($_POST['title'] ?? '');
    $category     = sanitize_text($_POST['category'] ?? 'reels');
    $client_name  = sanitize_text($_POST['client_name'] ?? '');
    $views_count  = sanitize_text($_POST['views_count'] ?? '+1.0M Views');
    $video_url    = sanitize_text($_POST['video_url'] ?? '#');
    $description  = sanitize_text($_POST['description'] ?? '');
    $existing_img = sanitize_text($_POST['existing_image'] ?? '');

    if (empty($title)) {
        $alert_msg = "Project title is required.";
        $alert_type = "danger";
    } else {
        $image_path = $existing_img;

        // Check if new image was uploaded
        if (isset($_FILES['project_image']) && $_FILES['project_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $target_dir = __DIR__ . "/../assets/images/uploads";
            $upload_res = upload_secure_image($_FILES['project_image'], $target_dir);

            if ($upload_res['success']) {
                $image_path = 'assets/images/uploads/' . $upload_res['filename'];
            } else {
                $alert_msg = "Image upload failed: " . $upload_res['error'];
                $alert_type = "danger";
            }
        }

        if (empty($alert_msg) || $alert_type !== 'danger') {
            if ($project_id > 0) {
                // Update
                $stmt = mysqli_prepare($conn, "UPDATE portfolio SET title = ?, category = ?, client_name = ?, views_count = ?, video_url = ?, image = ?, description = ? WHERE id = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "sssssssi", $title, $category, $client_name, $views_count, $video_url, $image_path, $description, $project_id);
                    if (mysqli_stmt_execute($stmt)) {
                        $alert_msg = "Project #$project_id updated successfully!";
                    } else {
                        $alert_msg = "Error updating project: " . mysqli_error($conn);
                        $alert_type = "danger";
                    }
                    mysqli_stmt_close($stmt);
                }
            } else {
                // Insert
                $stmt = mysqli_prepare($conn, "INSERT INTO portfolio (title, category, client_name, views_count, video_url, image, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "sssssss", $title, $category, $client_name, $views_count, $video_url, $image_path, $description);
                    if (mysqli_stmt_execute($stmt)) {
                        $alert_msg = "New portfolio project added successfully!";
                    } else {
                        $alert_msg = "Error adding project: " . mysqli_error($conn);
                        $alert_type = "danger";
                    }
                    mysqli_stmt_close($stmt);
                }
            }
        }
    }
}

// Check if Editing a specific project
$edit_item = null;
if (isset($_GET['edit']) && isset($conn) && $conn instanceof mysqli) {
    $edit_id = intval($_GET['edit']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM portfolio WHERE id = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $edit_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $edit_item = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    }
}

// Fetch all portfolio items with search & category filter
$filter_cat = trim($_GET['cat'] ?? 'all');
$search     = trim($_GET['search'] ?? '');

$portfolio_list = [];
if (isset($conn) && $conn instanceof mysqli) {
    $sql = "SELECT * FROM portfolio WHERE 1=1";
    $params = [];
    $types  = "";

    if ($filter_cat !== 'all') {
        $sql .= " AND category = ?";
        $params[] = $filter_cat;
        $types .= "s";
    }

    if (!empty($search)) {
        $sql .= " AND (title LIKE ? OR client_name LIKE ? OR description LIKE ?)";
        $sTerm = "%" . $search . "%";
        $params[] = $sTerm;
        $params[] = $sTerm;
        $params[] = $sTerm;
        $types .= "sss";
    }

    $sql .= " ORDER BY id DESC";

    if (!empty($params)) {
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            while ($r = mysqli_fetch_assoc($res)) {
                $portfolio_list[] = $r;
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        $res = mysqli_query($conn, $sql);
        if ($res) {
            while ($r = mysqli_fetch_assoc($res)) {
                $portfolio_list[] = $r;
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
    <title>Manage Portfolio Projects | Sankalp Visual Studio</title>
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
            <a href="../portfolio.php" target="_blank" class="btn btn-sm btn-outline-secondary text-light">
                <i class="bi bi-box-arrow-up-right me-1"></i> Public Portfolio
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
        <a href="employees.php" class="btn btn-sm btn-outline-secondary text-light">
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
        <a href="portfolio.php" class="btn btn-sm btn-primary-orange">
            <i class="bi bi-collection-play me-1"></i> Manage Portfolio
        </a>
        <a href="services.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-gear-wide-connected me-1"></i> Manage Services
        </a>
        <a href="pricing.php" class="btn btn-sm btn-outline-secondary text-light">
            <i class="bi bi-tags me-1"></i> Pricing Plans
        </a>
    </div>

    <?php if (!empty($alert_msg)): ?>
        <div class="alert alert-<?php echo $alert_type; ?> bg-dark border-<?php echo $alert_type; ?> text-<?php echo $alert_type; ?> py-2 px-3 mb-4">
            <?php echo $alert_msg; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Left: Add / Edit Project Form -->
        <div class="col-lg-4">
            <div class="custom-card p-4">
                <h5 class="fw-bold text-white mb-3">
                    <?php if ($edit_item): ?>
                        <i class="bi bi-pencil-square text-warning me-1"></i> Edit Project #<?php echo $edit_item['id']; ?>
                    <?php else: ?>
                        <i class="bi bi-plus-circle text-warning me-1"></i> Add New Showreel
                    <?php endif; ?>
                </h5>

                <form method="POST" action="portfolio.php" enctype="multipart/form-data">
                    <input type="hidden" name="project_id" value="<?php echo $edit_item['id'] ?? 0; ?>">
                    <input type="hidden" name="existing_image" value="<?php echo e($edit_item['image'] ?? ''); ?>">

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Project Title *</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Surat Diamond Brand Film" required value="<?php echo e($edit_item['title'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Category *</label>
                        <?php $selected_cat = $edit_item['category'] ?? 'ai_ads_reels'; ?>
                        <select name="category" class="form-select">
                            <option value="ugc" <?php if ($selected_cat === 'ugc') echo 'selected'; ?>>📂 UGC Content</option>
                            <option value="short_films" <?php if ($selected_cat === 'short_films') echo 'selected'; ?>>📂 Short Films</option>
                            <option value="personal_branding" <?php if ($selected_cat === 'personal_branding') echo 'selected'; ?>>📂 Personal Branding</option>
                            <option value="event_videos" <?php if ($selected_cat === 'event_videos') echo 'selected'; ?>>📂 Event Videos</option>
                            <option value="ai_ads_reels" <?php if ($selected_cat === 'ai_ads_reels') echo 'selected'; ?>>📂 Ai Ads & Reels</option>
                            <option value="commercial" <?php if ($selected_cat === 'commercial') echo 'selected'; ?>>Commercial Brand Film</option>
                            <option value="youtube" <?php if ($selected_cat === 'youtube') echo 'selected'; ?>>YouTube 4K Long-Form</option>
                            <option value="reels" <?php if ($selected_cat === 'reels') echo 'selected'; ?>>Viral Reels / Shorts</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Client / Brand Name</label>
                        <input type="text" name="client_name" class="form-control" placeholder="e.g. Varachha Diamond Co." value="<?php echo e($edit_item['client_name'] ?? ''); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Metrics Badge</label>
                        <input type="text" name="views_count" class="form-control" placeholder="e.g. +2.4M Views or 3.8x ROAS" value="<?php echo e($edit_item['views_count'] ?? '+1.5M Views'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Video URL (Google Drive / YouTube / Instagram) *</label>
                        <input type="url" name="video_url" class="form-control" placeholder="https://drive.google.com/file/d/... or YouTube link" value="<?php echo e($edit_item['video_url'] ?? ''); ?>">
                        <div class="p-2 mt-2 rounded-2" style="background:rgba(2,20,28,0.7); border:1px solid rgba(247,185,20,0.3); font-size:11.5px;">
                            <strong class="text-warning"><i class="bi bi-google-play me-1"></i> Sir's Google Drive Video Tip:</strong>
                            <p class="text-secondary mb-0 mt-1" style="line-height:1.4;">
                                In Google Drive, right-click the video ➔ Click <strong>Share</strong> ➔ Change permission to <strong>"Anyone with the link can view"</strong> ➔ Click <strong>Copy Link</strong> and paste it here! The website will automatically embed it!
                            </p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Project Thumbnail Image (JPG, PNG, WebP)</label>
                        <input type="file" name="project_image" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <?php if (!empty($edit_item['image'])): ?>
                            <small class="text-secondary d-block mt-1">Current: <code><?php echo e($edit_item['image']); ?></code></small>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-secondary">Description</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="Key editing details, hook pacing, sound effects..."><?php echo e($edit_item['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="save_project" class="btn-primary-orange flex-grow-1 py-2">
                            <span><?php echo $edit_item ? 'Update Project' : 'Save to Gallery'; ?></span>
                            <i class="bi bi-check-circle ms-1"></i>
                        </button>
                        <?php if ($edit_item): ?>
                            <a href="portfolio.php" class="btn btn-outline-secondary text-light">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Current Portfolio List -->
        <div class="col-lg-8">
            <div class="custom-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-white mb-0">Active Portfolio Items</h5>
                        <small class="text-secondary">Projects currently live on portfolio.php</small>
                    </div>
                    <span class="badge bg-dark border border-secondary text-warning">
                        Total: <?php echo count($portfolio_list); ?>
                    </span>
                </div>

                <!-- Filter toolbar -->
                <form method="GET" action="portfolio.php" class="row g-2 mb-3">
                    <div class="col-sm-7">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Filter by title or client..." value="<?php echo e($search); ?>">
                    </div>
                    <div class="col-sm-3">
                        <select name="cat" class="form-select form-select-sm">
                            <option value="all">All Categories</option>
                            <option value="ugc" <?php if ($filter_cat === 'ugc') echo 'selected'; ?>>📂 UGC Content</option>
                            <option value="short_films" <?php if ($filter_cat === 'short_films') echo 'selected'; ?>>📂 Short Films</option>
                            <option value="personal_branding" <?php if ($filter_cat === 'personal_branding') echo 'selected'; ?>>📂 Personal Branding</option>
                            <option value="event_videos" <?php if ($filter_cat === 'event_videos') echo 'selected'; ?>>📂 Event Videos</option>
                            <option value="ai_ads_reels" <?php if ($filter_cat === 'ai_ads_reels') echo 'selected'; ?>>📂 Ai Ads & Reels</option>
                            <option value="commercial" <?php if ($filter_cat === 'commercial') echo 'selected'; ?>>Commercial</option>
                            <option value="youtube" <?php if ($filter_cat === 'youtube') echo 'selected'; ?>>YouTube</option>
                            <option value="reels" <?php if ($filter_cat === 'reels') echo 'selected'; ?>>Reels</option>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <button type="submit" class="btn btn-sm btn-outline-warning w-100">Filter</button>
                    </div>
                </form>

                <?php if (empty($portfolio_list)): ?>
                    <p class="text-secondary small my-4 text-center">No projects found. Use the form on the left to add your first showreel.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table admin-table table-hover">
                            <thead>
                                <tr>
                                    <th>Thumb</th>
                                    <th>Title & Client</th>
                                    <th>Category</th>
                                    <th>Metric</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($portfolio_list as $p): ?>
                                    <tr>
                                        <td>
                                            <div style="width:48px;height:48px;border-radius:10px;overflow:hidden;background:#020f16;">
                                                <img src="../<?php echo e(!empty($p['image']) ? $p['image'] : 'assets/images/uploads/reels-thumb.jpg'); ?>" style="width:100%;height:100%;object-fit:cover;">
                                            </div>
                                        </td>
                                        <td>
                                            <strong class="text-white d-block"><?php echo e($p['title']); ?></strong>
                                            <small class="text-muted"><?php echo e($p['client_name'] ?? 'N/A'); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-dark border border-secondary text-light">
                                                <?php echo strtoupper(e($p['category'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning text-dark"><?php echo e($p['views_count']); ?></span>
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <a href="portfolio.php?edit=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-warning py-0 px-2 small me-1" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="portfolio.php?action=delete&id=<?php echo $p['id']; ?>" onclick="return confirm('Delete this project from portfolio?');" class="btn btn-sm btn-outline-danger py-0 px-2 small" title="Delete">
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
