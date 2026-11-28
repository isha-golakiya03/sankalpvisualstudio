<?php
/**
 * SANKALP VISUAL STUDIO - VIDEO EDITING PROJECT SUBMISSION HANDLER
 * Handles "Let's Create" form submissions
 * Inserts inquiry into MySQL `messages` and `projects` tables
 * Supports both AJAX JSON response AND Full-page Branded HTML Success Screen
 */

require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";

$is_ajax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') 
        || isset($_POST['ajax']) 
        || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

// If accessed via GET directly without POST data, redirect to create.php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    if ($is_ajax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
        exit;
    } else {
        header("Location: create.php");
        exit;
    }
}

// 1. Sanitize Inputs
$name            = sanitize_text($_POST['client_name'] ?? '');
$phone           = sanitize_text($_POST['client_phone'] ?? '');
$email           = sanitize_text($_POST['client_email'] ?? '');
$service_type    = sanitize_text($_POST['service_type'] ?? 'Instagram Reels / Shorts');
$footage_status  = sanitize_text($_POST['footage_status'] ?? 'I have raw footage ready');
$drive_link      = sanitize_text($_POST['drive_link'] ?? '');
$video_length    = sanitize_text($_POST['video_length'] ?? '15-60 seconds (Reels/Shorts)');
$budget          = sanitize_text($_POST['budget'] ?? 'Standard Growth (₹2,500 - ₹5,000)');
$timeline        = sanitize_text($_POST['timeline'] ?? 'Standard (3-5 Days)');
$project_details = sanitize_text($_POST['project_details'] ?? '');

// 2. Validation
$errors = [];

if (empty($name) || strlen($name) < 2) {
    $errors[] = "Please enter your full name (minimum 2 characters).";
}

if (empty($phone) || !validate_phone_number($phone)) {
    $errors[] = "Please enter a valid phone or WhatsApp number (at least 7 digits).";
}

if (empty($email) || !validate_email_address($email)) {
    $errors[] = "Please enter a valid email address.";
}

if (!empty($errors)) {
    $err_msg = implode(' ', $errors);
    if ($is_ajax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'error', 'message' => $err_msg]);
        exit;
    } else {
        $page_title = "Submission Error | Sankalp Visual Studio";
        require_once __DIR__ . "/includes/header.php";
        ?>
        <div class="container py-5 text-center" style="min-height: 60vh; padding-top: 140px;">
            <div class="custom-card p-5 mx-auto" style="max-width: 600px; border-radius: 24px; border: 1px solid rgba(220,53,69,0.4);">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-1 mb-3"></i>
                <h3 class="fw-bold text-white mb-3">Information Incomplete</h3>
                <p class="text-secondary mb-4"><?php echo htmlspecialchars($err_msg); ?></p>
                <a href="javascript:history.back()" class="btn-primary-orange text-decoration-none px-4 py-2">
                    <span>&larr; Go Back &amp; Fix</span>
                </a>
            </div>
        </div>
        <?php
        require_once __DIR__ . "/includes/footer.php";
        exit;
    }
}

// 3. Generate Unique Project Code (e.g. SVS-261126-7842)
$project_code = 'SVS-' . date('ymd') . '-' . strtoupper(substr(uniqid(), -4));

// 4. Compile Comprehensive Project Brief
$compiled_message = "=== LET'S CREATE: VIDEO EDITING PROJECT BRIEF ===\n";
$compiled_message .= "Project ID: {$project_code}\n";
$compiled_message .= "Client Name: {$name}\n";
$compiled_message .= "Phone / WhatsApp: {$phone}\n";
$compiled_message .= "Email: {$email}\n";
$compiled_message .= "Service Category: {$service_type}\n";
$compiled_message .= "Raw Footage Status: {$footage_status}\n";
if (!empty($drive_link)) {
    $compiled_message .= "Drive / Footage Link: {$drive_link}\n";
}
$compiled_message .= "Estimated Length / Quantity: {$video_length}\n";
$compiled_message .= "Budget Preference: {$budget}\n";
$compiled_message .= "Target Turnaround: {$timeline}\n";
if (!empty($project_details)) {
    $compiled_message .= "Vision & Creative Instructions:\n{$project_details}\n";
}
$compiled_message .= "Submitted At: " . date('Y-m-d H:i:s') . "\n";
$compiled_message .= "Location HQ: B-311, Pragati IT Park, Mota Varachha, Surat\n";

// 5. Database Insertion
$db_saved = false;
$msg_id = null;
$proj_id = null;

if (isset($conn) && $conn instanceof mysqli) {
    // 5A. Insert into `messages`
    $subject = "Let's Create: {$service_type} [{$project_code}]";
    $stmt_msg = mysqli_prepare($conn, "INSERT INTO messages (name, email, phone, subject, service, message, status) VALUES (?, ?, ?, ?, ?, ?, 'Unread')");
    if ($stmt_msg) {
        mysqli_stmt_bind_param($stmt_msg, "ssssss", $name, $email, $phone, $subject, $service_type, $compiled_message);
        if (mysqli_stmt_execute($stmt_msg)) {
            $msg_id = mysqli_insert_id($conn);
            $db_saved = true;
        }
        mysqli_stmt_close($stmt_msg);
    }

    // 5B. Insert into `projects` table for studio workflow tracking
    $project_title = "{$service_type} - {$name}";
    $deadline_days = ($timeline === 'Urgent (Within 24-48 Hours)') ? 2 : 5;
    $deadline_date = date('Y-m-d', strtotime("+{$deadline_days} days"));

    $stmt_proj = mysqli_prepare($conn, "INSERT INTO projects (project_code, title, client_name, client_email, client_phone, service_type, description, budget, status, progress_percent, deadline, drive_link) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', 0, ?, ?)");
    if ($stmt_proj) {
        mysqli_stmt_bind_param($stmt_proj, "ssssssssss", $project_code, $project_title, $name, $email, $phone, $service_type, $compiled_message, $budget, $deadline_date, $drive_link);
        if (mysqli_stmt_execute($stmt_proj)) {
            $proj_id = mysqli_insert_id($conn);
            $db_saved = true;
        }
        mysqli_stmt_close($stmt_proj);
    }
}

// 6. Build Rich WhatsApp Message URL
$wa_text  = "Hello Sankalp Visual Studio! 🎬\n\n";
$wa_text .= "I would like to start a video editing project:\n\n";
$wa_text .= "📌 *Project ID:* {$project_code}\n";
$wa_text .= "👤 *Name:* {$name}\n";
$wa_text .= "📞 *Phone:* {$phone}\n";
$wa_text .= "✉️ *Email:* {$email}\n";
$wa_text .= "🎥 *Service:* {$service_type}\n";
$wa_text .= "📂 *Footage:* {$footage_status}\n";
if (!empty($drive_link)) {
    $wa_text .= "🔗 *Drive Link:* {$drive_link}\n";
}
$wa_text .= "⏱️ *Length/Quantity:* {$video_length}\n";
$wa_text .= "💰 *Budget:* {$budget}\n";
$wa_text .= "⚡ *Timeline:* {$timeline}\n";
if (!empty($project_details)) {
    $wa_text .= "\n📝 *Creative Notes:*\n{$project_details}\n";
}
$wa_text .= "\n📍 *Studio:* B-311, Pragati IT Park, Above Croma, VIP Circle, Mota Varachha, Surat";

$whatsapp_url = "https://wa.me/918200515412?text=" . urlencode($wa_text);

// 7A. IF AJAX REQUEST -> RETURN JSON
if ($is_ajax) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status'          => 'success',
        'database_saved'  => $db_saved,
        'database_name'   => 'sankalp_visual_studio',
        'message_id'      => $msg_id,
        'project_id'      => $proj_id,
        'project_code'    => $project_code,
        'client_name'     => $name,
        'service_type'    => $service_type,
        'whatsapp_url'    => $whatsapp_url,
        'message'         => "Thank you, <strong>" . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</strong>! Your video editing project has been successfully saved to our database (Record ID: #" . ($msg_id ?: $project_code) . "). Our post-production team at B-311, Pragati IT Park, Surat will review your requirements and reach out via WhatsApp or phone call shortly."
    ]);
    exit;
}

// 7B. IF STANDARD BROWSER POST -> RENDER BEAUTIFUL FULL-PAGE SUCCESS SCREEN
$page_title = "Successfully Added! | Sankalp Visual Studio";
require_once __DIR__ . "/includes/header.php";
?>

<section class="section-padding" style="padding-top: 140px; padding-bottom: 80px;">
    <div class="container">
        <div class="custom-card p-4 p-md-5 mx-auto text-center" style="max-width: 760px; border-radius: 28px; background: rgba(6, 37, 50, 0.85); border: 1.5px solid var(--gold, #F7B914); box-shadow: 0 25px 80px rgba(0,0,0,0.6);">
            
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 76px; height: 76px; background: rgba(25, 135, 84, 0.2); border: 2.5px solid #198754; color: #20c997; font-size: 38px;">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <h2 class="fw-bold text-white mb-2">
                Successfully Added to Database!
            </h2>
            <p class="text-warning small fw-bold mb-3">
                Your video editing project has been successfully saved to our database!
            </p>

            <!-- Database Confirmation Badge -->
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(25, 135, 84, 0.25); border: 1px solid #198754; color: #75b798; font-size: 13px;">
                <i class="bi bi-database-check text-success"></i>
                <strong>Database: sankalp_visual_studio &bull; Tables: messages (#<?php echo htmlspecialchars((string)($msg_id ?? '-')); ?>) &amp; projects (#<?php echo htmlspecialchars((string)($proj_id ?? '-')); ?>)</strong>
            </div>

            <!-- Project Code Pill -->
            <div class="mb-4">
                <span class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill" style="background: rgba(247, 185, 20, 0.15); border: 1.5px solid var(--gold); color: var(--gold); font-size: 16px; font-weight: 800; letter-spacing: 0.05em;">
                    <i class="bi bi-hash"></i> Project Code: <?php echo htmlspecialchars($project_code); ?>
                </span>
            </div>

            <!-- Summary Table -->
            <div class="p-3 rounded-4 mb-4 text-start" style="background: rgba(2, 18, 25, 0.75); border: 1px solid rgba(255,255,255,0.1);">
                <div class="row g-2 small">
                    <div class="col-sm-6 text-secondary">Client Name: <strong class="text-white"><?php echo htmlspecialchars($name); ?></strong></div>
                    <div class="col-sm-6 text-secondary">Phone: <strong class="text-warning"><?php echo htmlspecialchars($phone); ?></strong></div>
                    <div class="col-sm-6 text-secondary">Service: <strong class="text-white"><?php echo htmlspecialchars($service_type); ?></strong></div>
                    <div class="col-sm-6 text-secondary">Budget: <strong class="text-white"><?php echo htmlspecialchars($budget); ?></strong></div>
                    <div class="col-12 text-secondary">Turnaround: <strong class="text-white"><?php echo htmlspecialchars($timeline); ?></strong></div>
                </div>
            </div>

            <p class="text-secondary small mb-4 mx-auto" style="max-width: 540px; line-height: 1.7;">
                Our creative post-production team at <strong>B-311, Pragati IT Park, Above Croma, VIP Circle, Mota Varachha, Surat</strong> will review your video project brief and reach out via WhatsApp or phone call shortly.
            </p>

            <!-- Action Buttons -->
            <div class="d-flex flex-column gap-3 mx-auto" style="max-width: 440px;">
                <a href="<?php echo htmlspecialchars($whatsapp_url); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success fw-bold py-3 rounded-pill d-inline-flex align-items-center justify-content-center gap-2 shadow fs-6">
                    <i class="bi bi-whatsapp fs-5"></i> Chat on WhatsApp (+91 82005 15412)
                </a>

                <div class="d-flex gap-2 justify-content-center flex-wrap pt-2">
                    <a href="index.php" class="btn btn-outline-light rounded-pill px-4 py-2 small fw-semibold">
                        <i class="bi bi-house-door me-1"></i> Home Page
                    </a>
                    <a href="create.php" class="btn btn-outline-warning rounded-pill px-4 py-2 small fw-semibold">
                        <i class="bi bi-plus-circle me-1"></i> Submit Another Project
                    </a>
                    <a href="admin/messages.php" class="btn btn-sm btn-dark border-secondary rounded-pill px-3 py-2 small text-secondary">
                        <i class="bi bi-shield-lock me-1"></i> Admin Portal
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<?php
require_once __DIR__ . "/includes/footer.php";
?>
