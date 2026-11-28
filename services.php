<?php
$page_title = "Video Editing Services in Surat | Reels, YouTube & AI Ads";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/header.php";

// Fetch all services from database
$services = [];
if (isset($conn) && $conn instanceof mysqli) {
    $res = @mysqli_query($conn, "SELECT * FROM services ORDER BY display_order ASC, id ASC");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $services[] = $row;
        }
    }
}

// Fallback services
if (empty($services)) {
    $services = [
        [
            'id' => 1,
            'title' => 'AI Film Making & Concept Videos',
            'category' => 'ai',
            'description' => 'Transform creative ideas into stunning cinematic visuals with AI-powered filmmaking. We combine artificial intelligence, creative storytelling, and professional video editing to produce engaging films, promotional videos, and visually impressive digital content.',
            'icon_class' => 'bi-robot',
            'badge_text' => 'AI & Creative Production',
            'features' => 'AI-generated cinematic videos and short films||Creative storytelling, scriptwriting, and storyboarding||AI-powered visual effects and scene generation||AI promotional videos, advertisements, and brand films',
            'starting_price' => '₹4,999'
        ],
        [
            'id' => 2,
            'title' => 'Professional Video Editing (4K)',
            'category' => 'editing',
            'description' => 'Hollywood-grade editing for long-form YouTube videos, documentaries, podcasts, and corporate brand showreels in Adobe Premiere Pro and DaVinci Resolve.',
            'icon_class' => 'bi-film',
            'badge_text' => '4K Ultra HD',
            'features' => 'Multi-camera synchronizing and smart angle switching||Documentary-style narrative assembly and B-roll layering||Hollywood ACES color grading and HDR dynamic range polish||Chapter marker structuring and retention graph pacing',
            'starting_price' => '₹2000'
        ],
        [
            'id' => 3,
            'title' => 'AI Ads & Short Video Creation',
            'category' => 'ads',
            'description' => 'High-converting paid advertising creatives designed for Meta Ads, YouTube Ads, and Google video campaigns. We combine AI-assisted workflows with UGC (User Generated Content) aesthetics.',
            'icon_class' => 'bi-lightning-charge',
            'badge_text' => 'High Conversion',
            'features' => 'Direct response ad hooks (Pain Point ➔ Solution ➔ CTA)||Multi-variation split testing assets for rapid media buying||AI voiceover integration and multi-lingual caption translations||Engineered specifically to maximize ROAS (Return on Ad Spend)',
            'starting_price' => '₹2,499'
        ],
        [
            'id' => 4,
            'title' => 'Reel Editing Services in Surat',
            'category' => 'reels',
            'description' => 'Short-form content is the single most powerful organic growth engine today. We produce viral-style Instagram Reels, YouTube Shorts, and TikToks optimized with psychological retention hooks.',
            'icon_class' => 'bi-phone',
            'badge_text' => '#1 Trending in Surat',
            'features' => 'High-energy fast-paced jump cuts and seamless wipes||Kinetic animated subtitles with emoji & keyword highlights||Trending audio syncing & custom sound effect (SFX) layering||First 3-second hook optimization to minimize algorithm bounce',
            'starting_price' => '₹3,999'
        ],
        [
            'id' => 5,
            'title' => 'Video Shooting & Production',
            'category' => 'production',
            'description' => 'Need camera crew on location? We provide professional on-site shooting across Surat—from corporate offices in Mota Varachha to factories, retail showrooms, and outdoor sets.',
            'icon_class' => 'bi-camera-reels',
            'badge_text' => 'On-Site in Surat',
            'features' => 'Cinema cameras (Sony FX Series) with prime G-Master lenses||Multi-point studio lighting and wireless lavalier audio||4K drone cinematography for real estate and manufacturing||Director on-site to guide posture, voice, and facial delivery',
            'starting_price' => '₹5,000 / day'
        ],
        [
            'id' => 6,
            'title' => 'Creative Scriptwriting',
            'category' => 'scripting',
            'description' => 'A great video begins with a magnetic script. Our writers craft compelling narratives, hook sentences, and call-to-actions tailored for your niche and Surat audience.',
            'icon_class' => 'bi-pencil-square',
            'badge_text' => 'Story Architecture',
            'features' => 'Attention-grabbing hook ideation and storyboard outlines||Educational & informative content scripting for founders||Humorous, relatable viral reel concepts for local businesses||Teleprompter-ready scripts with visual direction cues',
            'starting_price' => '₹4,999'
        ]
    ];
}
?>

<!-- ================= PAGE HERO ================= -->
<section class="multi-page-hero">
    <div class="container">
        <div class="eyebrow-tag">
            <span class="yellow-dot"></span>
            <span>SURAT'S COMPLETE VIDEO PRODUCTION AGENCY</span>
        </div>
        <h1 class="fw-bold">
            Tailor-Made Services Designed To <span style="color:var(--gold);">Scale Your Reach</span>
        </h1>
        <p>
            From viral Instagram Reels to 4K YouTube long-form post-production, we engineer every transition, sound effect, and keyframe for maximum audience retention.
        </p>
    </div>
</section>

<!-- ================= SERVICES LIST ================= -->
<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($services as $svc): ?>
                <?php 
                $features_list = !empty($svc['features']) ? explode('||', $svc['features']) : [];
                ?>
                <div class="col-lg-6">
                    <div class="custom-card p-4 p-md-5 d-flex flex-column h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                            <div class="service-icon-box mb-0">
                                <i class="bi <?php echo htmlspecialchars($svc['icon_class'] ?? 'bi-film'); ?>"></i>
                            </div>
                            <?php if (!empty($svc['badge_text'])): ?>
                                <span class="badge bg-dark border border-secondary text-warning px-3 py-2">
                                    <?php echo htmlspecialchars($svc['badge_text']); ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <h3 class="fw-bold mb-3 text-white"><?php echo htmlspecialchars($svc['title']); ?></h3>

                        <p class="text-secondary mb-3">
                            <?php echo htmlspecialchars($svc['description']); ?>
                        </p>

                        <?php if (!empty($features_list)): ?>
                            <ul class="service-feature-list mb-4 flex-grow-1">
                                <?php foreach ($features_list as $f): ?>
                                    <li><?php echo htmlspecialchars(trim($f)); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <div class="d-flex align-items-center justify-content-between pt-3 border-top border-secondary mt-auto flex-wrap gap-2">
                            <?php if (!empty($svc['starting_price'])): ?>
                                <div>
                                    <small class="text-muted d-block">Starting from</small>
                                    <strong class="fs-5" style="color:var(--gold);"><?php echo htmlspecialchars($svc['starting_price']); ?></strong>
                                </div>
                            <?php else: ?>
                                <div>
                                    <small class="text-muted d-block">Pricing</small>
                                    <strong class="fs-5 text-white">Custom Quote</strong>
                                </div>
                            <?php endif; ?>

                            <a href="contact.php?service=<?php echo urlencode($svc['title']); ?>" class="btn-primary-orange btn-sm text-decoration-none">
                                <span>Get a Quote →</span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= PRICING BANNER ================= -->
<section class="section-padding text-center bg-charcoal">
    <div class="container">
        <h2 class="fw-bold mb-3">Looking for Monthly Video Packages?</h2>
        <p class="text-secondary mb-4 mx-auto" style="max-width: 520px;">
            We offer transparent, fixed monthly retainers designed for Surat creators, influencers, and brands.
        </p>
        <a href="pricing.php" class="btn-primary-orange btn-lg text-decoration-none">
            <span>View Transparent Pricing Plans</span>
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</section>

<?php
require_once __DIR__ . "/includes/footer.php";
?>
