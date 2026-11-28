<?php
$page_title = "Portfolio & Showreel | Sankalp Visual Studio Surat";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/header.php";

/**
 * ==============================================================================
 * SANKALP VISUAL STUDIO - PORTFOLIO SHOWREEL ITEMS
 * ==============================================================================
 *
 * You can easily change the image and video files here:
 *
 * - 'image': Image or thumbnail file path.
 *   Example: 'assets/images/portfolio/portfolio-1.jpg'
 *
 * - 'video_url': Video file path or external video link.
 *   Example: '15th august.mp4', 'ganesh chaturthi.mp4'
 *
 * - 'category': Portfolio filter category.
 *
 * Available Categories:
 * ai_film_making_ai_ads
 * ai_ads_reels
 * personal_branding
 * event_videos
 * ugc_content
 * reels
 *
 */

$portfolio_items = [
    [
        'id'           => 1,
        'title'        => 'AI Ads & Reels',
        'category'     => 'ai_ads_reels',
        'badge_top'    => 'AI ADS & REELS',
        'badge_bottom' => 'AI Ads & Reels',
        'client_name'  => 'Sheetal Milk',
        'image'        => "assets/images/uploads/sheetal milk.png",
        'video_url'    => "assets/videos/Sheetal Milk.mp4",
        'description'  => 'Creative AI advertisements, engaging reels, dynamic transitions and innovative video editing.'
    ],
    [
        'id'           => 2,
        'title'        => 'Personal Branding',
        'category'     => 'personal_branding',
        'badge_top'    => 'PERSONAL BRANDING',
        'badge_bottom' => 'Personal Branding',
        'client_name'  => "DARSHAN SIR'S Academy Of Learning",
        'image'        => "assets/images/uploads/DSA live.png",
        'video_url'    => "assets/videos/DSA sir (1).mp4",
        'description'  => 'Professional personal branding videos, founder reels, business profiles and social media content.'
    ],
    [
        'id'           => 3,
        'title'        => 'Event Videos',
        'category'     => 'event_videos',
        'badge_top'    => 'EVENT VIDEOS',
        'badge_bottom' => 'Event Videos',
        'client_name'  => 'Sankalp Visual Studio',
        'image'        => "assets/images/uploads/janmashtami.png",
        'video_url'    => "assets/videos/janmashtami.mp4",
        'description'  => 'Professional event coverage, celebrations, corporate events and cinematic event highlights.'
    ],
    [
        'id'           => 4,
        'title'        => 'UGC Content',
        'category'     => 'ugc_content',
        'badge_top'    => 'UGC CONTENT',
        'badge_bottom' => 'UGC Content',
        'client_name'  => 'Dr. Jemin Busa',
        'image'        => "assets/images/uploads/sumeru dental care.png",
        'video_url'    => "assets/videos/sumeru dental care.mp4",
        'description'  => 'Creator-style videos, product showcases, authentic storytelling and user-generated content.'
    ],
    [
        'id'           => 5,
        'title'        => 'FRNDZY EVENT',
        'category'     => 'reels',
        'badge_top'    => 'PROJECT',
        'badge_bottom' => 'Reels',
        'client_name'  => 'FRNDZY EVENTS',
        'image'        => "assets/images/uploads/Frendzy event.png",
        'video_url'    => "assets/videos/frendzy event.mp4",
        'description'  => 'Creative reel featuring engaging visuals, professional editing and smooth transitions.'
    ],
    [
        'id'           => 6,
        'title'        => 'Journey of RW',
        'category'     => 'reels',
        'badge_top'    => 'PROJECT',
        'badge_bottom' => 'Reels',
        'client_name'  => 'Red & White',
        'image'        => "assets/images/uploads/journey of RW.png",
        'video_url'    => "assets/videos/journey of RW.mp4",
        'description'  => 'Creative video content showcasing storytelling and modern editing techniques.'
    ]
];

// Always use the curated portfolio items for the exact matching design.
$display_portfolio = $portfolio_items;
?>

<!-- ================= PAGE HERO ================= -->

<section class="multi-page-hero">
    <div class="container">
        <div class="eyebrow-tag">
            <span class="yellow-dot"></span>
            <span>PROOF OF ENGAGEMENT</span>
        </div>

        <h1 class="fw-bold">
            Our Featured <span style="color:var(--gold);">Work &amp; Showreel</span>
        </h1>

        <p>
            Explore our creative portfolio featuring AI film making, AI advertisements, personal branding, event videos, UGC content and reels.
        </p>
    </div>
</section>

<!-- ================= PORTFOLIO GALLERY ================= -->

<section class="section-padding">
    <div class="container">

        <!-- Search and Filter Controls -->

        <div class="row justify-content-between align-items-center mb-4 g-3">

            <div class="col-lg-8 col-md-7">
                <div class="portfolio-filter-buttons justify-content-start mb-0 flex-wrap gap-2 d-flex">

                    <button type="button" class="filter-pill-btn active" data-filter="all">
                        All Projects
                    </button>

                    <button type="button" class="filter-pill-btn" data-filter="ai_film_making_ai_ads">
                        AI Film Making &amp; AI Ads
                    </button>

                    <button type="button" class="filter-pill-btn" data-filter="ai_ads_reels">
                        AI Ads &amp; Reels
                    </button>

                    <button type="button" class="filter-pill-btn" data-filter="personal_branding">
                        Personal Branding
                    </button>

                    <button type="button" class="filter-pill-btn" data-filter="event_videos">
                        Event Videos
                    </button>

                    <button type="button" class="filter-pill-btn" data-filter="ugc_content">
                        UGC Content
                    </button>

                    <button type="button" class="filter-pill-btn" data-filter="reels">
                        Reels
                    </button>

                </div>
            </div>

            <div class="col-lg-4 col-md-5">
                <div class="input-group">

                    <span class="input-group-text bg-dark border-secondary text-secondary"
                          style="background: rgba(6,37,50,0.8) !important; border-color: rgba(247,185,20,0.25) !important;">

                        <i class="bi bi-search" style="color: var(--gold);"></i>

                    </span>

                    <input
                        type="text"
                        id="portfolioSearchInput"
                        class="form-control text-white"
                        placeholder="Search projects by keyword..."
                        style="background: rgba(6,37,50,0.8); border-color: rgba(247,185,20,0.25);"
                    >

                </div>
            </div>

        </div>

        <!-- Portfolio Grid -->

        <div class="row g-4" id="portfolioGalleryGrid">

            <?php foreach ($display_portfolio as $item): ?>

                <?php
                $category = strtolower(trim((string)($item['category'] ?? 'reels')));
                $raw_video = trim((string)($item['video_url'] ?? '#'));
                $img_src = !empty($item['image']) ? $item['image'] : 'assets/images/clean_circular_logo.png';
                $card_id = 'thumb-card-' . $item['id'];
                ?>

                <div class="col-lg-4 col-md-6 portfolio-item-card"
                     data-category="<?php echo e($category); ?>">

                    <div class="custom-card p-3 d-flex flex-column h-100"
                         style="background: rgba(6, 37, 50, 0.7); border: 1px solid rgba(247, 185, 20, 0.22); border-radius: 20px;">

                        <!-- Project Image / Thumbnail Container -->

                        <div class="portfolio-media-thumb mb-3 position-relative"
                             id="<?php echo e($card_id); ?>"
                             style="border-radius: 16px; overflow: hidden; height: 210px; background: #020f16;">

                            <!-- Top Left Badge -->

                            <span class="portfolio-tag"
                                  style="position: absolute; top: 12px; left: 12px; z-index: 2; font-size: 10px; padding: 4px 10px; letter-spacing: 0.5px;">

                                <?php echo e($item['badge_top'] ?? 'PROJECT'); ?>

                            </span>

                            <!-- Thumbnail Image -->

                            <img
                                src="<?php echo e($img_src); ?>"
                                alt="<?php echo e($item['title'] ?? ''); ?>"
                                loading="lazy"
                                style="width: 100%; height: 100%; object-fit: cover;"
                            >

                            <!-- Center Play Button -->

                            <button
                                type="button"
                                class="play-ring border-0"
                                onclick="playVideoInCard('<?php echo e($card_id); ?>', '<?php echo e($raw_video); ?>', '<?php echo addslashes(e($item['title'])); ?>')"
                                title="Play video inside card"
                                aria-label="Play video">

                                <i class="bi bi-play-fill fs-3"></i>

                            </button>

                            <!-- Bottom Right Badge -->

                            <span class="portfolio-views"
                                  style="position: absolute; bottom: 12px; right: 12px; z-index: 2; font-size: 11px; font-weight: 600; background: rgba(2, 20, 28, 0.85); border: 1px solid rgba(247, 185, 20, 0.35); padding: 3px 10px; border-radius: 20px; color: #fff;">

                                <?php echo e($item['badge_bottom'] ?? 'Reels'); ?>

                            </span>

                        </div>

                        <!-- Client Name and Project Title -->

                        <span class="small fw-bold mb-1"
                              style="color: var(--gold); font-size: 12px;">

                            <?php echo e($item['client_name'] ?? 'Client Partner'); ?>

                        </span>

                        <h5 class="fw-bold text-white mb-2"
                            style="font-size: 1.15rem;">

                            <?php echo e($item['title'] ?? 'Untitled Project'); ?>

                        </h5>

                        <p class="text-secondary small mb-3 flex-grow-1"
                           style="font-size: 12px; line-height: 1.6;">

                            <?php echo e($item['description'] ?? ''); ?>

                        </p>

                        <!-- Action Buttons -->

                        <div class="mt-auto pt-2">

                            <!-- Watch Video Button - Opens Video in New Tab -->

                            <a
                                href="<?php echo e($raw_video); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-sm w-100 fw-bold d-flex align-items-center justify-content-center gap-2 mb-2"
                                style="background: transparent; border: 1.5px solid rgba(247, 185, 20, 0.55); color: var(--gold); border-radius: 8px; padding: 6px 12px; font-size: 12.5px; transition: all 0.25s ease;"
                                onmouseover="this.style.background='var(--gold)'; this.style.color='#02141c';"
                                onmouseout="this.style.background='transparent'; this.style.color='var(--gold)';">

                                <i class="bi bi-play-circle-fill"></i>

                                <span>Watch Video</span>

                                <i class="bi bi-box-arrow-up-right small"
                                   style="font-size: 10px;"></i>

                            </a>

                            <!-- Request Similar Edit Link -->

                            <a
                                href="contact.php?project=<?php echo urlencode($item['title'] ?? ''); ?>"
                                class="text-warning small fw-bold text-decoration-none d-inline-flex align-items-center gap-1"
                                style="font-size: 12px;">

                                <span>Request Similar Edit</span>

                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- Empty Filter Message -->

        <div id="portfolioEmptyMessage"
             class="text-center text-secondary py-5"
             style="display:none;">

            <i class="bi bi-camera-reels fs-1 d-block mb-3 text-secondary"></i>

            <h5>No projects found matching your filter.</h5>

            <p class="small">
                Try switching category tabs or clearing your search query.
            </p>

        </div>

    </div>
</section>

<!-- ================= CTA BANNER ================= -->

<section class="section-padding text-center"
         style="border-top: 1px solid rgba(255,255,255,0.06);">

    <div class="container">

        <h2 class="fw-bold mb-3 text-white">
            Want Your Video to Be Our Next Case Study?
        </h2>

        <p class="text-secondary mx-auto mb-4" style="max-width:540px;">

            Let's turn your raw camera footage into engaging, cinematic visuals that attract hundreds of thousands of views.

        </p>

        <div class="d-flex justify-content-center gap-3 flex-wrap">

            <a href="contact.php"
               class="btn-primary-orange text-decoration-none">

                <span>Start Your Project</span>

                <i class="bi bi-arrow-right"></i>

            </a>

            <a href="pricing.php"
               class="btn btn-outline-warning rounded-pill px-4 py-2 fw-semibold text-decoration-none">

                <span>Check Monthly Packages</span>

            </a>

        </div>

    </div>

</section>

<!-- ================= INLINE VIDEO PLAYBACK SCRIPT ================= -->

<script>

/**
 * In-Card Video Playback
 *
 * When the user clicks the play button,
 * the video plays directly inside the selected portfolio card.
 */

function playVideoInCard(containerId, videoSrc, videoTitle) {

    const container = document.getElementById(containerId);

    if (!container) return;

    // Pause other currently playing inline videos and restore their thumbnails.

    document.querySelectorAll('.card-inline-video').forEach(function(vid) {

        vid.pause();

        const parent = vid.closest('.portfolio-media-thumb');

        if (parent && parent.dataset.originalThumb) {

            parent.innerHTML = parent.dataset.originalThumb;

        }

    });

    // Save the original thumbnail HTML.

    if (!container.dataset.originalThumb) {

        container.dataset.originalThumb = container.innerHTML;

    }

    // Insert the inline video player inside the selected card.

    container.innerHTML = `
        <div style="position:relative; width:100%; height:100%; background:#000;">

            <video
                class="card-inline-video"
                controls
                autoplay
                playsinline
                style="width:100%; height:100%; object-fit:contain; background:#000;">

                <source src="${videoSrc}" type="video/mp4">

                Your browser does not support HTML5 video.

            </video>

            <button
                type="button"
                class="btn btn-sm btn-dark text-white rounded-circle position-absolute"
                style="top:8px; right:8px; z-index:10; width:30px; height:30px; padding:0; display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,0.75); border:1px solid rgba(247,185,20,0.4);"
                onclick="closeCardVideo('${containerId}')"
                title="Close player and return to thumbnail">

                <i class="bi bi-x-lg" style="font-size:12px;"></i>

            </button>

        </div>
    `;

}

/**
 * Close the inline video player and restore the original thumbnail.
 */

function closeCardVideo(containerId) {

    const container = document.getElementById(containerId);

    if (container && container.dataset.originalThumb) {

        const vid = container.querySelector('video');

        if (vid) vid.pause();

        container.innerHTML = container.dataset.originalThumb;

    }

}

/**
 * Search and Category Filter Logic
 */

document.addEventListener('DOMContentLoaded', function() {

    const filterBtns = document.querySelectorAll('.filter-pill-btn');

    const searchInput = document.getElementById('portfolioSearchInput');

    const cards = document.querySelectorAll('.portfolio-item-card');

    const emptyMsg = document.getElementById('portfolioEmptyMessage');

    let currentFilter = 'all';

    let currentSearch = '';

    function applyFilterAndSearch() {

        let visibleCount = 0;

        cards.forEach(function(card) {

            const cardCategory = (card.getAttribute('data-category') || '').toLowerCase();

            const cardText = (card.innerText || '').toLowerCase();

            const matchesCategory =
                (currentFilter === 'all') ||
                (cardCategory === currentFilter);

            const matchesSearch =
                !currentSearch ||
                cardText.includes(currentSearch);

            if (matchesCategory && matchesSearch) {

                card.style.display = '';

                visibleCount++;

            } else {

                card.style.display = 'none';

            }

        });

        if (emptyMsg) {

            emptyMsg.style.display =
                visibleCount === 0 ? 'block' : 'none';

        }

    }

    // Category Filter Button Click Events

    filterBtns.forEach(function(btn) {

        btn.addEventListener('click', function() {

            filterBtns.forEach(b => b.classList.remove('active'));

            this.classList.add('active');

            currentFilter =
                (this.getAttribute('data-filter') || 'all').toLowerCase();

            applyFilterAndSearch();

        });

    });

    // Search Input Event

    if (searchInput) {

        searchInput.addEventListener('input', function() {

            currentSearch = this.value.trim().toLowerCase();

            applyFilterAndSearch();

        });

    }

});

</script>

<?php
require_once __DIR__ . "/includes/footer.php";
?>