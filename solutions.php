<?php
$page_title = "Tailored Video Solutions | Sankalp Visual Studio Surat";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/header.php";
?>

<!-- ================= PAGE HERO ================= -->
<section class="multi-page-hero">
    <div class="container">
        <div class="eyebrow-tag">
            <span class="yellow-dot"></span>
            <span>INDUSTRY-SPECIFIC EDITING BLUEPRINTS</span>
        </div>
        <h1 class="fw-bold">
            Tailored Video <span style="color:var(--gold);">Solutions</span>
        </h1>
        <p>
            Whether you are a solo creator, a luxury diamond brand, or a high-growth D2C business in Gujarat, we craft editing strategies that resonate with your target audience.
        </p>
    </div>
</section>

<!-- ================= SOLUTIONS GRID ================= -->
<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <!-- Solution 1: Creators & Influencers -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-top: 4px solid var(--gold);">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="service-icon-box mb-0"><i class="bi bi-phone"></i></div>
                        <span class="badge bg-warning text-dark fw-bold">CREATORS</span>
                    </div>
                    <h4 class="fw-bold mb-2">Social Media Creators & Influencers</h4>
                    <p class="text-secondary small mb-3 flex-grow-1">
                        Turn raw talking-head footage into binge-worthy Instagram Reels and YouTube Shorts. We inject kinetic animated subtitles, dynamic B-roll cutaways, zooms, sound effects, and sound mixing so your retention stays above 85%.
                    </p>
                    <ul class="service-feature-list small mb-4">
                        <li>Retention pacing that triggers algorithm push</li>
                        <li>Kinetic typography & Alex Hormozi style captions</li>
                        <li>Trending audio identification & beat sync</li>
                        <li>48-Hour delivery per reel</li>
                    </ul>
                    <a href="contact.php?niche=creators" class="btn-outline-orange text-center w-100 text-decoration-none">Explore Creator Retainers</a>
                </div>
            </div>

            <!-- Solution 2: E-Commerce & D2C Brands -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-top: 4px solid #38bdf8;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="service-icon-box mb-0" style="color:#38bdf8;border-color:rgba(56,189,248,0.4);"><i class="bi bi-cart-check"></i></div>
                        <span class="badge bg-info text-dark fw-bold">E-COMMERCE</span>
                    </div>
                    <h4 class="fw-bold mb-2">E-Commerce & High ROAS Meta Ads</h4>
                    <p class="text-secondary small mb-3 flex-grow-1">
                        Stop burning ad spend on low-converting creatives. We build rapid 3-second hook variations, customer testimonial mashups, unboxing reels, and problem-solution video ads engineered to lower your customer acquisition cost (CAC).
                    </p>
                    <ul class="service-feature-list small mb-4">
                        <li>Multiple hook variations for A/B testing</li>
                        <li>UGC native aesthetics that blend into feeds</li>
                        <li>High-converting call-to-action overlays</li>
                        <li>Optimized for Meta, TikTok & YouTube Shorts Ads</li>
                    </ul>
                    <a href="contact.php?niche=ecommerce" class="btn-outline-orange text-center w-100 text-decoration-none">Boost Ad ROAS</a>
                </div>
            </div>

            <!-- Solution 3: Surat Diamond & Textile Brands -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-top: 4px solid #a855f7;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="service-icon-box mb-0" style="color:#a855f7;border-color:rgba(168,85,247,0.4);"><i class="bi bi-gem"></i></div>
                        <span class="badge bg-primary text-white fw-bold">SURAT ENTERPRISE</span>
                    </div>
                    <h4 class="fw-bold mb-2">Jewelry & Textile Manufacturing</h4>
                    <p class="text-secondary small mb-3 flex-grow-1">
                        Tailored for Surat's premier diamond jewelry houses and textile fashion brands. We specialize in micro-detail color accuracy, sparkle enhancement, slow-motion fabric flow edits, and luxury showroom catalog videos.
                    </p>
                    <ul class="service-feature-list small mb-4">
                        <li>DCI-P3 calibrated color for true fabric/gold tones</li>
                        <li>Macro jewelry sparkle & reflection polishing</li>
                        <li>Fashion catalog vertical lookbooks</li>
                        <li>On-site cinema shooting crew available in Surat</li>
                    </ul>
                    <a href="contact.php?niche=surat_industry" class="btn-outline-orange text-center w-100 text-decoration-none">Discuss Luxury Project</a>
                </div>
            </div>

            <!-- Solution 4: Real Estate & Builders -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-top: 4px solid #10b981;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="service-icon-box mb-0" style="color:#10b981;border-color:rgba(16,185,129,0.4);"><i class="bi bi-buildings"></i></div>
                        <span class="badge bg-success text-white fw-bold">REAL ESTATE</span>
                    </div>
                    <h4 class="fw-bold mb-2">Real Estate & Architectural Tours</h4>
                    <p class="text-secondary small mb-3 flex-grow-1">
                        High-end property walkthroughs, drone flyover cuts, and lifestyle reels that help builders and agents across Gujarat close high-ticket property buyers and investor inquiries.
                    </p>
                    <ul class="service-feature-list small mb-4">
                        <li>Smooth drone stabilization & horizon leveling</li>
                        <li>Interior dynamic range exposure balancing</li>
                        <li>Agent voiceover syncing & property specs graphics</li>
                        <li>Proven to drive 400+ buyer inquiries per campaign</li>
                    </ul>
                    <a href="contact.php?niche=realestate" class="btn-outline-orange text-center w-100 text-decoration-none">Real Estate Showcase</a>
                </div>
            </div>

            <!-- Solution 5: YouTube & Podcasts -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-top: 4px solid #ef4444;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="service-icon-box mb-0" style="color:#ef4444;border-color:rgba(239,68,68,0.4);"><i class="bi bi-mic"></i></div>
                        <span class="badge bg-danger text-white fw-bold">YOUTUBE</span>
                    </div>
                    <h4 class="fw-bold mb-2">Podcasts & Long-Form YouTube</h4>
                    <p class="text-secondary small mb-3 flex-grow-1">
                        Complete post-production for episodic podcasts, interview series, and high-budget documentary videos. Includes multi-camera switching, studio audio cleanup, and automated clip repurposing into 10+ short viral clips.
                    </p>
                    <ul class="service-feature-list small mb-4">
                        <li>Multi-cam auto-switching on speaker audio cues</li>
                        <li>iZotope audio repair: hum removal & voice leveling</li>
                        <li>Custom branded lower-thirds & intro/outro sequences</li>
                        <li>Repurposed shorts pack included with every episode</li>
                    </ul>
                    <a href="contact.php?niche=youtube" class="btn-outline-orange text-center w-100 text-decoration-none">Scale Your Podcast</a>
                </div>
            </div>

            <!-- Solution 6: Corporate & Brand Films -->
            <div class="col-lg-4 col-md-6">
                <div class="custom-card p-4 h-100 d-flex flex-column" style="border-top: 4px solid #f59e0b;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="service-icon-box mb-0" style="color:#f59e0b;border-color:rgba(245,158,11,0.4);"><i class="bi bi-briefcase"></i></div>
                        <span class="badge bg-warning text-dark fw-bold">CORPORATE</span>
                    </div>
                    <h4 class="fw-bold mb-2">Corporate Films & Brand Authority</h4>
                    <p class="text-secondary small mb-3 flex-grow-1">
                        High-polish company showreels, founder journey documentaries, CSR videos, and recruitment reels designed to establish unquestionable market leadership and enterprise client credibility.
                    </p>
                    <ul class="service-feature-list small mb-4">
                        <li>Executive interview color grading & sound mastering</li>
                        <li>Bespoke motion graphic kinetic infographics</li>
                        <li>Cinematic licensed music composition</li>
                        <li>Multi-format delivery (Web, Event Screen, Social)</li>
                    </ul>
                    <a href="contact.php?niche=corporate" class="btn-outline-orange text-center w-100 text-decoration-none">Discuss Corporate Film</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= CALL TO ACTION ================= -->
<section class="section-padding bg-charcoal text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">Find the Perfect Blueprint for Your Brand</h2>
        <p class="text-secondary mb-4 mx-auto" style="max-width: 520px;">
            Book a 15-minute discovery consultation. We will analyze your current videos and build a custom content workflow tailored to your business model.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="contact.php" class="btn-primary-orange text-decoration-none">
                <span>Book Strategy Call</span>
                <i class="bi bi-arrow-right"></i>
            </a>
            <a href="portfolio.php" class="btn-outline-orange text-decoration-none">
                <span>View Portfolio Case Studies</span>
            </a>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . "/includes/footer.php";
?>
