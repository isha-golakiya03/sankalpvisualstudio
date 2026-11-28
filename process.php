<?php
$page_title = "Our Work Process | Sankalp Visual Studio Surat";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/header.php";
?>

<!-- ================= PAGE HERO ================= -->
<section class="multi-page-hero">
    <div class="container">
        <div class="eyebrow-tag">
            <span class="yellow-dot"></span>
            <span>SEAMLESS PRODUCTION PIPELINE</span>
        </div>
        <h1 class="fw-bold">
            How We Turn Ideas Into <span style="color:var(--gold);">Cinematic Masterpieces</span>
        </h1>
        <p>
            A frictionless, 7-step post-production workflow engineered for speed, high retention, creative excellence, and zero client headaches.
        </p>

        <!-- Quick Pipeline Highlights -->
        <div class="process-stat-strip text-start">
            <div class="process-stat-pill">
                <strong>24–48 Hours</strong>
                <span>Standard Reels &amp; Shorts turnaround</span>
            </div>
            <div class="process-stat-pill">
                <strong>4K Master</strong>
                <span>Premiere Pro &amp; DaVinci Resolve pipeline</span>
            </div>
            <div class="process-stat-pill">
                <strong>Frame-Exact</strong>
                <span>Timestamped review &amp; fast revisions</span>
            </div>
            <div class="process-stat-pill">
                <strong>100% Archived</strong>
                <span>Organized project &amp; raw asset backup</span>
            </div>
        </div>
    </div>
</section>

<!-- ================= 7-STEP WORKFLOW ================= -->
<section class="section-padding pt-4">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <!-- Step 1: Initial Consultation -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card process-step-card p-4 d-flex flex-column h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="process-step-num mb-0">01</div>
                        <div class="service-icon-box" aria-hidden="true">
                            <i class="bi bi-chat-quote"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-2">Initial Consultation</h4>
                    <p class="text-secondary small mb-4 flex-grow-1">
                        We begin with an in-depth conversation via phone, video call, or at our Pragati IT Park office in Surat to understand your vision, target audience, brand voice, and goals.
                    </p>
                    <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                        <span class="process-step-badge">Step 1 • Discovery</span>
                        <span class="small text-secondary"><i class="bi bi-clock me-1"></i>Day 1</span>
                    </div>
                </div>
            </div>

            <!-- Step 2: Requirement Gathering -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card process-step-card p-4 d-flex flex-column h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="process-step-num mb-0">02</div>
                        <div class="service-icon-box" aria-hidden="true">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-2">Requirement Gathering</h4>
                    <p class="text-secondary small mb-4 flex-grow-1">
                        We collect raw video files, camera footage, voice tracks, brand assets, logos, and reference showreels via Google Drive, Dropbox, or direct SSD drop-off at our studio.
                    </p>
                    <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                        <span class="process-step-badge">Step 2 • Assets Collection</span>
                        <span class="small text-secondary"><i class="bi bi-folder-check me-1"></i>Cloud / SSD</span>
                    </div>
                </div>
            </div>

            <!-- Step 3: Planning & Strategy -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card process-step-card p-4 d-flex flex-column h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="process-step-num mb-0">03</div>
                        <div class="service-icon-box" aria-hidden="true">
                            <i class="bi bi-diagram-3"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-2">Planning &amp; Strategy</h4>
                    <p class="text-secondary small mb-4 flex-grow-1">
                        We outline the video blueprint, structure the narrative arc, formulate retention hooks for the first 3 seconds, and create a timeline schedule for rapid turnaround.
                    </p>
                    <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                        <span class="process-step-badge">Step 3 • Blueprint</span>
                        <span class="small text-secondary"><i class="bi bi-lightning me-1"></i>Hook First</span>
                    </div>
                </div>
            </div>

            <!-- Step 4: Creative Design & Art Direction -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card process-step-card p-4 d-flex flex-column h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="process-step-num mb-0">04</div>
                        <div class="service-icon-box" aria-hidden="true">
                            <i class="bi bi-palette"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-2">Creative Design &amp; Art Direction</h4>
                    <p class="text-secondary small mb-4 flex-grow-1">
                        We design visual graphics, custom lower-thirds, animated typography, color palettes, and motion title sequences that align consistently with your brand aesthetics.
                    </p>
                    <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                        <span class="process-step-badge">Step 4 • Motion &amp; Style</span>
                        <span class="small text-secondary"><i class="bi bi-layers me-1"></i>Brand Kit</span>
                    </div>
                </div>
            </div>

            <!-- Step 5: Development & Edit Execution -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card process-step-card p-4 d-flex flex-column h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="process-step-num mb-0">05</div>
                        <div class="service-icon-box" aria-hidden="true">
                            <i class="bi bi-film"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-2">Development &amp; Edit Execution</h4>
                    <p class="text-secondary small mb-4 flex-grow-1">
                        Our editors assemble the footage in Premiere Pro &amp; DaVinci Resolve—applying fast retention cuts, multi-cam switching, Hollywood ACES color grading, sound design, and audio mastering.
                    </p>
                    <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                        <span class="process-step-badge">Step 5 • The Master Edit</span>
                        <span class="small text-secondary"><i class="bi bi-sliders me-1"></i>ACES Grade</span>
                    </div>
                </div>
            </div>

            <!-- Step 6: Review & Revisions -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card process-step-card p-4 d-flex flex-column h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="process-step-num mb-0">06</div>
                        <div class="service-icon-box" aria-hidden="true">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-2">Review &amp; Revisions</h4>
                    <p class="text-secondary small mb-4 flex-grow-1">
                        You receive a private review link where you can leave timestamped comments directly on the timeline. We incorporate your revisions promptly to ensure 100% satisfaction.
                    </p>
                    <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                        <span class="process-step-badge">Step 6 • Fine-Tuning</span>
                        <span class="small text-secondary"><i class="bi bi-chat-square-dots me-1"></i>Timestamped</span>
                    </div>
                </div>
            </div>

            <!-- Step 7: Final Delivery & Publishing (Full-Width Finale Card) -->
            <div class="col-12">
                <div class="custom-card process-finale-card p-4 p-lg-5">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-8">
                            <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
                                <div class="process-step-num mb-0">07</div>
                                <span class="process-step-badge">Step 7 • Launch Ready</span>
                            </div>
                            <h3 class="fw-bold mb-2">Final Delivery &amp; Publishing</h3>
                            <p class="text-secondary mb-3">
                                We deliver pristine 4K ProRes Master exports, web-optimized MP4 files for Instagram and YouTube, custom thumbnail assets, and full project archives ready to dominate your feeds.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="process-deliverable-tag"><i class="bi bi-check-circle-fill text-success"></i> 4K Master Export</span>
                                <span class="process-deliverable-tag"><i class="bi bi-check-circle-fill text-success"></i> 9:16 Reels &amp; Shorts</span>
                                <span class="process-deliverable-tag"><i class="bi bi-check-circle-fill text-success"></i> 16:9 YouTube Ready</span>
                                <span class="process-deliverable-tag"><i class="bi bi-check-circle-fill text-success"></i> Custom Thumbnails &amp; Archive</span>
                            </div>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <div class="d-flex flex-column gap-2 ms-lg-auto" style="max-width: 260px;">
                                <a href="contact.php" class="btn-primary-orange text-decoration-none justify-content-center w-100">
                                    <span>Start Step 1 Now</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                                <a href="pricing.php" class="btn-outline-orange text-decoration-none justify-content-center w-100">
                                    <span>View Pricing Packages</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= PROCESS FAQ ================= -->
<section class="section-padding bg-charcoal" style="border-top:1px solid rgba(255,255,255,0.06); border-bottom:1px solid rgba(255,255,255,0.06);">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow-tag"><span class="yellow-dot"></span> COMMON QUESTIONS</div>
            <h2 class="fw-bold mb-2">Frequently Asked <span style="color:var(--gold);">Questions</span></h2>
            <p class="text-secondary mx-auto" style="max-width: 520px;">Everything you need to know about working with our Surat edit team.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion process-faq-accordion" id="processFaqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne" aria-expanded="true" aria-controls="faqOne">
                                What is the average turnaround time?
                            </button>
                        </h2>
                        <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#processFaqAccordion">
                            <div class="accordion-body">
                                For Instagram Reels and Shorts, our standard turnaround is 24 to 48 hours. Long-form YouTube videos (15–30 minutes) typically take 3 to 4 business days.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo" aria-expanded="false" aria-controls="faqTwo">
                                How do we send our video footage?
                            </button>
                        </h2>
                        <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#processFaqAccordion">
                            <div class="accordion-body">
                                You can upload files via Google Drive, Dropbox, WeTransfer, or Frame.io. If you are located in Surat (Mota Varachha, Katargam, Adajan, Vesu), you can also drop off an external SSD at our office at B-311, Pragati IT Park.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqThree" aria-expanded="false" aria-controls="faqThree">
                                What if I need revisions?
                            </button>
                        </h2>
                        <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#processFaqAccordion">
                            <div class="accordion-body">
                                Every project includes revision rounds. You can leave precise timestamped notes so our editors know the exact second and frame to adjust.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqFour" aria-expanded="false" aria-controls="faqFour">
                                Do you provide video shooting in Surat as well?
                            </button>
                        </h2>
                        <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#processFaqAccordion">
                            <div class="accordion-body">
                                Yes! We provide on-location camera crew, wireless audio, studio lighting, and 4K cinema cameras for corporate, retail, or creator shoots across Surat and Gujarat.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="section-padding text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">Ready to Start Step 1?</h2>
        <p class="text-secondary mx-auto mb-4" style="max-width: 500px;">
            Send us your brief or footage link today and receive your edited first draft within 48 hours.
        </p>
        <a href="contact.php" class="btn-primary-orange btn-lg text-decoration-none">
            <span>Initiate Project Now</span>
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</section>

<?php
require_once __DIR__ . "/includes/footer.php";
?>
