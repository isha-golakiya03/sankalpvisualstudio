<?php
$page_title = "Let's Create: Start Your Video Project | Sankalp Visual Studio Surat";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/header.php";
?>

<!-- ================= PAGE HERO ================= -->
<section class="multi-page-hero">
    <div class="container">
        <div class="eyebrow-tag">
            <span class="yellow-dot"></span>
            <span>LET'S CREATE TOGETHER • SURAT POST-PRODUCTION</span>
        </div>
        <h1 class="fw-bold">
            Start Your <span style="color:var(--gold);">Video Project</span>
        </h1>
        <p>
            Tell us about your raw footage, timeline, and vision. We will review your brief and deliver high-retention, cinematic video edits.
        </p>
    </div>
</section>

<!-- ================= MAIN PROJECT INTAKE FORM ================= -->
<section class="section-padding" style="padding-top: 40px;">
    <div class="container">
        <div class="custom-card p-4 p-md-5 mx-auto" style="max-width: 920px; border-radius: 28px; background: rgba(6, 37, 50, 0.75); border: 1px solid rgba(247, 185, 20, 0.3); box-shadow: 0 20px 60px rgba(0,0,0,0.45);">

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4 pb-3 border-bottom" style="border-bottom-color: rgba(255,255,255,0.1) !important;">
                <div class="d-flex align-items-center gap-3">
                    <img src="assets/images/clean_circular_logo.png" alt="Sankalp Visual Studio" style="width: 54px; height: 54px; object-fit: contain; border-radius: 50%; background: #ffffff; padding: 2px; border: 2px solid var(--gold);">
                    <div>
                        <h4 class="fw-bold text-white mb-0">Project Requirements Form</h4>
                        <span class="text-secondary small">Studio HQ: B-311, Pragati IT Park, Mota Varachha, Surat</span>
                    </div>
                </div>

                <a href="https://wa.me/918200515412" target="_blank" rel="noopener" class="btn btn-sm btn-outline-warning rounded-pill px-3 py-2 fw-semibold">
                    <i class="bi bi-whatsapp me-1 text-success"></i> Direct WhatsApp: 82005 15412
                </a>
            </div>

            <!-- Dynamic Feedback Box -->
            <div id="pageCreateFeedback" class="mb-4" style="display: none;"></div>

            <!-- Main Form -->
            <form id="pageCreateForm" method="POST" action="submit_project.php" novalidate>

                <!-- 1. Contact Info -->
                <div class="form-section-block mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="step-num-badge">1</span>
                        <h6 class="fw-bold text-white mb-0">Your Contact Details</h6>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="p_create_name" class="form-label text-secondary small fw-semibold">
                                Your Full Name / Brand <span class="text-danger">*</span>
                            </label>
                            <div class="input-icon-wrap">
                                <i class="bi bi-person-fill input-icon"></i>
                                <input type="text" class="form-control custom-form-input" id="p_create_name" name="client_name" placeholder="e.g. Rahul Patel" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="p_create_phone" class="form-label text-secondary small fw-semibold">
                                WhatsApp / Phone <span class="text-danger">*</span>
                            </label>
                            <div class="input-icon-wrap">
                                <i class="bi bi-whatsapp input-icon text-success"></i>
                                <input type="tel" class="form-control custom-form-input" id="p_create_phone" name="client_phone" placeholder="e.g. 8200515412" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="p_create_email" class="form-label text-secondary small fw-semibold">
                                Email Address <span class="text-danger">*</span>
                            </label>
                            <div class="input-icon-wrap">
                                <i class="bi bi-envelope-fill input-icon"></i>
                                <input type="email" class="form-control custom-form-input" id="p_create_email" name="client_email" placeholder="e.g. rahul@example.com" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Service Category -->
                <div class="form-section-block mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="step-num-badge">2</span>
                        <h6 class="fw-bold text-white mb-0">Select Video Editing Service</h6>
                    </div>

                    <div class="service-chip-grid">
                        <label class="service-chip-card">
                            <input type="radio" name="service_type" value="Instagram Reels / YouTube Shorts" checked>
                            <div class="chip-content">
                                <i class="bi bi-lightning-charge-fill text-warning fs-5 mb-1"></i>
                                <strong class="text-white d-block small">Reels &amp; Shorts</strong>
                                <span class="text-secondary" style="font-size: 11px;">Viral cuts, Hormozi captions</span>
                            </div>
                        </label>

                        <label class="service-chip-card">
                            <input type="radio" name="service_type" value="YouTube Long-Form Video">
                            <div class="chip-content">
                                <i class="bi bi-play-circle-fill text-danger fs-5 mb-1"></i>
                                <strong class="text-white d-block small">YouTube Videos</strong>
                                <span class="text-secondary" style="font-size: 11px;">Vlogs, podcasts, tutorials</span>
                            </div>
                        </label>

                        <label class="service-chip-card">
                            <input type="radio" name="service_type" value="AI Ads &amp; Commercials">
                            <div class="chip-content">
                                <i class="bi bi-robot text-info fs-5 mb-1"></i>
                                <strong class="text-white d-block small">AI Video Ads</strong>
                                <span class="text-secondary" style="font-size: 11px;">High ROAS commercial ads</span>
                            </div>
                        </label>

                        <label class="service-chip-card">
                            <input type="radio" name="service_type" value="Corporate &amp; Event Highlights">
                            <div class="chip-content">
                                <i class="bi bi-camera-reels-fill text-warning fs-5 mb-1"></i>
                                <strong class="text-white d-block small">Event / Corporate</strong>
                                <span class="text-secondary" style="font-size: 11px;">4K cinema color &amp; audio</span>
                            </div>
                        </label>

                        <label class="service-chip-card">
                            <input type="radio" name="service_type" value="Video Shooting + Editing in Surat">
                            <div class="chip-content">
                                <i class="bi bi-camera-video-fill text-success fs-5 mb-1"></i>
                                <strong class="text-white d-block small">Shoot + Edit (Surat)</strong>
                                <span class="text-secondary" style="font-size: 11px;">On-site camera team</span>
                            </div>
                        </label>

                        <label class="service-chip-card">
                            <input type="radio" name="service_type" value="Monthly Content Retainer">
                            <div class="chip-content">
                                <i class="bi bi-calendar-check-fill text-primary fs-5 mb-1"></i>
                                <strong class="text-white d-block small">Monthly Retainer</strong>
                                <span class="text-secondary" style="font-size: 11px;">Bulk regular post pipeline</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- 3. Raw Footage & Drive Link -->
                <div class="form-section-block mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="step-num-badge">3</span>
                        <h6 class="fw-bold text-white mb-0">Raw Footage &amp; Assets</h6>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-5">
                            <label for="p_create_footage" class="form-label text-secondary small fw-semibold">
                                Footage Availability
                            </label>
                            <select class="form-select custom-form-input" id="p_create_footage" name="footage_status">
                                <option value="I have raw footage ready" selected>📂 I have raw footage ready</option>
                                <option value="Need video shooting in Surat too">🎥 Need video shooting in Surat too</option>
                                <option value="Stock footage & AI visuals only">✨ Stock footage & AI visuals only</option>
                                <option value="Will share raw files on WhatsApp">💬 Will share raw files on WhatsApp</option>
                            </select>
                        </div>

                        <div class="col-md-7">
                            <label for="p_create_drive_link" class="form-label text-secondary small fw-semibold">
                                Google Drive / Dropbox / WeTransfer Link <span class="text-muted">(Optional)</span>
                            </label>
                            <div class="input-icon-wrap">
                                <i class="bi bi-link-45deg input-icon text-warning"></i>
                                <input type="url" class="form-control custom-form-input" id="p_create_drive_link" name="drive_link" placeholder="https://drive.google.com/drive/folders/...">
                            </div>
                            <div class="form-text text-secondary" style="font-size: 11px;">
                                Make sure link permission is set to <em>"Anyone with the link can view/edit"</em>.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Scope, Budget & Timeline -->
                <div class="form-section-block mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="step-num-badge">4</span>
                        <h6 class="fw-bold text-white mb-0">Scope, Budget &amp; Timeline</h6>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="p_create_length" class="form-label text-secondary small fw-semibold">
                                Video Length / Quantity
                            </label>
                            <select class="form-select custom-form-input" id="p_create_length" name="video_length">
                                <option value="15-60 seconds (1 Reel/Short)" selected>15 - 60 sec (1 Reel/Short)</option>
                                <option value="3 to 5 Reels Package">3 to 5 Reels Package</option>
                                <option value="1 to 5 Minutes Video">1 to 5 Minutes Video</option>
                                <option value="5 to 15 Minutes (YouTube/Vlog)">5 to 15 Mins (YouTube/Vlog)</option>
                                <option value="15+ Minutes (Podcast / Long-Form)">15+ Mins (Podcast/Interview)</option>
                                <option value="Monthly Retainer (15+ Videos)">Monthly Retainer (15+ Videos)</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="p_create_budget" class="form-label text-secondary small fw-semibold">
                                Budget Preference
                            </label>
                            <select class="form-select custom-form-input" id="p_create_budget" name="budget">
                                <option value="Basic Package (₹999 / project)">Basic Package (₹999 / project)</option>
                                <option value="Standard Growth (₹2,500 - ₹5,000)" selected>Standard Growth (₹2,500 - ₹5,000)</option>
                                <option value="Premium Cinematic (₹5,000 - ₹15,000)">Premium Cinematic (₹5,000 - ₹15,000)</option>
                                <option value="Enterprise / Custom Retainer Quote">Enterprise / Custom Retainer</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="p_create_timeline" class="form-label text-secondary small fw-semibold">
                                Target Turnaround
                            </label>
                            <select class="form-select custom-form-input" id="p_create_timeline" name="timeline">
                                <option value="Urgent (Within 24-48 Hours)">⚡ Urgent (Within 24-48 Hours)</option>
                                <option value="Standard (3-5 Days)" selected>📅 Standard (3-5 Days)</option>
                                <option value="Flexible / Planning Phase">⏳ Flexible</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 5. Creative Vision -->
                <div class="form-section-block mb-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="step-num-badge">5</span>
                        <h6 class="fw-bold text-white mb-0">Creative Vision &amp; Editing Instructions</h6>
                    </div>
                    <p class="text-secondary small mb-2">
                        Share any reference Instagram/YouTube links, music preferences, tone, or specific details.
                    </p>
                    <textarea class="form-control custom-form-input" id="p_create_details" name="project_details" rows="3" placeholder="e.g. Dynamic animated captions in English/Hindi, sound effects, B-roll cutaways, color graded like a cinema documentary..."></textarea>
                </div>

                <!-- Action Button -->
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pt-3 border-top" style="border-top-color: rgba(255,255,255,0.1) !important;">
                    <div class="text-secondary small d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-warning fs-5"></i>
                        <span>Zero upfront payment. Free consultation &amp; review.</span>
                    </div>

                    <button type="submit" class="btn-primary-orange px-5 py-3 fw-bold" id="pageCreateSubmitBtn">
                        <span>Submit Project Brief &rarr;</span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</section>

<?php
require_once __DIR__ . "/includes/footer.php";
?>
