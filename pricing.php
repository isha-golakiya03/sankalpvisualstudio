<?php
$page_title = "Pricing Packages & Retainers | Sankalp Visual Studio";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/header.php";

// Fetch pricing plans from database
$plans = [];
if (isset($conn) && $conn instanceof mysqli) {
    $res = @mysqli_query($conn, "SELECT * FROM pricing_plans ORDER BY display_order ASC, id ASC");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $plans[] = $row;
        }
    }
}

if (empty($plans)) {
    $plans = [
        [
            'id' => 1,
            'name' => 'Basic',
            'price' => '₹999',
            'billing_period' => '/ project',
            'description' => 'For small creators & individuals',
            'features' => 'Basic Editing & Trimming||Up to 5 Minutes||1 Revision||Delivery in 2 Days||1080p Full HD Export',
            'is_featured' => 0,
            'badge_text' => null
        ],
        [
            'id' => 2,
            'name' => 'Standard',
            'price' => 'Custom Quote',
            'billing_period' => '/ project',
            'description' => 'For growing creators & brands requiring retention-first edits',
            'features' => 'Advanced Editing & Pacing||Up to 15 Minutes||3 Revisions||Motion Graphics (Basic)||Delivery in 3 Days||Multi-Ratio Export',
            'is_featured' => 1,
            'badge_text' => 'MOST POPULAR'
        ],
        [
            'id' => 3,
            'name' => 'Premium',
            'price' => '₹3,999',
            'billing_period' => '/ project',
            'description' => 'For established brands & cinematic storytelling',
            'features' => 'Cinematic Editing||Up to 30 Minutes||Flexible Revisions||Motion Graphics (Advanced)||Color Grading & Sound Design||Priority Delivery in 5 Days',
            'is_featured' => 0,
            'badge_text' => null
        ]
    ];
}
?>

<!-- ================= PAGE HERO ================= -->
<section class="multi-page-hero">
    <div class="container">
        <div class="eyebrow-tag">
            <span class="yellow-dot"></span>
            <span>TRANSPARENT &amp; PREDICTABLE INVESTMENT</span>
        </div>
        <h1 class="fw-bold">
            Simple, High-ROI <span style="color:var(--gold);">Pricing Packages</span>
        </h1>
        <p>
            No hidden fees, no hourly surprises. Choose a transparent video package crafted for growing influencers, local stores, and scaling brands in Surat.
        </p>
    </div>
</section>

<!-- ================= PRICING CARDS ================= -->
<section class="section-padding pricing-section-grid">
    <div class="container">
        <div class="row g-4 pt-3 align-items-stretch justify-content-center">
            <?php
            $fallback_icons = ['bi-film', 'bi-star', 'bi-layers'];
            foreach ($plans as $idx => $plan):
                $is_rec = (!empty($plan['is_featured']) && $plan['is_featured'] == 1);
                $features_arr = !empty($plan['features']) ? explode('||', $plan['features']) : [];
                $lower_name = strtolower($plan['name'] ?? '');
                if (strpos($lower_name, 'basic') !== false || strpos($lower_name, 'starter') !== false) {
                    $icon_class = 'bi-film';
                } elseif (strpos($lower_name, 'standard') !== false || $is_rec) {
                    $icon_class = 'bi-star';
                } elseif (strpos($lower_name, 'premium') !== false || strpos($lower_name, 'enterprise') !== false) {
                    $icon_class = 'bi-layers';
                } else {
                    $icon_class = $fallback_icons[$idx % count($fallback_icons)];
                }
                $price_str = trim($plan['price'] ?? '');
                $is_numeric_price = (bool) preg_match('/^[₹$€£]?\s*\d/u', $price_str);
            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="pricing-card <?php echo $is_rec ? 'pricing-card-featured' : ''; ?>">
                        <?php if (!empty($plan['badge_text'])): ?>
                            <div class="pricing-popular-badge"><?php echo htmlspecialchars($plan['badge_text']); ?></div>
                        <?php endif; ?>

                        <div class="pricing-icon-box" aria-hidden="true">
                            <i class="bi <?php echo $icon_class; ?>"></i>
                        </div>

                        <h3 class="pricing-plan-title">
                            <?php echo htmlspecialchars($plan['name']); ?>
                        </h3>
                        <p class="pricing-plan-desc">
                            <?php echo htmlspecialchars($plan['description'] ?? ''); ?>
                        </p>

                        <div class="pricing-price-row">
                            <span class="pricing-price-amount <?php echo $is_numeric_price ? '' : 'is-text-price'; ?>">
                                <?php echo htmlspecialchars($price_str); ?>
                            </span>
                            <span class="pricing-price-period">
                                <?php echo htmlspecialchars($plan['billing_period'] ?? '/ project'); ?>
                            </span>
                        </div>

                        <ul class="pricing-feature-list">
                            <?php foreach ($features_arr as $feat): ?>
                                <li>
                                    <i class="bi bi-check-circle-fill pricing-check-icon" aria-hidden="true"></i>
                                    <span><?php echo htmlspecialchars(trim($feat)); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <a href="contact.php?plan=<?php echo urlencode($plan['name']); ?>" class="btn-pricing-cta">
                            Get Started
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= FEATURE COMPARISON TABLE ================= -->
<section class="section-padding bg-charcoal" style="border-top:1px solid rgba(255,255,255,0.06); border-bottom:1px solid rgba(255,255,255,0.06);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-2">Detailed Package <span style="color:var(--gold);">Comparison</span></h2>
            <p class="text-secondary">Compare features side-by-side to find the right fit for your channels.</p>
        </div>

        <div class="table-responsive">
            <table class="table admin-table table-bordered border-secondary text-white">
                <thead>
                    <tr>
                        <th style="width: 40%;">Feature Deliverable</th>
                        <th class="text-center" style="width: 20%;">Basic (₹999)</th>
                        <th class="text-center fw-bold" style="width: 20%; color:var(--gold);">Standard (Custom Quote)</th>
                        <th class="text-center" style="width: 20%;">Premium (₹3,999)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Video Duration</td>
                        <td class="text-center">Up to 5 Minutes</td>
                        <td class="text-center fw-bold" style="color:var(--gold);">Up to 15 Minutes</td>
                        <td class="text-center">Up to 30 Minutes</td>
                    </tr>
                    <tr>
                        <td>Revisions</td>
                        <td class="text-center">1 Revision</td>
                        <td class="text-center fw-bold" style="color:var(--gold);">3 Revisions</td>
                        <td class="text-center">Flexible Revisions</td>
                    </tr>
                    <tr>
                        <td>Editing Style</td>
                        <td class="text-center">Basic Trimming</td>
                        <td class="text-center fw-bold" style="color:var(--gold);">Advanced Pacing</td>
                        <td class="text-center">Cinematic Storytelling</td>
                    </tr>
                    <tr>
                        <td>Motion Graphics</td>
                        <td class="text-center text-muted">—</td>
                        <td class="text-center fw-bold" style="color:var(--gold);">Basic Motion Graphics</td>
                        <td class="text-center">Advanced Motion Graphics</td>
                    </tr>
                    <tr>
                        <td>Color Grading &amp; Sound</td>
                        <td class="text-center">Basic Pass</td>
                        <td class="text-center fw-bold" style="color:var(--gold);">Sound Effects Sync</td>
                        <td class="text-center">Cinema Color &amp; Sound Design</td>
                    </tr>
                    <tr>
                        <td>Turnaround Speed</td>
                        <td class="text-center">2 Days</td>
                        <td class="text-center fw-bold" style="color:var(--gold);">3 Days</td>
                        <td class="text-center">Priority 5 Days</td>
                    </tr>
                    <tr>
                        <td>Export Resolution</td>
                        <td class="text-center">1080p Full HD</td>
                        <td class="text-center fw-bold" style="color:var(--gold);">Multi-Ratio Export</td>
                        <td class="text-center">4K Master Export</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- ================= BOTTOM CONTACT CTA ================= -->
<section class="section-padding text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">Have a Custom Project or One-Time Video Need?</h2>
        <p class="text-secondary mx-auto mb-4" style="max-width: 500px;">
            We also do commercial ad shoots, podcast launches, and wedding teaser master edits in Surat.
        </p>
        <a href="contact.php" class="btn-primary-orange btn-lg text-decoration-none">
            <span>Talk With Our Team</span>
            <i class="bi bi-chat-dots"></i>
        </a>
    </div>
</section>

<?php
require_once __DIR__ . "/includes/footer.php";
?>
