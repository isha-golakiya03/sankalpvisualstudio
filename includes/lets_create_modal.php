<!-- ================= LET'S CREATE - VIDEO EDITING PROJECT MODAL ================= -->
<div class="modal fade lets-create-modal" id="letsCreateModal" tabindex="-1" aria-labelledby="letsCreateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content lets-create-content">
            
            <!-- Modal Header -->
            <div class="modal-header lets-create-header border-0 pb-0">
                <div class="d-flex align-items-center gap-3">
                    <img src="assets/images/clean_circular_logo.png" alt="Sankalp Visual Studio" class="lets-create-logo">
                    <div>
                        <div class="eyebrow-tag mb-1 d-inline-flex" style="font-size: 11px; padding: 2px 10px;">
                            <span class="yellow-dot"></span>
                            <span>PROJECT INTAKE FORM</span>
                        </div>
                        <h4 class="modal-title fw-bold text-white mb-0" id="letsCreateModalLabel">
                            Let's Create <span style="color: var(--gold, #F7B914);">Your Video</span>
                        </h4>
                        <p class="text-secondary small mb-0 mt-1">
                            Fill your project requirements below or call us directly at <a href="tel:8200515412" class="text-warning text-decoration-none fw-bold">82005 15412</a>
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body lets-create-body p-4">

                <!-- Dynamic Feedback / Success Box -->
                <div id="letsCreateFeedback" class="mb-4" style="display: none;"></div>

                <!-- Intake Form -->
                <form id="letsCreateForm" method="POST" action="submit_project.php" novalidate>

                    <!-- SECTION 1: CONTACT INFO -->
                    <div class="form-section-block mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="step-num-badge">1</span>
                            <h6 class="fw-bold text-white mb-0">Your Contact Details</h6>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="create_name" class="form-label text-secondary small fw-semibold">
                                    Your Full Name / Brand <span class="text-danger">*</span>
                                </label>
                                <div class="input-icon-wrap">
                                    <i class="bi bi-person-fill input-icon"></i>
                                    <input type="text" class="form-control custom-form-input" id="create_name" name="client_name" placeholder="e.g. Rahul Patel" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="create_phone" class="form-label text-secondary small fw-semibold">
                                    WhatsApp / Mobile Number <span class="text-danger">*</span>
                                </label>
                                <div class="input-icon-wrap">
                                    <i class="bi bi-whatsapp input-icon text-success"></i>
                                    <input type="tel" class="form-control custom-form-input" id="create_phone" name="client_phone" placeholder="e.g. 8200515412" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="create_email" class="form-label text-secondary small fw-semibold">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <div class="input-icon-wrap">
                                    <i class="bi bi-envelope-fill input-icon"></i>
                                    <input type="email" class="form-control custom-form-input" id="create_email" name="client_email" placeholder="e.g. rahul@example.com" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: EDITING CATEGORY -->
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

                    <!-- SECTION 3: RAW FOOTAGE & DRIVE LINK -->
                    <div class="form-section-block mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="step-num-badge">3</span>
                            <h6 class="fw-bold text-white mb-0">Raw Footage &amp; Assets</h6>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-5">
                                <label for="create_footage" class="form-label text-secondary small fw-semibold">
                                    Footage Availability
                                </label>
                                <select class="form-select custom-form-input" id="create_footage" name="footage_status">
                                    <option value="I have raw footage ready" selected>📂 I have raw footage ready</option>
                                    <option value="Need video shooting in Surat too">🎥 Need video shooting in Surat too</option>
                                    <option value="Stock footage & AI visuals only">✨ Stock footage & AI visuals only</option>
                                    <option value="Will share raw files on WhatsApp">💬 Will share raw files on WhatsApp</option>
                                </select>
                            </div>

                            <div class="col-md-7">
                                <label for="create_drive_link" class="form-label text-secondary small fw-semibold">
                                    Google Drive / Dropbox / WeTransfer Link <span class="text-muted">(Optional)</span>
                                </label>
                                <div class="input-icon-wrap">
                                    <i class="bi bi-link-45deg input-icon text-warning"></i>
                                    <input type="url" class="form-control custom-form-input" id="create_drive_link" name="drive_link" placeholder="https://drive.google.com/drive/folders/...">
                                </div>
                                <div class="form-text text-secondary" style="font-size: 11px;">
                                    Make sure link permission is set to <em>"Anyone with the link can view/edit"</em>.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 4: SCOPE, BUDGET & TIMELINE -->
                    <div class="form-section-block mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="step-num-badge">4</span>
                            <h6 class="fw-bold text-white mb-0">Scope, Budget &amp; Timeline</h6>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="create_length" class="form-label text-secondary small fw-semibold">
                                    Video Length / Quantity
                                </label>
                                <select class="form-select custom-form-input" id="create_length" name="video_length">
                                    <option value="15-60 seconds (1 Reel/Short)" selected>15 - 60 sec (1 Reel/Short)</option>
                                    <option value="3 to 5 Reels Package">3 to 5 Reels Package</option>
                                    <option value="1 to 5 Minutes Video">1 to 5 Minutes Video</option>
                                    <option value="5 to 15 Minutes (YouTube/Vlog)">5 to 15 Mins (YouTube/Vlog)</option>
                                    <option value="15+ Minutes (Podcast / Long-Form)">15+ Mins (Podcast/Interview)</option>
                                    <option value="Monthly Retainer (15+ Videos)">Monthly Retainer (15+ Videos)</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="create_budget" class="form-label text-secondary small fw-semibold">
                                    Budget Preference
                                </label>
                                <select class="form-select custom-form-input" id="create_budget" name="budget">
                                    <option value="Basic Package (₹999 / project)">Basic Package (₹999 / project)</option>
                                    <option value="Standard Growth (₹2,500 - ₹5,000)" selected>Standard Growth (₹2,500 - ₹5,000)</option>
                                    <option value="Premium Cinematic (₹5,000 - ₹15,000)">Premium Cinematic (₹5,000 - ₹15,000)</option>
                                    <option value="Enterprise / Custom Retainer Quote">Enterprise / Custom Retainer</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="create_timeline" class="form-label text-secondary small fw-semibold">
                                    Target Turnaround
                                </label>
                                <select class="form-select custom-form-input" id="create_timeline" name="timeline">
                                    <option value="Urgent (Within 24-48 Hours)">⚡ Urgent (Within 24-48 Hours)</option>
                                    <option value="Standard (3-5 Days)" selected>📅 Standard (3-5 Days)</option>
                                    <option value="Flexible / Planning Phase">⏳ Flexible</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 5: CREATIVE VISION & NOTES -->
                    <div class="form-section-block mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="step-num-badge">5</span>
                            <h6 class="fw-bold text-white mb-0">Creative Vision &amp; Editing Instructions</h6>
                        </div>
                        <p class="text-secondary small mb-2">
                            Share any reference Instagram/YouTube links, music preferences, tone, or specific details.
                        </p>
                        <textarea class="form-control custom-form-input" id="create_details" name="project_details" rows="3" placeholder="e.g. Dynamic animated captions in English/Hindi, sound effects, B-roll cutaways, color graded like a cinema documentary..."></textarea>
                    </div>

                    <!-- Submit & Actions -->
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pt-2 border-top border-secondary" style="border-top-color: rgba(255,255,255,0.1) !important;">
                        <div class="text-secondary small d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check text-warning fs-5"></i>
                            <span>No payment required right now. Free strategy review.</span>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="submit" class="btn-primary-orange px-4 py-2" id="letsCreateSubmitBtn">
                                <span>Submit Project Brief &rarr;</span>
                            </button>
                        </div>
                    </div>

                </form>

            </div>

            <!-- Modal Footer Note -->
            <div class="modal-footer lets-create-footer border-0 pt-0 px-4 pb-3 justify-content-between">
                <span class="text-secondary small" style="font-size: 11px;">
                    📍 Studio HQ: B-311, Pragati IT Park, Above Croma, VIP Circle, Mota Varachha, Surat
                </span>
                <span class="text-secondary small" style="font-size: 11px;">
                    Official Contact: <a href="tel:8200515412" class="text-warning text-decoration-none">82005 15412</a>
                </span>
            </div>

        </div>
    </div>
</div>

<!-- Instant Self-Contained Modal Handler (Ensures AJAX Works Without Browser Cache Delay) -->
<script>
(function() {
    function setupModalForm() {
        const form = document.getElementById('letsCreateForm');
        const feedback = document.getElementById('letsCreateFeedback');
        const submitBtn = document.getElementById('letsCreateSubmitBtn');

        if (!form || form.dataset.svsBound === 'true') return;
        form.dataset.svsBound = 'true';

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Submitting to Database...';
            }

            if (feedback) {
                feedback.style.display = 'block';
                feedback.innerHTML = `
                    <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background: rgba(247,185,20,0.1); border: 1px solid rgba(247,185,20,0.3);">
                        <div class="spinner-border spinner-border-sm text-warning" role="status"></div>
                        <span class="text-white small">Saving your video editing project to database...</span>
                    </div>`;
            }

            const formData = new FormData(form);
            formData.append('ajax', '1');

            fetch('submit_project.php', {
                method: 'POST',
                body: formData,
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .catch(() => {
                form.submit(); // fallback to standard POST if network error
            })
            .then(data => {
                if (!data) return;

                if (data.status === 'success') {
                    form.style.display = 'none';
                    if (feedback) {
                        feedback.style.display = 'block';

                        const dbBadge = data.database_saved
                            ? `<div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(25, 135, 84, 0.2); border: 1px solid #198754; color: #75b798; font-size: 13px;">
                                 <i class="bi bi-database-check text-success fs-6"></i>
                                 <strong>Saved to Database (MySQL: sankalp_visual_studio)</strong>
                               </div>`
                            : '';

                        const recordMeta = (data.message_id || data.project_id)
                            ? `<div class="text-secondary small mb-3">
                                 <span class="me-2">📁 Table <strong>messages</strong>: ID #${data.message_id || '-'}</span>
                                 <span>• 🎬 Table <strong>projects</strong>: ID #${data.project_id || '-'}</span>
                               </div>`
                            : '';

                        feedback.innerHTML = `
                            <div class="create-success-card">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 68px; height: 68px; background: rgba(25, 135, 84, 0.18); border: 2.5px solid #198754; color: #20c997; font-size: 34px;">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>

                                <h4 class="fw-bold text-white mb-2">Successfully Added to Database!</h4>
                                <p class="text-warning small fw-bold mb-3">Your video editing project has been successfully saved to our database!</p>

                                <div>${dbBadge}</div>

                                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background: rgba(247,185,20,0.18); border: 1.5px solid rgba(247,185,20,0.5);">
                                    <i class="bi bi-hash text-warning"></i>
                                    <span class="fw-bold" style="color: var(--gold); letter-spacing: 0.05em;">Project Code: ${data.project_code}</span>
                                </div>

                                ${recordMeta}

                                <p class="text-secondary small mb-4 mx-auto" style="max-width: 540px; line-height: 1.7;">
                                    ${data.message}
                                </p>

                                <div class="d-flex flex-column gap-2 mx-auto" style="max-width: 440px;">
                                    <a href="${data.whatsapp_url}" target="_blank" rel="noopener noreferrer" class="btn btn-success fw-bold py-3 rounded-pill d-inline-flex align-items-center justify-content-center gap-2 shadow">
                                        <i class="bi bi-whatsapp fs-5"></i> Chat on WhatsApp (+91 82005 15412)
                                    </a>

                                    <a href="admin/messages.php" class="btn btn-sm btn-outline-light rounded-pill py-2 mt-1">
                                        <i class="bi bi-shield-lock me-1"></i> View in Admin Portal (admin/messages.php)
                                    </a>

                                    <button type="button" class="btn btn-outline-warning rounded-pill py-2 mt-2 fw-semibold" onclick="document.getElementById('letsCreateForm').reset(); document.getElementById('letsCreateForm').style.display='block'; document.getElementById('letsCreateFeedback').style.display='none'; document.getElementById('letsCreateSubmitBtn').disabled=false; document.getElementById('letsCreateSubmitBtn').innerHTML='<span>Submit Project Brief &rarr;</span>';">
                                        <i class="bi bi-plus-circle me-1"></i> Submit Another Project
                                    </button>
                                </div>
                            </div>`;
                    }
                } else {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<span>Submit Project Brief &rarr;</span>';
                    }
                    if (feedback) {
                        feedback.style.display = 'block';
                        feedback.innerHTML = `
                            <div class="alert alert-danger bg-dark border-danger text-danger p-3 rounded-4 mb-4">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> ${data.message}
                            </div>`;
                    }
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupModalForm);
    } else {
        setupModalForm();
    }
})();
</script>
