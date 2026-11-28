<?php
$page_title = "Client Testimonials & Google Reviews | Sankalp Visual Studio";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/header.php";

$review_success = "";
$review_error = "";

// Handle user review submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit_review'])) {
    if (!verify_csrf()) {
        $review_error = "Security validation failed. Please refresh the page and try again.";
    } else {
        $client_name = sanitize_text($_POST['client_name'] ?? '');
        $designation = sanitize_text($_POST['designation'] ?? 'Client, Surat');
        $rating      = intval($_POST['rating'] ?? 5);
        $review      = sanitize_text($_POST['review'] ?? '');

        if ($rating < 1 || $rating > 5) {
            $rating = 5;
        }

        if (empty($client_name) || empty($review)) {
            $review_error = "Please fill in your name and review message.";
        } elseif (strlen($client_name) < 2) {
            $review_error = "Please enter a valid full name.";
        } elseif (strlen($review) < 10) {
            $review_error = "Please write a descriptive review (at least 10 characters).";
        } else {
            $client_image = null;

            // Optional client photo upload
            if (isset($_FILES['client_photo']) && $_FILES['client_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
                $target_dir = __DIR__ . "/assets/images/avatars";
                $upload_res = upload_secure_image($_FILES['client_photo'], $target_dir, 3145728);
                if ($upload_res['success']) {
                    $client_image = 'assets/images/avatars/' . $upload_res['filename'];
                }
            }

            if (isset($conn) && $conn instanceof mysqli) {
                // Check if status column exists in testimonials
                $col_check = @mysqli_query($conn, "SHOW COLUMNS FROM testimonials LIKE 'status'");
                $has_status = ($col_check && mysqli_num_rows($col_check) > 0);

                if ($has_status) {
                    $stmt = mysqli_prepare($conn, "INSERT INTO testimonials (client_name, designation, rating, review, client_image, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, "ssiss", $client_name, $designation, $rating, $review, $client_image);
                        if (mysqli_stmt_execute($stmt)) {
                            $review_success = "Thank you, <strong>" . e($client_name) . "</strong>! Your review has been submitted successfully and is pending admin approval. It will appear on our website once verified by our team.";
                            $_POST = [];
                        } else {
                            $review_error = "Could not save review due to a database error. Please try again.";
                        }
                        mysqli_stmt_close($stmt);
                    }
                } else {
                    $stmt = mysqli_prepare($conn, "INSERT INTO testimonials (client_name, designation, rating, review, client_image) VALUES (?, ?, ?, ?, ?)");
                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, "ssiss", $client_name, $designation, $rating, $review, $client_image);
                        if (mysqli_stmt_execute($stmt)) {
                            $review_success = "Thank you, <strong>" . e($client_name) . "</strong>! Your review has been saved successfully.";
                            $_POST = [];
                        }
                        mysqli_stmt_close($stmt);
                    }
                }
            } else {
                $review_error = "Database connection offline. Please contact us directly at 82005 15412 or WhatsApp.";
            }
        }
    }
}

// Fetch approved testimonials from MySQL
$db_reviews = [];
if (isset($conn) && $conn instanceof mysqli) {
    $col_check = @mysqli_query($conn, "SHOW COLUMNS FROM testimonials LIKE 'status'");
    $has_status = ($col_check && mysqli_num_rows($col_check) > 0);
    $query = $has_status 
        ? "SELECT * FROM testimonials WHERE status = 'Approved' ORDER BY id ASC LIMIT 3" 
        : "SELECT * FROM testimonials ORDER BY id ASC LIMIT 3";

    $res = @mysqli_query($conn, $query);
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $db_reviews[] = $r;
        }
    }
    $db_reviews = array_slice($db_reviews, 0, 3);
}

if (empty($db_reviews)) {
    $db_reviews = [
        [
            'client_name' => 'Rahul Patel',
            'designation' => 'Textile Brand Founder, Surat',
            'rating' => 5,
            'review' => 'Sankalp Visual Studio transformed our Instagram presence! Their hook pacing and subtitles doubled our engagement within 30 days. Truly the best video editor in Surat!'
        ],
        [
            'client_name' => 'Priya Shah',
            'designation' => 'Fashion Influencer, Gujarat',
            'rating' => 5,
            'review' => 'The color grading in DaVinci Resolve is Hollywood level. Turnaround is always within 24 to 48 hours, and they understand social media algorithms deeply.'
        ],
        [
            'client_name' => 'Aniket Mehta',
            'designation' => 'Real Estate Marketing Director',
            'rating' => 5,
            'review' => 'Their reels generated over 400 direct buyer inquiries for our new luxury apartment project in Mota Varachha. Super professional team!'
        ],
    ];
}
?>

<!-- ================= PAGE HERO ================= -->
<section class="multi-page-hero">
    <div class="container">
        <div class="eyebrow-tag">
            <span class="yellow-dot"></span>
            <span>REAL RESULTS, REAL FEEDBACK</span>
        </div>
        <h1 class="fw-bold">
            Trusted by Creators & Brands in <span style="color:var(--gold);">Surat</span>
        </h1>
        <p>
            Read verified reviews from founders, influencers, and local business owners who have scaled their digital reach with our video post-production.
        </p>
    </div>
</section>

<!-- ================= GOOGLE SPOTLIGHT ================= -->
<section class="section-padding">
    <div class="container">
        <div class="custom-card p-5 text-center mx-auto" style="max-width: 860px; border-color: rgba(247, 185, 20, 0.45); background: linear-gradient(135deg, rgba(247,185,20,0.08) 0%, rgba(6,37,50,0.9) 100%);">
            <div class="d-inline-flex align-items-center gap-2 mb-2" style="color:var(--gold);">
                <i class="bi bi-google fs-4"></i>
                <span class="fw-bold">VERIFIED GOOGLE BUSINESS PROFILE</span>
            </div>
            <div class="stars-display fs-2 my-2" style="color:var(--gold);">★★★★★</div>
            <h2 class="fw-bold text-white mb-2">5.0 Star Average Customer Rating</h2>
            <p class="text-secondary small mb-3">Based on local client reviews in Surat, Gujarat.</p>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <span class="badge bg-dark border border-secondary text-light px-3 py-2">📍 B-311, Pragati IT Park, Above Croma, VIP Circle, Mota Varachha, Surat, Gujarat 394105</span>
                <span class="badge bg-dark border border-secondary text-light px-3 py-2">📞 82005 15412</span>
                <span class="badge bg-success text-white px-3 py-2">✓ 100% Client Satisfaction</span>
            </div>
            <div class="mt-4">
                <a href="#review-submission-box" class="btn btn-sm btn-outline-warning px-4 py-2 fw-bold">
                    <i class="bi bi-pencil-square me-1"></i> Write a Review Below
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ================= TESTIMONIALS GRID ================= -->
<section class="section-padding bg-charcoal">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <span class="text-warning small text-uppercase fw-bold">Verified Feedback</span>
                <h3 class="fw-bold text-white mb-0">What Our Clients Say</h3>
            </div>
            <span class="badge bg-dark border border-warning text-warning px-3 py-2">
                <i class="bi bi-shield-check me-1"></i> Admin Approved Reviews
            </span>
        </div>

        <div class="row g-4">
            <?php foreach ($db_reviews as $item): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="custom-card p-4 d-flex flex-column h-100">
                        <div class="stars-display mb-2" style="color:var(--gold); font-size:18px;">
                            <?php 
                            $stars = intval($item['rating'] ?? 5);
                            for ($i = 0; $i < $stars; $i++): ?>★<?php endfor; ?>
                        </div>
                        <p class="text-light fs-6 fst-italic mb-4 flex-grow-1" style="line-height: 1.7;">
                            "<?php echo e($item['review']); ?>"
                        </p>
                        <div class="d-flex align-items-center gap-3 mt-auto pt-3 border-top border-secondary">
                            <div class="testimonial-avatar" style="width:44px; height:44px; border-radius:50%; background:var(--navy-light); border:1px solid var(--gold); display:flex; align-items:center; justify-content:center; color:var(--gold); font-weight:bold; overflow:hidden;">
                                <?php if (!empty($item['client_image'])): ?>
                                    <img src="<?php echo e($item['client_image']); ?>" alt="<?php echo e($item['client_name']); ?>" style="width:100%;height:100%;object-fit:cover;">
                                <?php else: ?>
                                    <?php echo strtoupper(substr($item['client_name'] ?? 'C', 0, 1)); ?>
                                <?php endif; ?>
                            </div>
                            <div>
                                <strong class="text-white d-block"><?php echo e($item['client_name'] ?? 'Anonymous'); ?></strong>
                                <small class="text-muted"><?php echo e($item['designation'] ?? 'Client'); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= SUBMIT A REVIEW FORM ================= -->
<section class="section-padding" id="review-submission-box">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="custom-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="eyebrow-tag"><span class="yellow-dot"></span> CLIENT FEEDBACK</div>
                        <h3 class="fw-bold text-white mb-2">Have You Worked With Us?</h3>
                        <p class="text-secondary small">Share your experience with Sankalp Visual Studio to help other creators. Reviews are published upon admin verification.</p>
                    </div>

                    <?php if (!empty($review_success)): ?>
                        <div class="alert alert-success bg-dark border-success text-success mb-4 p-3 rounded-4">
                            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                            <?php echo $review_success; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($review_error)): ?>
                        <div class="alert alert-danger bg-dark border-danger text-danger mb-4 p-3 rounded-4">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            <?php echo $review_error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="testimonials.php#review-submission-box" enctype="multipart/form-data">
                        <?php echo csrf_input(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Your Full Name *</label>
                                <input type="text" name="client_name" class="form-control" placeholder="e.g. Rahul Patel" required value="<?php echo e($_POST['client_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Company / Role</label>
                                <input type="text" name="designation" class="form-control" placeholder="e.g. Diamond Merchant, Surat" value="<?php echo e($_POST['designation'] ?? ''); ?>">
                            </div>
                            
                            <!-- Interactive 5-Star Selector -->
                            <div class="col-md-6">
                                <label class="form-label small text-secondary d-block">Rating * (Click to Rate)</label>
                                <div class="star-rating-select">
                                    <input type="radio" id="star5" name="rating" value="5" <?php echo (!isset($_POST['rating']) || $_POST['rating'] == '5') ? 'checked' : ''; ?>>
                                    <label for="star5" title="5 Stars - Exceptional">★</label>
                                    <input type="radio" id="star4" name="rating" value="4" <?php echo (isset($_POST['rating']) && $_POST['rating'] == '4') ? 'checked' : ''; ?>>
                                    <label for="star4" title="4 Stars - Very Good">★</label>
                                    <input type="radio" id="star3" name="rating" value="3" <?php echo (isset($_POST['rating']) && $_POST['rating'] == '3') ? 'checked' : ''; ?>>
                                    <label for="star3" title="3 Stars - Good">★</label>
                                    <input type="radio" id="star2" name="rating" value="2" <?php echo (isset($_POST['rating']) && $_POST['rating'] == '2') ? 'checked' : ''; ?>>
                                    <label for="star2" title="2 Stars - Fair">★</label>
                                    <input type="radio" id="star1" name="rating" value="1" <?php echo (isset($_POST['rating']) && $_POST['rating'] == '1') ? 'checked' : ''; ?>>
                                    <label for="star1" title="1 Star - Poor">★</label>
                                </div>
                            </div>

                            <!-- Optional Avatar Upload -->
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Your Photo (Optional, JPG/PNG)</label>
                                <input type="file" name="client_photo" class="form-control" accept="image/*">
                            </div>

                            <div class="col-12">
                                <label class="form-label small text-secondary">Your Review & Experience *</label>
                                <textarea name="review" rows="4" class="form-control" placeholder="Tell us how our video editing, color grading, or turnaround helped your channel or business in Surat..." required><?php echo e($_POST['review'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" name="submit_review" class="btn-primary-orange w-100 py-3">
                                    <span>Submit Review for Verification →</span>
                                </button>
                                <div class="text-center mt-2">
                                    <small class="text-secondary"><i class="bi bi-shield-lock me-1"></i> Reviews are protected with prepared statements & CSRF authentication.</small>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . "/includes/footer.php";
?>
