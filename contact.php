<?php
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";

$form_success = "";
$form_error = "";
$is_ajax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || isset($_POST['ajax']);

// Check if inquiry was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST" && (isset($_POST['submit_enquiry']) || $is_ajax)) {
    $name    = sanitize_text($_POST['name'] ?? '');
    $email   = sanitize_text($_POST['email'] ?? '');
    $phone   = sanitize_text($_POST['phone'] ?? '');
    $subject = sanitize_text($_POST['subject'] ?? 'General Video Editing Enquiry');
    $service = sanitize_text($_POST['service'] ?? 'Reel Editing Services in Surat');
    $message = sanitize_text($_POST['message'] ?? '');

    // Server-side validation
    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        $form_error = "Please fill in all required fields (Name, Email, Phone, and Message).";
    } elseif (strlen($name) < 2) {
        $form_error = "Please enter a valid full name.";
    } elseif (!validate_email_address($email)) {
        $form_error = "Please enter a valid email address (e.g. name@domain.com).";
    } elseif (!validate_phone_number($phone)) {
        $form_error = "Please enter a valid phone number (at least 7 digits).";
    } elseif (strlen($message) < 5) {
        $form_error = "Please enter at least 5 characters for your message/requirements.";
    } else {
        if (isset($conn) && $conn instanceof mysqli) {
            $stmt = mysqli_prepare($conn, "INSERT INTO messages (name, email, phone, subject, service, message, status) VALUES (?, ?, ?, ?, ?, ?, 'Unread')");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssssss", $name, $email, $phone, $subject, $service, $message);
                if (mysqli_stmt_execute($stmt)) {
                    $form_success = "Thank you, <strong>" . e($name) . "</strong>! Your enquiry has been saved to the database. We will contact you shortly.";
                } else {
                    $form_error = "Database execution error: " . mysqli_error($conn);
                }
                mysqli_stmt_close($stmt);
            } else {
                $form_error = "Failed to prepare database statement: " . mysqli_error($conn);
            }
        } else {
            // Strictly NO fake success when DB fails
            $form_error = "Database connection offline (" . e($db_error) . "). Please contact us directly at 82005 15412 or WhatsApp.";
        }
    }

    // AJAX JSON response
    if ($is_ajax) {
        header('Content-Type: application/json; charset=utf-8');
        if (!empty($form_success)) {
            echo json_encode(['status' => 'success', 'message' => $form_success]);
        } else {
            echo json_encode(['status' => 'error', 'message' => $form_error]);
        }
        exit;
    }
}

$page_title = "Contact Us & Studio Location | Sankalp Visual Studio Surat";
require_once __DIR__ . "/includes/header.php";

// Pre-fill from query params if available
$selected_service = $_GET['service'] ?? '';
$selected_plan    = $_GET['plan'] ?? '';
$selected_project = $_GET['project'] ?? '';

$default_subject = "General Video Editing Enquiry";
if (!empty($selected_plan)) {
    $default_subject = "Inquiry about " . $selected_plan . " Plan";
} elseif (!empty($selected_project)) {
    $default_subject = "Inquiry regarding " . $selected_project;
}
?>

<!-- ================= PAGE HERO ================= -->
<section class="multi-page-hero">
    <div class="container">
        <div class="eyebrow-tag">
            <span class="yellow-dot"></span>
            <span>LET'S DISCUSS YOUR PROJECT</span>
        </div>
        <h1 class="fw-bold">
            Contact <span style="color:var(--gold);">Sankalp Visual Studio</span>
        </h1>
        <p>
            Visit our creative suite at B-311, Pragati IT Park, Above Croma, VIP Circle, Mota Varachha, Surat, Gujarat 394105 or reach out via phone, WhatsApp, or the enquiry form below.
        </p>
    </div>
</section>

<!-- ================= CONTACT DETAILS & FORM ================= -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <!-- Left Info Column -->
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded-4" style="background: rgba(6,37,50,0.6); border: 1px solid rgba(247,185,20,0.3);">
                    <img src="assets/images/logo.png" alt="Sankalp Visual Studio" style="width:58px; height:58px; border-radius:50%; object-fit:contain; border:2px solid var(--gold); background:#ffffff; padding:2px; flex-shrink:0;">
                    <div>
                        <h4 class="fw-bold mb-0 text-white" style="font-size:18px;">Sankalp Visual Studio</h4>
                        <span class="small fw-bold" style="color:var(--gold);">Official Helpline: 82005 15412</span>
                    </div>
                </div>

                <div class="eyebrow-tag"><span class="yellow-dot"></span> SURAT STUDIO HQ</div>
                <h2 class="fw-bold mb-3 text-white">We'd Love to Hear From You</h2>
                <p class="text-secondary mb-4">
                    Whether you are an influencer looking for viral editing formulas or a Surat business owner wanting to scale your brand authority, our team is ready.
                </p>

                <!-- Location -->
                <div class="contact-meta-item">
                    <div class="contact-meta-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-white">Studio Address</h5>
                        <p class="text-secondary small mb-0">
                            B-311, Pragati IT Park, Above Croma, VIP Circle, Mota Varachha, Surat, Gujarat 394105
                        </p>
                    </div>
                </div>

                <!-- Phone -->
                <div class="contact-meta-item">
                    <div class="contact-meta-icon">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-white">Sankalp Studio Hotline</h5>
                        <p class="text-secondary small mb-0">
                            <a href="tel:8200515412" class="fw-bold text-decoration-none" style="color:var(--gold);">82005 15412</a>
                        </p>
                        <small class="text-success fw-bold">Open • Closes at 7:00 PM</small>
                    </div>
                </div>

                <!-- WhatsApp -->
                <div class="contact-meta-item">
                    <div class="contact-meta-icon">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-white">Sankalp Studio WhatsApp</h5>
                        <p class="text-secondary small mb-0">
                            <a href="https://wa.me/918200515412?text=Hello%20Sankalp%20Visual%20Studio" target="_blank" class="text-success fw-bold text-decoration-none">
                                +91 82005 15412 (Official Direct Support)
                            </a>
                        </p>
                    </div>
                </div>

                <!-- Google Rating Badge -->
                <div class="p-3 rounded-4 mt-4" style="background: rgba(6,37,50,0.6); border: 1px solid rgba(247,185,20,0.3);">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-star-fill text-warning"></i>
                        <span class="text-white fw-bold">5.0 Star Google Rating</span>
                    </div>
                    <small class="text-secondary">Highest-rated video editing service in Mota Varachha, Surat.</small>
                </div>
            </div>

            <!-- Right Working Contact Form -->
            <div class="col-lg-7">
                <div class="custom-card p-4 p-md-5">
                    <h3 class="fw-bold text-white mb-2">Send an Enquiry</h3>
                    <p class="text-secondary small mb-4">Fill out the form below to receive a personalized quote and timeline estimate.</p>

                    <!-- Response Box for AJAX & PHP messages -->
                    <div id="contactResponseBox">
                        <?php if (!empty($form_success)): ?>
                            <div class="alert alert-success bg-dark border-success text-success p-3 mb-4">
                                <?php echo $form_success; ?>
                                <div class="mt-2">
                                    <a href="https://wa.me/918200515412?text=Hello%20Sankalp%20Visual%20Studio,%20I%20just%20submitted%20the%20website%20form." target="_blank" class="btn btn-sm btn-success fw-bold text-white">
                                        <i class="bi bi-whatsapp"></i> Click to Open on WhatsApp Now
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($form_error)): ?>
                            <div class="alert alert-danger bg-dark border-danger text-danger p-3 mb-4">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i> <?php echo $form_error; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <form id="svsContactForm" method="POST" action="contact.php">
                        <div class="row g-3">
                            <!-- Full name -->
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Full Name *</label>
                                <input type="text" name="name" class="form-control" placeholder="e.g. Rahul Patel" required value="<?php echo e($_POST['name'] ?? ''); ?>">
                            </div>

                            <!-- Email address -->
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Email Address *</label>
                                <input type="email" name="email" class="form-control" placeholder="name@domain.com" required value="<?php echo e($_POST['email'] ?? ''); ?>">
                            </div>

                            <!-- Phone number -->
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Phone Number (WhatsApp) *</label>
                                <input type="tel" name="phone" class="form-control" placeholder="098765 43210" required value="<?php echo e($_POST['phone'] ?? ''); ?>">
                            </div>

                            <!-- Subject -->
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Subject *</label>
                                <input type="text" name="subject" class="form-control" placeholder="e.g. Reel Editing Package Inquiry" required value="<?php echo e($_POST['subject'] ?? $default_subject); ?>">
                            </div>

                            <!-- Service Selection -->
                            <div class="col-12">
                                <label class="form-label small text-secondary">Primary Service Needed</label>
                                <select name="service" class="form-select">
                                    <option value="Reel Editing Services in Surat" <?php if ($selected_service === 'Reel Editing Services in Surat') echo 'selected'; ?>>Reel Editing Services in Surat</option>
                                    <option value="Professional Video Editing (4K)" <?php if ($selected_service === 'Professional Video Editing (4K)') echo 'selected'; ?>>Professional Video Editing (4K)</option>
                                    <option value="AI Ads & Short Video Creation" <?php if ($selected_service === 'AI Ads & Short Video Creation') echo 'selected'; ?>>AI Ads & Short Video Creation</option>
                                    <option value="AI Film Making & Concept Videos" <?php if ($selected_service === 'AI Film Making & Concept Videos') echo 'selected'; ?>>AI Film Making & Concept Videos</option>
                                    <option value="Video Shooting & Production" <?php if ($selected_service === 'Video Shooting & Production') echo 'selected'; ?>>Video Shooting & Production (Surat)</option>
                                    <option value="Creative Scriptwriting" <?php if ($selected_service === 'Creative Scriptwriting') echo 'selected'; ?>>Creative Scriptwriting</option>
                                    <option value="Full Monthly Retainer" <?php if (!empty($selected_plan)) echo 'selected'; ?>>Full Monthly Retainer</option>
                                </select>
                            </div>

                            <!-- Message -->
                            <div class="col-12">
                                <label class="form-label small text-secondary">Project Details & Requirements *</label>
                                <textarea name="message" rows="4" class="form-control" placeholder="Tell us about your brand, channels, deadline, footage details..." required><?php echo e($_POST['message'] ?? ''); ?></textarea>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12 mt-4">
                                <button type="submit" id="contactSubmitBtn" name="submit_enquiry" class="btn-primary-orange w-100 py-3">
                                    <span>Submit Enquiry & Save to MySQL</span>
                                    <i class="bi bi-send-fill ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= GOOGLE MAP EMBED / LOCATION ================= -->
<section class="section-padding bg-charcoal">
    <div class="container text-center">
        <h3 class="fw-bold mb-2">Find Our Studio in Surat</h3>
        <p class="text-secondary mb-4">B-311, Pragati IT Park, Above Croma, VIP Circle, Mota Varachha, Surat, Gujarat 394105</p>
        <div class="rounded-4 overflow-hidden shadow" style="height: 380px; border: 1px solid rgba(247,185,20,0.25);">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3719.0664424840897!2d72.8805!3d21.2384!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04f8d04060bd3%3A0x71080ec793168ac9!2sPragati%20IT%20Park%2C%20Mota%20Varachha%2C%20Surat!5e0!3m2!1sen!2sin!4v1700000000000" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . "/includes/footer.php";
?>
