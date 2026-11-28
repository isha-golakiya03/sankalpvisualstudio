<?php
/**
 * Responsive Sidebar Navigation Drawer
 * Sankalp Visual Studio
 * Seamlessly integrates without altering header/footer layout.
 */
$sidebar_current_page = basename($_SERVER['PHP_SELF'] ?? '');

// Fetch employee session & workload if logged in
$emp_logged_in        = is_employee_authenticated();
$emp_active_tasks     = 0;
$emp_active_projects  = 0;
$emp_name             = $_SESSION['employee_name'] ?? 'Staff Member';
$emp_role             = $_SESSION['employee_role'] ?? 'Video Editor';
$emp_code             = $_SESSION['employee_code'] ?? 'STAFF';

if ($emp_logged_in && isset($conn) && $conn instanceof mysqli) {
    $current_eid = (int)($_SESSION['employee_id'] ?? 0);
    if ($current_eid > 0) {
        $rt = @mysqli_query($conn, "SELECT COUNT(*) as c FROM tasks WHERE employee_id = $current_eid AND status != 'Completed'");
        if ($rt) { $row = mysqli_fetch_assoc($rt); $emp_active_tasks = (int)$row['c']; }
        
        $rp = @mysqli_query($conn, "SELECT COUNT(*) as c FROM projects WHERE assigned_employee_id = $current_eid AND status != 'Completed'");
        if ($rp) { $row = mysqli_fetch_assoc($rp); $emp_active_projects = (int)$row['c']; }
    }
}
?>
<!-- ================= SANKALP RESPONSIVE OFF-CANVAS SIDEBAR ================= -->
<div class="svs-sidebar-overlay" id="svsSidebarOverlay"></div>
<aside class="svs-sidebar" id="svsSidebar" aria-label="Quick Navigation Sidebar">
    <div class="svs-sidebar-header">
        <a href="index.php" class="svs-sidebar-brand text-decoration-none">
            <img src="assets/images/logo.png" alt="Sankalp Visual Studio" class="svs-sidebar-logo">
            <div class="svs-sidebar-brand-text">
                <span class="svs-sidebar-title">SANKALP VISUAL STUDIO</span>
                <span class="svs-sidebar-sub">Surat, Gujarat • Post-Production</span>
            </div>
        </a>
        <button class="svs-sidebar-close" id="svsSidebarCloseBtn" aria-label="Close Sidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Theme Switcher Segment in Sidebar (Night Mode / White Theme) -->
    <div class="svs-sidebar-theme-switch px-3 py-2 mt-3 mx-3 rounded-3" style="background: rgba(6,37,50,0.6); border: 1px solid rgba(247,185,20,0.3);">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="small fw-bold text-secondary" style="font-size:10.5px; letter-spacing:0.06em;">THEME / DISPLAY MODE</span>
            <span class="badge bg-dark text-warning border border-secondary" id="activeThemeBadge" style="font-size:10px;">Night Mode</span>
        </div>
        <div class="btn-group w-100 btn-group-sm">
            <button type="button" class="btn btn-sm btn-dark active text-warning" id="sidebarBtnDark" onclick="setAppTheme('dark')" style="font-size:12px; font-weight:600;">
                <i class="bi bi-moon-stars-fill me-1"></i> Night Mode
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary text-light" id="sidebarBtnLight" onclick="setAppTheme('light')" style="font-size:12px; font-weight:600;">
                <i class="bi bi-sun-fill me-1 text-warning"></i> White Theme
            </button>
        </div>
    </div>

    <!-- Quick Management Portals -->
    <div class="svs-sidebar-portals">
        <span class="svs-sidebar-section-label">TEAM & CLIENT ACCESS</span>
        <div class="svs-portals-grid">
            <a href="admin/<?php echo is_admin_authenticated() ? 'dashboard.php' : 'login.php'; ?>" class="svs-portal-pill portal-admin text-decoration-none">
                <i class="bi bi-shield-lock-fill text-warning"></i>
                <div>
                    <strong class="d-block text-white">Admin Console</strong>
                    <small class="text-secondary"><?php echo is_admin_authenticated() ? 'Dashboard Active' : 'Secure Login'; ?></small>
                </div>
            </a>
            <a href="employee/<?php echo $emp_logged_in ? 'dashboard.php' : 'login.php'; ?>" class="svs-portal-pill portal-employee text-decoration-none">
                <i class="bi bi-person-badge-fill text-info"></i>
                <div>
                    <strong class="d-block text-white">Employee Portal</strong>
                    <small class="text-secondary"><?php echo $emp_logged_in ? 'Workspace Active' : 'Staff Login'; ?></small>
                </div>
            </a>
        </div>
    </div>

    <!-- Navigation Links -->
    <div class="svs-sidebar-body">
        <span class="svs-sidebar-section-label">WEBSITE PAGES</span>
        <ul class="svs-sidebar-nav">
            <li>
                <a href="index.php" class="<?php echo ($sidebar_current_page == 'index.php') ? 'active' : ''; ?>">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Home</span>
                </a>
            </li>
            <li>
                <a href="about.php" class="<?php echo ($sidebar_current_page == 'about.php') ? 'active' : ''; ?>">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>About Us</span>
                </a>
            </li>
            <li>
                <a href="services.php" class="<?php echo ($sidebar_current_page == 'services.php') ? 'active' : ''; ?>">
                    <i class="bi bi-film"></i>
                    <span>Services & Solutions</span>
                </a>
            </li>
            <li>
                <a href="portfolio.php" class="<?php echo ($sidebar_current_page == 'portfolio.php') ? 'active' : ''; ?>">
                    <i class="bi bi-collection-play-fill"></i>
                    <span>Portfolio Projects</span>
                </a>
            </li>
            <li>
                <a href="pricing.php" class="<?php echo ($sidebar_current_page == 'pricing.php') ? 'active' : ''; ?>">
                    <i class="bi bi-tags-fill"></i>
                    <span>Pricing & Retainers</span>
                </a>
            </li>
            <li>
                <a href="contact.php" class="<?php echo ($sidebar_current_page == 'contact.php') ? 'active' : ''; ?>">
                    <i class="bi bi-envelope-fill"></i>
                    <span>Contact Us</span>
                </a>
            </li>
            <li>
                <a href="process.php" class="<?php echo ($sidebar_current_page == 'process.php') ? 'active' : ''; ?>">
                    <i class="bi bi-diagram-3-fill"></i>
                    <span>Our Work Process</span>
                </a>
            </li>
            <li>
                <a href="testimonials.php" class="<?php echo ($sidebar_current_page == 'testimonials.php') ? 'active' : ''; ?>">
                    <i class="bi bi-star-fill text-warning"></i>
                    <span>Client Reviews & Ratings</span>
                </a>
            </li>
            <li>
                <a href="compare.php" class="<?php echo ($sidebar_current_page == 'compare.php') ? 'active' : ''; ?>">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Why Choose Us (Compare)</span>
                </a>
            </li>
            <li>
                <a href="solutions.php" class="<?php echo ($sidebar_current_page == 'solutions.php') ? 'active' : ''; ?>">
                    <i class="bi bi-lightbulb-fill"></i>
                    <span>Industry Solutions</span>
                </a>
            </li>

            <!-- STUDIO & HARDWARE REMOVED AND REPLACED WITH EMPLOYEE LOGIN & WORK/ROLE SHOWCASE -->
            <li class="sidebar-employee-slot mt-2">
                <?php if ($emp_logged_in): ?>
                    <!-- When Employee IS Logged In: Displays Staff Name, Role, Work/Tasks, and Dashboard Button -->
                    <div class="sidebar-emp-logged-box p-3 rounded-3" style="background: linear-gradient(135deg, rgba(6,37,50,0.95) 0%, rgba(2,20,28,0.98) 100%); border: 1px solid rgba(247,185,20,0.4);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success" style="font-size:10px;"><i class="bi bi-circle-fill me-1" style="font-size:7px;"></i> Logged In</span>
                            <span class="badge bg-dark border border-warning text-warning" style="font-size:10.5px;"><?php echo e($emp_code); ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="sidebar-emp-avatar" style="width:36px; height:36px; border-radius:50%; background:var(--gold); color:#02141c; font-weight:bold; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <?php echo strtoupper(substr($emp_name, 0, 1)); ?>
                            </div>
                            <div style="overflow:hidden;">
                                <strong class="text-white d-block text-truncate" style="font-size:13px;"><?php echo e($emp_name); ?></strong>
                                <span class="text-warning d-block text-truncate small fw-bold" style="font-size:11px;"><?php echo e($emp_role); ?></span>
                            </div>
                        </div>
                        <div class="p-2 rounded-2 mb-2" style="background:rgba(2,20,28,0.7); border:1px solid rgba(255,255,255,0.06); font-size:11.5px;">
                            <div class="d-flex justify-content-between text-secondary">
                                <span><i class="bi bi-briefcase-fill text-info me-1"></i> Current Work:</span>
                                <strong class="text-white"><?php echo $emp_active_tasks; ?> Tasks • <?php echo $emp_active_projects; ?> Projects</strong>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="employee/dashboard.php" class="btn btn-sm btn-primary-orange flex-fill py-1 text-center text-decoration-none" style="font-size:11.5px;">
                                <span>View My Work & Tasks →</span>
                            </a>
                            <a href="employee/logout.php" class="btn btn-sm btn-outline-danger py-1 px-2" style="font-size:11.5px;" title="Logout">
                                <i class="bi bi-power"></i>
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- When NOT Logged In: Direct Employee Login Option -->
                    <a href="employee/login.php" class="sidebar-emp-login-btn text-decoration-none d-flex align-items-center justify-content-between p-2 px-3 rounded-3" style="background: rgba(6,37,50,0.8); border: 1px solid rgba(247,185,20,0.3); transition: all 0.3s ease;">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px; height:32px; border-radius:50%; background:rgba(247,185,20,0.15); color:var(--gold); display:flex; align-items:center; justify-content:center; font-size:16px;">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                            <div>
                                <strong class="text-white d-block" style="font-size:13px;">Employee Login</strong>
                                <small class="text-secondary d-block" style="font-size:10.5px;">Staff Portal • View assigned work & role</small>
                            </div>
                        </div>
                        <i class="bi bi-arrow-right text-warning fs-6"></i>
                    </a>
                <?php endif; ?>
            </li>
        </ul>

        <!-- Direct CTA Buttons -->
        <div class="svs-sidebar-cta mt-3">
            <a href="#letsCreateModal" data-bs-toggle="modal" data-bs-target="#letsCreateModal" class="btn-primary-orange w-100 text-center text-decoration-none py-2 mb-2 d-block" role="button">
                <span>Let's Create →</span>
            </a>
            <a href="testimonials.php#review-submission-box" class="btn btn-sm btn-outline-warning w-100 text-center py-2 d-block">
                <i class="bi bi-pencil-square me-1"></i> Submit a Review
            </a>
        </div>

        <!-- Studio Surat Contact Card -->
        <div class="svs-sidebar-contact mt-4">
            <div class="svs-sidebar-contact-header">
                <i class="bi bi-geo-alt-fill text-warning"></i>
                <span>Surat Studio HQ</span>
            </div>
            <p class="small text-secondary mb-2">
                B-311, Pragati IT Park, Above Croma, VIP Circle, Mota Varachha, Surat, Gujarat 394105
            </p>
            <div class="d-flex flex-column gap-2">
                <a href="tel:8200515412" class="text-white text-decoration-none small fw-bold">
                    <i class="bi bi-telephone-fill text-warning me-1"></i> Sankalp Studio: 82005 15412
                </a>
                <a href="https://wa.me/918200515412?text=Hello%20Sankalp%20Visual%20Studio" target="_blank" class="btn btn-sm btn-outline-success fw-bold text-center py-1">
                    <i class="bi bi-whatsapp me-1"></i> WhatsApp Studio (+91 82005 15412)
                </a>
            </div>
        </div>
    </div>
</aside>
