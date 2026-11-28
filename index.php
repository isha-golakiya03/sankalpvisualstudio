<?php
$page_title = "Sankalp Visual Studio | Professional Video Editing in Surat";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/header.php";
?>

<!-- ================= 1. HERO SECTION ================= -->
<section class="section-padding hero-vercel-bg position-relative overflow-hidden" style="padding-top: 130px; padding-bottom: 70px;">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Left Content Column -->
            <div class="col-lg-6">

                <div class="eyebrow-tag mb-3">
                    <span class="yellow-dot"></span>
                    <span>SANKALP VISUAL STUDIO</span>
                </div>

                <h1 class="hero-title fw-bold text-white mb-4" style="font-size: 3.4rem; line-height: 1.15; letter-spacing: -0.02em;">
                    Crafting Visual<br>
                    Stories <span style="color: var(--gold, #F7B914);">That</span><br>
                    <span style="color: var(--gold, #F7B914);">Connect &amp; Inspire</span>
                </h1>

                <p class="text-secondary mb-4 fs-6" style="line-height: 1.7; max-width: 520px;">
                    Professional video editing, cinematic storytelling, AI-powered advertisements, and creative post-production services for creators and businesses.
                </p>

                <div class="d-flex align-items-center flex-wrap gap-3 mb-5">
                    <a href="contact.php" class="btn-primary-orange text-decoration-none">
                        <span>Start Your Project &rarr;</span>
                    </a>

                    <a href="portfolio.php" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold text-decoration-none" style="border-color: rgba(255,255,255,0.25); font-size: 0.95rem;">
                        Explore Portfolio
                    </a>
                </div>

                <div class="d-flex align-items-center gap-4 pt-2">
                    <div>
                        <div class="fw-bold fs-3" style="color: var(--gold, #F7B914);">100+</div>
                        <div class="text-secondary small">Projects</div>
                    </div>

                    <div style="width: 1px; height: 32px; background: rgba(255,255,255,0.12);"></div>

                    <div>
                        <div class="fw-bold fs-3" style="color: var(--gold, #F7B914);">50+</div>
                        <div class="text-secondary small">Happy Clients</div>
                    </div>

                    <div style="width: 1px; height: 32px; background: rgba(255,255,255,0.12);"></div>

                    <div>
                        <div class="fw-bold fs-3" style="color: var(--gold, #F7B914);">24/7</div>
                        <div class="text-secondary small">Creative Ideas</div>
                    </div>
                </div>

            </div>

            <!-- Right Hero Video Column -->
            <div class="col-lg-6">
                <div class="position-relative mx-auto" style="max-width: 520px;">
                    <video
                        class="w-100 d-block"
                        autoplay
                        muted
                        loop
                        playsinline
                        preload="auto"
                        style="width: 100%; aspect-ratio: 16/10; object-fit: cover; border-radius: 28px;"
                    >
                        <source src="assets\videos\ganesh chaturthi.mp4" type="video/mp4">
                        Your browser does not support video.
                    </video>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= 2. ABOUT SANKALP VISUAL STUDIO ================= -->
<section class="section-padding position-relative" style="padding-top: 60px; padding-bottom: 70px;">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-5">
                <div class="eyebrow-tag mb-3">
                    <span class="yellow-dot"></span>
                    <span>ABOUT SANKALP VISUAL STUDIO</span>
                </div>

                <h2 class="fw-bold text-white mb-2" style="font-size: 2.3rem; line-height: 1.25;">
                    Crafting Visual Stories<br>
                    That Connect &amp; Inspire
                </h2>

                <p class="text-secondary small mb-4" style="line-height: 1.6;">
                    Professional post-production and editing mastery.
                </p>

                <div class="rounded-circle shadow-lg d-flex align-items-center justify-content-center" style="width: 260px; height: 260px; background: #ffffff; border: 6px solid #F7B914; box-shadow: 0 0 50px rgba(247, 185, 20, 0.25); margin-top: 15px;">
                    <img src="assets\videos\logo.png" alt="Sankalp Visual Studio Logo" style="max-width: 185px; max-height: 185px; object-fit: contain;">
                </div>
            </div>

            <div class="col-lg-7">
                <div class="row g-3">

                    <!-- Feature 1 -->
                    <div class="col-4">
                        <div class="custom-card p-3 h-100 text-center d-flex flex-column align-items-center justify-content-center" style="border-radius: 20px; background: var(--card-bg); border: 1px solid var(--card-border);">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px; background: rgba(247,185,20,0.08); border: 1.5px solid rgba(247,185,20,0.4);">
                                <i class="bi bi-film fs-5" style="color: var(--gold, #F7B914);"></i>
                            </div>
                            <h6 class="fw-bold text-white mb-1" style="font-size: 13px;">High Quality Editing</h6>
                            <p class="text-secondary mb-0" style="font-size: 11px;">Professional finishing</p>
                        </div>
                    </div>

                    <!-- Feature 2 -->
                    <div class="col-4">
                        <div class="custom-card p-3 h-100 text-center d-flex flex-column align-items-center justify-content-center" style="border-radius: 20px; background: var(--card-bg); border: 1px solid var(--card-border);">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px; background: rgba(247,185,20,0.08); border: 1.5px solid rgba(247,185,20,0.4);">
                                <i class="bi bi-clock fs-5" style="color: var(--gold, #F7B914);"></i>
                            </div>
                            <h6 class="fw-bold text-white mb-1" style="font-size: 13px;">Fast Delivery</h6>
                            <p class="text-secondary mb-0" style="font-size: 11px;">Reliable turnaround</p>
                        </div>
                    </div>

                    <!-- Feature 3 -->
                    <div class="col-4">
                        <div class="custom-card p-3 h-100 text-center d-flex flex-column align-items-center justify-content-center" style="border-radius: 20px; background: var(--card-bg); border: 1px solid var(--card-border);">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px; background: rgba(247,185,20,0.08); border: 1.5px solid rgba(247,185,20,0.4);">
                                <i class="bi bi-arrow-repeat fs-5" style="color: var(--gold, #F7B914);"></i>
                            </div>
                            <h6 class="fw-bold text-white mb-1" style="font-size: 13px;">Flexible Revisions</h6>
                            <p class="text-secondary mb-0" style="font-size: 11px;">Refine until right</p>
                        </div>
                    </div>

                    <!-- Feature 4 -->
                    <div class="col-4">
                        <div class="custom-card p-3 h-100 text-center d-flex flex-column align-items-center justify-content-center" style="border-radius: 20px; background: var(--card-bg); border: 1px solid var(--card-border);">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px; background: rgba(247,185,20,0.08); border: 1.5px solid rgba(247,185,20,0.4);">
                                <i class="bi bi-person fs-5" style="color: var(--gold, #F7B914);"></i>
                            </div>
                            <h6 class="fw-bold text-white mb-1" style="font-size: 13px;">Client Focused</h6>
                            <p class="text-secondary mb-0" style="font-size: 11px;">Built around you</p>
                        </div>
                    </div>

                    <!-- Feature 5 -->
                    <div class="col-4">
                        <div class="custom-card p-3 h-100 text-center d-flex flex-column align-items-center justify-content-center" style="border-radius: 20px; background: var(--card-bg); border: 1px solid var(--card-border);">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px; background: rgba(247,185,20,0.08); border: 1.5px solid rgba(247,185,20,0.4);">
                                <i class="bi bi-palette fs-5" style="color: var(--gold, #F7B914);"></i>
                            </div>
                            <h6 class="fw-bold text-white mb-1" style="font-size: 13px;">Creative Approach</h6>
                            <p class="text-secondary mb-0" style="font-size: 11px;">Fresh visual ideas</p>
                        </div>
                    </div>

                    <!-- Feature 6 -->
                    <div class="col-4">
                        <div class="custom-card p-3 h-100 text-center d-flex flex-column align-items-center justify-content-center" style="border-radius: 20px; background: var(--card-bg); border: 1px solid var(--card-border);">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 44px; height: 44px; background: rgba(247,185,20,0.08); border: 1.5px solid rgba(247,185,20,0.4);">
                                <i class="bi bi-cloud-check fs-5" style="color: var(--gold, #F7B914);"></i>
                            </div>
                            <h6 class="fw-bold text-white mb-1" style="font-size: 13px;">Delivery Ready</h6>
                            <p class="text-secondary mb-0" style="font-size: 11px;">Social &amp; professional</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= 3. OUR CORE SERVICES ================= -->
<section class="section-padding">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-5">
            <div>
                <div class="eyebrow-tag mb-2">
                    <span class="yellow-dot"></span>
                    <span>EXPERTISE</span>
                </div>
                <h2 class="fw-bold text-white mb-0" style="font-size: 2.2rem;">
                    Our Core <span style="color: var(--gold, #F7B914);">Services</span>
                </h2>
            </div>
            <a href="services.php" class="btn btn-outline-warning btn-sm rounded-pill px-3 py-2 text-decoration-none fw-semibold">
                View All Services &rarr;
            </a>
        </div>

        <div class="row g-4">

            <!-- 1. Short Film Production -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-radius: 20px;">
                    <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: rgba(247,185,20,0.1); border: 1px solid rgba(247,185,20,0.25);">
                        <i class="bi bi-film fs-5" style="color: var(--gold, #F7B914);"></i>
                    </div>
                    <h4 class="fw-bold text-white mb-2 fs-5">Short Film Production</h4>
                    <p class="text-secondary small flex-grow-1 mb-3" style="line-height: 1.6;">
                        Creative short film production with engaging storytelling, professional cinematography, scriptwriting, and high-quality video editing.
                    </p>
                    <a href="services.php" class="text-warning small fw-bold text-decoration-none">Explore Service &rarr;</a>
                </div>
            </div>

            <!-- 2. Reel Editing -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-radius: 20px;">
                    <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: rgba(247,185,20,0.1); border: 1px solid rgba(247,185,20,0.25);">
                        <i class="bi bi-phone fs-5" style="color: var(--gold, #F7B914);"></i>
                    </div>
                    <h4 class="fw-bold text-white mb-2 fs-5">Reel Editing</h4>
                    <p class="text-secondary small flex-grow-1 mb-3" style="line-height: 1.6;">
                        Instagram reels, YouTube Shorts, and engaging short-form videos with dynamic captions and smooth transitions.
                    </p>
                    <a href="services.php" class="text-warning small fw-bold text-decoration-none">Explore Service &rarr;</a>
                </div>
            </div>

            <!-- 3. Professional Video Editing -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-radius: 20px;">
                    <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: rgba(247,185,20,0.1); border: 1px solid rgba(247,185,20,0.25);">
                        <i class="bi bi-camera-video fs-5" style="color: var(--gold, #F7B914);"></i>
                    </div>
                    <h4 class="fw-bold text-white mb-2 fs-5">Professional Video Editing</h4>
                    <p class="text-secondary small flex-grow-1 mb-3" style="line-height: 1.6;">
                        Professional 4K video editing for YouTube videos, podcasts, promotional videos, and brand showreels.
                    </p>
                    <a href="services.php" class="text-warning small fw-bold text-decoration-none">Explore Service &rarr;</a>
                </div>
            </div>

            <!-- 4. Social Media Management -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-radius: 20px;">
                    <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: rgba(247,185,20,0.1); border: 1px solid rgba(247,185,20,0.25);">
                        <i class="bi bi-share fs-5" style="color: var(--gold, #F7B914);"></i>
                    </div>
                    <h4 class="fw-bold text-white mb-2 fs-5">Social Media Management</h4>
                    <p class="text-secondary small flex-grow-1 mb-3" style="line-height: 1.6;">
                        Professional social media management, content planning, post scheduling, and audience engagement to build a strong online presence for your brand.
                    </p>
                    <a href="services.php" class="text-warning small fw-bold text-decoration-none">Explore Service &rarr;</a>
                </div>
            </div>

            <!-- 5. AI Ads Creation -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-radius: 20px;">
                    <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: rgba(247,185,20,0.1); border: 1px solid rgba(247,185,20,0.25);">
                        <i class="bi bi-robot fs-5" style="color: var(--gold, #F7B914);"></i>
                    </div>
                    <h4 class="fw-bold text-white mb-2 fs-5">AI Ads Creation</h4>
                    <p class="text-secondary small flex-grow-1 mb-3" style="line-height: 1.6;">
                        Creative AI-powered advertisements and engaging promotional video content for brands and businesses.
                    </p>
                    <a href="services.php" class="text-warning small fw-bold text-decoration-none">Explore Service &rarr;</a>
                </div>
            </div>

            <!-- 6. Video Shooting & Production -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-radius: 20px;">
                    <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; background: rgba(247,185,20,0.1); border: 1px solid rgba(247,185,20,0.25);">
                        <i class="bi bi-camera-reels fs-5" style="color: var(--gold, #F7B914);"></i>
                    </div>
                    <h4 class="fw-bold text-white mb-2 fs-5">Video Shooting &amp; Production</h4>
                    <p class="text-secondary small flex-grow-1 mb-3" style="line-height: 1.6;">
                        Professional video shoots with cinematic visuals, lighting, and sound production across Surat, Gujarat.
                    </p>
                    <a href="services.php" class="text-warning small fw-bold text-decoration-none">Explore Service &rarr;</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= 4. FEATURED PORTFOLIO ================= -->
<section class="section-padding bg-charcoal" style="border-top: 1px solid rgba(255,255,255,0.06);">
    <div class="container">

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-5">
            <div>
                <div class="eyebrow-tag mb-2">
                    <span class="yellow-dot"></span>
                    <span>OUR CREATIVE WORK</span>
                </div>
                <h2 class="fw-bold text-white mb-0" style="font-size: 2.2rem;">
                    Featured <span style="color: var(--gold, #F7B914);">Portfolio</span>
                </h2>
            </div>
            <a href="portfolio.php" class="btn btn-outline-warning btn-sm rounded-pill px-3 py-2 text-decoration-none fw-semibold">
                View Full Portfolio &rarr;
            </a>
        </div>

        <div class="row g-4">

     
<!-- Project 1: Akshar Ved -->
<div class="col-lg-4 col-md-6">
    <div class="custom-card p-3 h-100 d-flex flex-column" style="border-radius: 20px;">

        <div class="position-relative rounded-4 overflow-hidden mb-3" style="aspect-ratio: 16/10; background: #162430;">

            <div id="aksharThumbnail" class="w-100 h-100 position-relative">
                <img src="assets/images/uploads/aksharwed.png"
                     alt="Akshar Ved Educational Video"
                     class="w-100 h-100"
                     style="object-fit: cover;">

                <span class="position-absolute badge rounded-pill fw-bold"
                      style="top:12px; left:12px; background:#F7B914; color:#000; font-size:11px; padding:5px 12px;">
                    EDUCATION
                </span>

                <button onclick="playAksharVideo()"
                        class="position-absolute top-50 start-50 translate-middle border-0 rounded-circle d-flex align-items-center justify-content-center shadow"
                        style="width:52px; height:52px; background:#F7B914; color:#000; cursor:pointer;">
                    <i class="bi bi-play-fill fs-3"></i>
                </button>
            </div>

            <video id="aksharVideo"
                   class="w-100 h-100"
                   controls
                   playsinline
                   preload="none"
                   style="display:none; object-fit:contain; background:#000;">

                <source src="assets/videos/akshar%20wed.mp4" type="video/mp4">

                Your browser does not support video.
            </video>
        </div>

        <h5 class="fw-bold text-white mb-2 fs-5">
            Akshar Ved - Educational Video
        </h5>

        <p class="text-secondary small flex-grow-1 mb-3" style="line-height:1.6;">
            An educational video featuring a teacher explaining concepts and helping students understand their lessons in a simple and clear way.
        </p>

        <div class="d-flex align-items-center justify-content-between">

            <button onclick="playAksharVideo()"
                    class="btn btn-link text-warning small fw-bold text-decoration-none p-0">
                <i class="bi bi-play-fill me-1"></i> Watch Video
            </button>

            <a href="assets/videos/akshar%20wed.mp4"
               target="_blank"
               rel="noopener"
               class="text-warning small fw-bold text-decoration-none">
                <i class="bi bi-box-arrow-up-right me-1"></i> New Tab
            </a>

        </div>
    </div>
</div>


        
<!-- Project 2: 15th August -->
<div class="col-lg-4 col-md-6">
    <div class="custom-card p-3 h-100 d-flex flex-column" style="border-radius: 20px;">

        <div class="position-relative rounded-4 overflow-hidden mb-3" style="aspect-ratio: 16/10; background: #162430;">

            <div id="augustThumbnail" class="w-100 h-100 position-relative">
                <img src="assets/images/uploads/15th august.png"
                     alt="15th August Reel"
                     class="w-100 h-100"
                     style="object-fit: cover;">

                <span class="position-absolute badge rounded-pill fw-bold"
                      style="top:12px; left:12px; background:#F7B914; color:#000; font-size:11px; padding:5px 12px;">
                    REELS
                </span>

                <button onclick="playAugustVideo()"
                        class="position-absolute top-50 start-50 translate-middle border-0 rounded-circle d-flex align-items-center justify-content-center shadow"
                        style="width:52px; height:52px; background:#F7B914; color:#000; cursor:pointer;">
                    <i class="bi bi-play-fill fs-3"></i>
                </button>
            </div>

            <video id="augustVideo" class="w-100 h-100" controls playsinline preload="none"
                   style="display:none; object-fit:contain; background:#000;">
                <source src="assets/videos/15th%20august.mp4" type="video/mp4">
                Your browser does not support video.
            </video>
        </div>

        <h5 class="fw-bold text-white mb-2 fs-5">Professional Reel Editing - 15th August</h5>

        <p class="text-secondary small flex-grow-1 mb-3" style="line-height:1.6;">
            A creative Independence Day video showcasing professional editing, engaging visuals and cinematic presentation.
        </p>

        <div class="d-flex align-items-center justify-content-between">
            <button onclick="playAugustVideo()"
                    class="btn btn-link text-warning small fw-bold text-decoration-none p-0">
                <i class="bi bi-play-fill me-1"></i> Watch Video
            </button>

            <a href="assets/videos/15th%20august.mp4"
               target="_blank" rel="noopener"
               class="text-warning small fw-bold text-decoration-none">
                <i class="bi bi-box-arrow-up-right me-1"></i> New Tab
            </a>
        </div>
    </div>
</div>


<!-- Project 3: Sheetal Ghee -->
<div class="col-lg-4 col-md-6">
    <div class="custom-card p-3 h-100 d-flex flex-column" style="border-radius: 20px;">

        <div class="position-relative rounded-4 overflow-hidden mb-3" style="aspect-ratio: 16/10; background: #162430;">

            <div id="sheetalThumbnail" class="w-100 h-100 position-relative">
                <img src="assets/images/uploads/sheetal ghee.png"
                     alt="Sheetal Ghee Advertisement"
                     class="w-100 h-100"
                     style="object-fit: cover;">

                <span class="position-absolute badge rounded-pill fw-bold"
                      style="top:12px; left:12px; background:#F7B914; color:#000; font-size:11px; padding:5px 12px;">
                    ADS
                </span>

                <button onclick="playSheetalVideo()"
                        class="position-absolute top-50 start-50 translate-middle border-0 rounded-circle d-flex align-items-center justify-content-center shadow"
                        style="width:52px; height:52px; background:#F7B914; color:#000; cursor:pointer;">
                    <i class="bi bi-play-fill fs-3"></i>
                </button>
            </div>

            <video id="sheetalVideo" class="w-100 h-100" controls playsinline preload="none"
                   style="display:none; object-fit:contain; background:#000;">
                <source src="assets/videos/sheetal%20ghee.mp4" type="video/mp4">
                Your browser does not support video.
            </video>
        </div>

        <h5 class="fw-bold text-white mb-2 fs-5">Sheetal Ghee Advertisement</h5>

        <p class="text-secondary small flex-grow-1 mb-3" style="line-height:1.6;">
            A creative advertisement for Sheetal Ghee, showcasing the brand through engaging visuals and professional video production.
        </p>

        <div class="d-flex align-items-center justify-content-between">
            <button onclick="playSheetalVideo()"
                    class="btn btn-link text-warning small fw-bold text-decoration-none p-0">
                <i class="bi bi-play-fill me-1"></i> Watch Video
            </button>

            <a href="assets/videos/sheetal%20ghee.mp4"
               target="_blank" rel="noopener"
               class="text-warning small fw-bold text-decoration-none">
                <i class="bi bi-box-arrow-up-right me-1"></i> New Tab
            </a>
        </div>
    </div>
</div>

</div>
</div>
</section>


<script>
function playAksharVideo() {
    const thumbnail = document.getElementById("aksharThumbnail");
    const video = document.getElementById("aksharVideo");

    thumbnail.style.display = "none";
    video.style.display = "block";

    video.play().catch(function(error) {
        console.log("Video playback:", error);
    });
}

function playAugustVideo() {
    const thumbnail = document.getElementById("augustThumbnail");
    const video = document.getElementById("augustVideo");

    thumbnail.style.display = "none";
    video.style.display = "block";

    video.play().catch(function(error) {
        console.log("Video playback:", error);
    });
}

function playSheetalVideo() {
    const thumbnail = document.getElementById("sheetalThumbnail");
    const video = document.getElementById("sheetalVideo");

    thumbnail.style.display = "none";
    video.style.display = "block";

    video.play().catch(function(error) {
        console.log("Video playback:", error);
    });
}
</script>

<!-- ================= 5. CHOOSE YOUR EDITING PLAN ================= -->
<section class="section-padding position-relative" style="padding-top: 90px; padding-bottom: 90px;">
    <div class="container">

        <div class="text-center mb-5">
            <div class="eyebrow-tag mb-2 d-inline-flex">
                <span class="yellow-dot"></span>
                <span>OUR PRICING</span>
            </div>

            <h2 class="fw-bold text-white mb-2" style="font-size: 2.2rem;">
                Choose Your <span style="color: var(--gold, #F7B914);">Editing Plan</span>
            </h2>

            <p class="text-secondary mx-auto mb-0" style="max-width: 540px;">
                Flexible plans for creators, brands, and growing businesses.
            </p>
        </div>

        <div class="row g-4 align-items-stretch justify-content-center">

            <!-- Basic Plan -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 d-flex flex-column h-100" style="border-radius: 22px; overflow: visible !important;">

                    <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width: 46px; height: 46px; background: rgba(247,185,20,0.1); border: 1px solid rgba(247,185,20,0.25);">
                        <i class="bi bi-film fs-5" style="color: var(--gold, #F7B914);"></i>
                    </div>

                    <h3 class="fw-bold text-white mb-1 fs-4">Basic</h3>
                    <p class="text-secondary small mb-4">For small creators &amp; individuals</p>

                    <div class="mb-4">
                        <span class="fw-bold text-white" style="font-size: 2.2rem;">₹999</span>
                        <span class="text-secondary small">/ project</span>
                    </div>

                    <ul class="list-unstyled flex-grow-1 mb-4" style="line-height: 2;">
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Basic Editing &amp; Trimming</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Up to 5 Minutes</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>1 Revision</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Delivery in 2 Days</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>1080p Full HD Export</li>
                    </ul>

                    <a href="contact.php?plan=Basic" class="btn-primary-orange w-100 py-3 text-center text-decoration-none">
                        Get Started
                    </a>
                </div>
            </div>

            <!-- Standard Plan -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 d-flex flex-column h-100 position-relative" style="border-radius: 22px; border: 1px solid var(--gold, #F7B914); box-shadow: 0 0 35px rgba(247, 185, 20, 0.2); overflow: visible !important;">

                    <div class="position-absolute top-0 start-50 translate-middle badge rounded-pill fw-bold text-dark" style="background: var(--gold, #F7B914); padding: 6px 18px; font-size: 11px; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(247, 185, 20, 0.4);">
                        MOST POPULAR
                    </div>

                    <div class="rounded-3 d-flex align-items-center justify-content-center mb-3 mt-1" style="width: 46px; height: 46px; background: rgba(247,185,20,0.1); border: 1px solid rgba(247,185,20,0.25);">
                        <i class="bi bi-star fs-5" style="color: var(--gold, #F7B914);"></i>
                    </div>

                    <h3 class="fw-bold text-white mb-1 fs-4">Standard</h3>
                    <p class="text-secondary small mb-4">For growing creators &amp; brands requiring retention-first edits</p>

                    <div class="mb-4">
                        <span class="fw-bold text-white" style="font-size: 2rem;">Custom Quote</span>
                        <span class="text-secondary small">/ project</span>
                    </div>

                    <ul class="list-unstyled flex-grow-1 mb-4" style="line-height: 2;">
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Advanced Editing &amp; Pacing</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Up to 15 Minutes</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>3 Revisions</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Motion Graphics (Basic)</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Delivery in 3 Days</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Multi-Ratio Export</li>
                    </ul>

                    <a href="contact.php?plan=Standard" class="btn-primary-orange w-100 py-3 text-center text-decoration-none" style="box-shadow: 0 4px 20px rgba(247,185,20,0.4);">
                        Get Started
                    </a>
                </div>
            </div>

            <!-- Premium Plan -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 d-flex flex-column h-100" style="border-radius: 22px; overflow: visible !important;">

                    <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width: 46px; height: 46px; background: rgba(247,185,20,0.1); border: 1px solid rgba(247,185,20,0.25);">
                        <i class="bi bi-layers fs-5" style="color: var(--gold, #F7B914);"></i>
                    </div>

                    <h3 class="fw-bold text-white mb-1 fs-4">Premium</h3>
                    <p class="text-secondary small mb-4">For established brands &amp; cinematic storytelling</p>

                    <div class="mb-4">
                        <span class="fw-bold text-white" style="font-size: 2.2rem;">₹3,999</span>
                        <span class="text-secondary small">/ project</span>
                    </div>

                    <ul class="list-unstyled flex-grow-1 mb-4" style="line-height: 2;">
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Cinematic Editing</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Up to 30 Minutes</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Flexible Revisions</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Motion Graphics (Advanced)</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Color Grading &amp; Sound Design</li>
                        <li class="small text-light"><i class="bi bi-check-circle-fill text-success me-2"></i>Priority Delivery in 5 Days</li>
                    </ul>

                    <a href="contact.php?plan=Premium" class="btn-primary-orange w-100 py-3 text-center text-decoration-none">
                        Get Started
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= 6. WHAT OUR CLIENTS SAY ================= -->
<section class="section-padding bg-charcoal" style="border-top: 1px solid rgba(255,255,255,0.06); border-bottom: 1px solid rgba(255,255,255,0.06);">
    <div class="container">

        <div class="text-center mb-5">
            <div class="eyebrow-tag mb-2 d-inline-flex">
                <span class="yellow-dot"></span>
                <span>CLIENT FEEDBACK</span>
            </div>

            <h2 class="fw-bold text-white mb-0" style="font-size: 2.2rem;">
                What Our <span style="color: var(--gold, #F7B914);">Clients Say</span>
            </h2>
        </div>

        <div class="row g-4 justify-content-center">

            <!-- Review 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-radius: 20px;">
                    <div class="text-warning mb-3 fs-5">★★★★★</div>
                    <p class="text-light small flex-grow-1 mb-4" style="line-height: 1.7;">
                        &ldquo;The team understood our creative vision and delivered professional videos that matched our brand identity.&rdquo;
                    </p>

                    <div class="d-flex align-items-center gap-3 mt-auto">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px; background: rgba(247, 185, 20, 0.15); color: var(--gold, #F7B914); border: 1px solid rgba(247, 185, 20, 0.3);">R</div>
                        <div>
                            <div class="fw-bold text-white small">Rahul Patel</div>
                            <div class="text-secondary" style="font-size: 11px;">Business Owner</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-radius: 20px;">
                    <div class="text-warning mb-3 fs-5">★★★★★</div>
                    <p class="text-light small flex-grow-1 mb-4" style="line-height: 1.7;">
                        &ldquo;Excellent reel editing, smooth transitions, and attractive captions. The overall quality was impressive.&rdquo;
                    </p>

                    <div class="d-flex align-items-center gap-3 mt-auto">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px; background: rgba(247, 185, 20, 0.15); color: var(--gold, #F7B914); border: 1px solid rgba(247, 185, 20, 0.3);">P</div>
                        <div>
                            <div class="fw-bold text-white small">Priya Shah</div>
                            <div class="text-secondary" style="font-size: 11px;">Content Creator</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-radius: 20px;">
                    <div class="text-warning mb-3 fs-5">★★★★★</div>
                    <p class="text-light small flex-grow-1 mb-4" style="line-height: 1.7;">
                        &ldquo;Creative ideas, professional communication, and quality output made our video project a great experience.&rdquo;
                    </p>

                    <div class="d-flex align-items-center gap-3 mt-auto">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px; background: rgba(247, 185, 20, 0.15); color: var(--gold, #F7B914); border: 1px solid rgba(247, 185, 20, 0.3);">A</div>
                        <div>
                            <div class="fw-bold text-white small">Aniket Mehta</div>
                            <div class="text-secondary" style="font-size: 11px;">Marketing Professional</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= 7. CTA BANNER ================= -->
<section class="section-padding position-relative" style="padding-top: 80px; padding-bottom: 80px;">
    <div class="container">

        <div class="custom-card p-5 text-center mx-auto" style="max-width: 960px; border-radius: 28px; background: radial-gradient(circle at top, rgba(247, 185, 20, 0.08), rgba(6, 37, 50, 0.78)); border: 1px solid rgba(247, 185, 20, 0.22); box-shadow: 0 20px 60px rgba(0,0,0,0.4);">

            <div class="eyebrow-tag mb-3 d-inline-flex">
                <span class="yellow-dot"></span>
                <span>LET'S WORK TOGETHER</span>
            </div>

            <h2 class="fw-bold text-white mb-3" style="font-size: 2.3rem;">
                Ready to Bring Your Vision to Life?
            </h2>

            <p class="text-secondary mx-auto mb-4" style="max-width: 580px; line-height: 1.7;">
                Tell us about your project. Let's create engaging, professional videos that communicate your story.
            </p>

            <div class="d-flex align-items-center justify-content-center flex-wrap gap-3">
                <a href="contact.php" class="btn-primary-orange text-decoration-none px-4 py-3">
                    <span>Start Your Project &rarr;</span>
                </a>

                <a href="https://wa.me/918200515412" target="_blank" rel="noopener" class="btn btn-outline-light rounded-pill px-4 py-3 fw-semibold text-decoration-none" style="border-color: rgba(255,255,255,0.25);">
                    <i class="bi bi-whatsapp me-2 text-success fs-5"></i> WhatsApp Us
                </a>
            </div>

        </div>
    </div>
</section>

<?php
require_once __DIR__ . "/includes/footer.php";
?>