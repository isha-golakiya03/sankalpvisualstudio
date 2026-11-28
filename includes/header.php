<?php
// Determine current active page for navbar highlight
$current_page = basename($_SERVER['PHP_SELF'] ?? '');
$more_pages   = ['compare.php', 'solutions.php', 'process.php', 'studio.php', 'testimonials.php'];
$is_more_active = in_array($current_page, $more_pages);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . " | Sankalp Visual Studio" : "Sankalp Visual Studio | Professional Video Editing in Surat"; ?></title>
    <meta name="description" content="Sankalp Visual Studio - Top rated video editing in Surat. Viral Instagram reels, AI ad creation, YouTube video editing, and cinema post-production at B-311, Pragati IT Park, Above Croma, VIP Circle, Mota Varachha, Surat, Gujarat 394105.">
    
    <!-- Instant Theme Detection Script (Prevents White Flash) -->
    <script>
        (function() {
            var savedTheme = localStorage.getItem('svs_theme') || 'dark';
            if (savedTheme === 'light') {
                document.documentElement.classList.add('theme-light');
            }
        })();
    </script>

    <!-- Favicon using exact studio logo -->
    <link rel="icon" type="image/png" href="assets\videos\logo.png">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom Theme CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo @filemtime(__DIR__ . '/../assets/css/style.css') ?: '2'; ?>">
</head>
<body class="theme-dark">

<!-- Soft White Cursor Following Spotlight (Ambient Illuminator) -->
<div class="cursor-glow-spotlight" id="cursorGlowSpotlight" aria-hidden="true"></div>

<!-- Responsive Off-canvas Sidebar Navigation Drawer -->
<?php require_once __DIR__ . '/sidebar.php'; ?>

<!-- ================= EXACT FLOATING PILL NAVBAR (MATCHING SCREENSHOT) ================= -->
<header class="nav-pill-wrapper">
    <nav class="floating-pill-nav" id="mainPillNav">
        <!-- Exact Logo & Brand Name -->
        <a href="index.php" class="brand-pill text-decoration-none">
            <img src="assets\images\uploads\logo.png" alt="Sankalp Visual Studio" class="brand-circle-logo">
            <span class="brand-pill-name">Sankalp Visual Studio</span>
        </a>

        <!-- Mobile Menu Toggle Button -->
        <button class="mobile-nav-toggle" id="mobileMenuBtn" aria-label="Toggle navigation">
            <i class="bi bi-list"></i>
        </button>

        <!-- Main Navigation Page Links (Matching Screenshot Exactly) -->
        <ul class="pill-nav-links" id="navLinksList">
            <li class="pill-nav-item">
                <a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
            </li>
            <li class="pill-nav-item">
                <a href="about.php" class="<?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About</a>
            </li>
            <li class="pill-nav-item">
                <a href="services.php" class="<?php echo ($current_page == 'services.php') ? 'active' : ''; ?>">Services</a>
            </li>
            <li class="pill-nav-item">
                <a href="portfolio.php" class="<?php echo ($current_page == 'portfolio.php') ? 'active' : ''; ?>">Portfolio</a>
            </li>
            <li class="pill-nav-item">
                <a href="pricing.php" class="<?php echo ($current_page == 'pricing.php') ? 'active' : ''; ?>">Pricing</a>
            </li>
            <li class="pill-nav-item">
                <a href="contact.php" class="<?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a>
            </li>

            <!-- More Dropdown Pill (Matching Screenshot Exactly) -->
            <li class="pill-nav-item dropdown-pill-item">
                <a href="javascript:void(0)" class="dropdown-pill-toggle <?php echo $is_more_active ? 'active' : ''; ?>" id="navMoreBtn" role="button" aria-expanded="false">
                    <span>More</span>
                    <i class="bi bi-chevron-down" style="font-size: 11px;"></i>
                </a>
                <div class="dropdown-pill-menu" id="navMoreDropdown">
                    <a href="compare.php" class="<?php echo ($current_page == 'compare.php') ? 'active' : ''; ?>">
                        <i class="bi bi-arrow-left-right me-1 text-warning"></i> Compare
                    </a>
                    <a href="solutions.php" class="<?php echo ($current_page == 'solutions.php') ? 'active' : ''; ?>">
                        <i class="bi bi-lightbulb me-1 text-warning"></i> Solutions
                    </a>
                    <a href="process.php" class="<?php echo ($current_page == 'process.php') ? 'active' : ''; ?>">
                        <i class="bi bi-diagram-3 me-1 text-warning"></i> Process
                    </a>
                    <a href="studio.php" class="<?php echo ($current_page == 'studio.php') ? 'active' : ''; ?>">
                        <i class="bi bi-cpu me-1 text-warning"></i> Studio
                    </a>
                    <a href="testimonials.php" class="<?php echo ($current_page == 'testimonials.php') ? 'active' : ''; ?>">
                        <i class="bi bi-star me-1 text-warning"></i> Reviews
                    </a>
                </div>
            </li>
        </ul>

        <!-- Right Side: Theme Toggle (Matching Screenshot) + Gold CTA Button + Quick Sidebar Grid Trigger -->
        <div class="pill-nav-actions d-flex align-items-center gap-2">
            <button class="nav-theme-toggle-btn" id="navThemeToggleBtn" aria-label="Toggle Night Mode or White Theme" title="Toggle Night Mode / White Theme">
                <i class="bi bi-brightness-high" id="navThemeIcon"></i>
            </button>
            <a href="#letsCreateModal" data-bs-toggle="modal" data-bs-target="#letsCreateModal" class="btn-lets-create text-decoration-none" role="button" aria-label="Open Video Editing Project Form">
                <span>Let's Create &rarr;</span>
            </a>
            <button class="btn-sidebar-toggle" id="svsSidebarToggleBtn" aria-label="Open Navigation Sidebar" title="Quick Navigation & Portals">
                <i class="bi bi-grid-3x3-gap-fill"></i>
            </button>
        </div>
    </nav>
</header>
