<?php
require_once __DIR__ . '/includes/inquiry-handler.php';
$pageTitle = 'Home — Elevators & Lift Services in Vijayawada';
$pageDescription = 'Honey Best Elevators in Srinagar Colony, Vijayawada. Passenger, Home Villa, Hospital, Capsule & Goods Lifts. New Installation, Modernization & 24/7 AMC Service. Call 9441847747.';
$formState = handle_inquiry_submission();
require_once __DIR__ . '/includes/header.php';
?>

<?php
$heroSlides = [
    [
        'image'    => 'assets/images/hero-elevator.jpg',
        'badge'    => 'Srinagar Colony, Vijayawada • Passenger Lifts',
        'title'    => 'Elevating Vijayawada with <span class="text-hb-gold">Safe, Whisper-Quiet</span> Lifts.',
        'subtitle' => 'Precision MRL & Gearless Passenger Elevators with ARD power-cut rescue, VVVF smooth drives, and 24/7 local Vijayawada support.',
        'cta_text' => 'Request Free Site Visit',
        'cta_link' => 'contact.php#quote-form',
        'alt'      => 'Luxury Passenger Elevator Lobby — Honey Best Elevators Vijayawada'
    ],
    [
        'image'    => 'assets/images/home-elevator.jpg',
        'badge'    => 'Luxury Home & Villa Elevators',
        'title'    => 'Panoramic <span class="text-hb-gold">Glass Home Lifts</span> for Modern Villas.',
        'subtitle' => 'Compact single-phase hydraulic & belt-driven home elevators with pitless retrofit options — built for independent homes across Vijayawada.',
        'cta_text' => 'Explore Home Elevators',
        'cta_link' => 'products.php#home-villa-elevators',
        'alt'      => 'Panoramic Glass Home Villa Elevator — Honey Best Elevators'
    ],
    [
        'image'    => 'assets/images/capsule-elevator.jpg',
        'badge'    => 'Architectural Capsule & Commercial Lifts',
        'title'    => 'Statement <span class="text-hb-gold">Capsule Elevators</span> for Iconic Spaces.',
        'subtitle' => 'Toughened panoramic glass cabins with champagne-gold trims and jerk-free closed-loop VVVF rides for malls, hotels, and corporate towers.',
        'cta_text' => 'View Capsule Models',
        'cta_link' => 'products.php#capsule-panoramic-elevators',
        'alt'      => 'Panoramic Glass Capsule Elevator — Honey Best Elevators'
    ],
    [
        'image'    => 'assets/images/hospital-elevator.jpg',
        'badge'    => 'IS-14665 Healthcare & Stretcher Lifts',
        'title'    => 'Precision <span class="text-hb-gold">Hospital Lifts</span> Built for Patient Care.',
        'subtitle' => 'Spacious stretcher cabins with ±3mm micro-leveling accuracy, hygienic SS-304 interiors, and priority emergency bypass for Vijayawada clinics.',
        'cta_text' => 'Explore Hospital Lifts',
        'cta_link' => 'products.php#hospital-stretcher-elevators',
        'alt'      => 'Modern Hospital Stretcher Elevator — Honey Best Elevators'
    ]
];
?>

<!-- Full-Width Hero Image Slider -->
<section class="hb-hero-slider-wrap">
    <div id="hbHeroSlider" class="carousel slide carousel-fade hb-hero-carousel" data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="hover">
        <!-- Slide Indicators -->
        <div class="carousel-indicators hb-carousel-indicators">
            <?php foreach ($heroSlides as $idx => $slide): ?>
                <button
                    type="button"
                    data-bs-target="#hbHeroSlider"
                    data-bs-slide-to="<?= $idx ?>"
                    class="<?= $idx === 0 ? 'active' : '' ?>"
                    aria-current="<?= $idx === 0 ? 'true' : 'false' ?>"
                    aria-label="Slide <?= $idx + 1 ?>"
                ></button>
            <?php endforeach; ?>
        </div>

        <!-- Slides -->
        <div class="carousel-inner">
            <?php foreach ($heroSlides as $idx => $slide): ?>
                <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?> hb-slide-item">
                    <img src="<?= e($slide['image']) ?>" class="hb-slide-img" alt="<?= e($slide['alt']) ?>">
                    <div class="hb-slide-overlay"></div>

                    <div class="hb-slide-content">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-8 col-xl-7">
                                    <span class="hb-eyebrow hb-eyebrow-dark hb-slide-anim">
                                        <i class="bi bi-geo-alt-fill"></i> <?= e($slide['badge']) ?>
                                    </span>

                                    <?php if ($idx === 0): ?>
                                        <h1 class="display-4 fw-bold text-white mb-3 lh-sm hb-slide-anim hb-slide-anim-d1">
                                            <?= $slide['title'] ?>
                                        </h1>
                                    <?php else: ?>
                                        <h2 class="display-4 fw-bold text-white mb-3 lh-sm hb-slide-anim hb-slide-anim-d1">
                                            <?= $slide['title'] ?>
                                        </h2>
                                    <?php endif; ?>

                                    <p class="lead text-white-75 mb-4 pe-lg-4 hb-slide-anim hb-slide-anim-d2">
                                        <?= e($slide['subtitle']) ?>
                                    </p>

                                    <div class="d-flex flex-wrap gap-3 mb-4 hb-slide-anim hb-slide-anim-d3">
                                        <a href="<?= e($slide['cta_link']) ?>" class="btn btn-hb-gold btn-lg px-4">
                                            <?= e($slide['cta_text']) ?> <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                        <a href="<?= e(SITE_PHONE_TEL) ?>" class="btn btn-outline-light btn-lg px-4 hb-btn-glass">
                                            <i class="bi bi-telephone-fill text-hb-gold me-2"></i><?= e(SITE_PHONE_DISPLAY) ?>
                                        </a>
                                    </div>

                                    <div class="d-flex flex-wrap gap-3 gap-md-4 pt-1 small text-white-75 hb-slide-anim hb-slide-anim-d3">
                                        <span><i class="bi bi-check-circle-fill text-hb-gold me-1"></i> ARD Power-Cut Rescue</span>
                                        <span><i class="bi bi-check-circle-fill text-hb-gold me-1"></i> IS 14665 Compliant</span>
                                        <span><i class="bi bi-check-circle-fill text-hb-gold me-1"></i> 24/7 Vijayawada AMC</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Prev / Next Controls -->
        <button class="carousel-control-prev hb-carousel-control" type="button" data-bs-target="#hbHeroSlider" data-bs-slide="prev" aria-label="Previous slide">
            <span class="hb-control-circle" aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
        </button>
        <button class="carousel-control-next hb-carousel-control" type="button" data-bs-target="#hbHeroSlider" data-bs-slide="next" aria-label="Next slide">
            <span class="hb-control-circle" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
        </button>
    </div>
</section>

<!-- Trust Metrics Strip -->
<section class="hb-stats-strip pb-4">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="hb-stat-card text-center">
                    <div class="hb-stat-num">350<span class="text-hb-gold-dark">+</span></div>
                    <div class="small text-muted fw-medium mt-1">Installations &amp; AMC Units</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="hb-stat-card text-center">
                    <div class="hb-stat-num">24<span class="text-hb-gold-dark">/7</span></div>
                    <div class="small text-muted fw-medium mt-1">Vijayawada Breakdown Helpline</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="hb-stat-card text-center">
                    <div class="hb-stat-num">100<span class="text-hb-gold-dark">%</span></div>
                    <div class="small text-muted fw-medium mt-1">IS-14665 &amp; ARD Safety Ready</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="hb-stat-card text-center">
                    <div class="hb-stat-num">&lt;60<span class="text-hb-gold-dark">m</span></div>
                    <div class="small text-muted fw-medium mt-1">Avg. Local Emergency Response</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Callback Bar -->
<section id="quick-estimate" class="py-4 bg-hb-cream border-top border-bottom">
    <div class="container">
        <div class="bg-hb-dark text-white rounded-4 p-4 shadow-sm border border-warning border-opacity-25">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-0 text-white"><i class="bi bi-lightning-charge-fill text-hb-gold me-2"></i>Get a Free Lift Estimate in Vijayawada</h5>
                    <p class="small text-white-50 mb-0">Same-day callback &amp; free shaft survey from our Srinagar Colony engineering team.</p>
                </div>
                <a href="<?= e(SITE_PHONE_TEL) ?>" class="small text-hb-gold text-decoration-none fw-semibold">
                    <i class="bi bi-telephone-fill me-1"></i>Or call <?= e(SITE_PHONE_DISPLAY) ?>
                </a>
            </div>

            <?php if ($formState['submitted'] && $formState['success']): ?>
                <div class="alert alert-success border-0 small mb-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <strong><i class="bi bi-check-circle-fill me-1"></i> Request Received!</strong>
                        Reference ID: <strong><?= e($formState['reference_id'] ?? '') ?></strong>. Our engineer will contact you shortly.
                    </div>
                    <a href="<?= e(SITE_PHONE_TEL) ?>" class="btn btn-sm btn-success">Call <?= e(SITE_PHONE_RAW) ?></a>
                </div>
            <?php else: ?>
                <?php if (!empty($formState['errors'])): ?>
                    <div class="alert alert-danger py-2 px-3 small mb-3">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($formState['errors'] as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="index.php#quick-estimate" class="needs-validation" novalidate>
                    <input type="hidden" name="hb_inquiry_form" value="1">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                    <input type="text" name="website_url" class="d-none" tabindex="-1" autocomplete="off">
                    <input type="hidden" name="service_type" value="Quick Quote / Site Inspection">

                    <div class="row g-2 align-items-end">
                        <div class="col-md-6 col-lg-2">
                            <label class="form-label small text-white-50 mb-1" for="heroName">Your Name *</label>
                            <input type="text" id="heroName" name="name" class="form-control form-control-sm py-2" placeholder="Full name" value="<?= e($formState['old']['name']) ?>" required>
                        </div>
                        <div class="col-md-6 col-lg-2">
                            <label class="form-label small text-white-50 mb-1" for="heroPhone">Mobile Number *</label>
                            <input type="tel" id="heroPhone" name="phone" class="form-control form-control-sm py-2" placeholder="10-digit mobile" value="<?= e($formState['old']['phone']) ?>" required>
                        </div>
                        <div class="col-md-6 col-lg-2">
                            <label class="form-label small text-white-50 mb-1" for="heroLocation">Area / Locality *</label>
                            <input type="text" id="heroLocation" name="location" class="form-control form-control-sm py-2" placeholder="e.g. Srinagar Colony" value="<?= e($formState['old']['location']) ?>" required>
                        </div>
                        <div class="col-md-6 col-lg-2">
                            <label class="form-label small text-white-50 mb-1" for="heroType">Elevator Type</label>
                            <select id="heroType" name="elevator_type" class="form-select form-select-sm py-2">
                                <?php foreach ($PRODUCTS as $prod): ?>
                                    <option value="<?= e($prod['name']) ?>" <?= $formState['old']['elevator_type'] === $prod['name'] ? 'selected' : '' ?>>
                                        <?= e($prod['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-2">
                            <label class="form-label small text-white-50 mb-1" for="heroFloors">Floors</label>
                            <select id="heroFloors" name="floors" class="form-select form-select-sm py-2">
                                <option value="G+1 to G+2">G+1 to G+2</option>
                                <option value="G+3 to G+5" selected>G+3 to G+5</option>
                                <option value="G+6 to G+10">G+6 to G+10</option>
                                <option value="Existing Lift AMC / Upgrade">AMC / Upgrade</option>
                            </select>
                        </div>
                        <div class="col-md-6 col-lg-2">
                            <button type="submit" class="btn btn-hb-gold btn-sm w-100 py-2">
                                <i class="bi bi-send-fill me-1"></i> Get Quote
                            </button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Featured Elevator Solutions -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="row align-items-end mb-4 g-3">
            <div class="col-lg-8">
                <span class="hb-eyebrow">Our Elevator Range</span>
                <h2 class="display-6 fw-bold mb-2">Engineered for Every Building Type</h2>
                <p class="text-muted mb-0">From space-saving single-phase home villas to heavy-duty hospital and commercial towers in Vijayawada.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="products.php" class="btn btn-outline-hb-gold">
                    Explore All 6 Models <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach (array_slice($PRODUCTS, 0, 4) as $product): ?>
                <div class="col-md-6 col-lg-3 hb-reveal">
                    <div class="hb-card d-flex flex-column">
                        <div class="hb-card-img-wrap">
                            <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?> — Honey Best Elevators Vijayawada" loading="lazy">
                            <span class="hb-badge-tag"><?= e($product['tag']) ?></span>
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="small text-hb-gold-dark fw-semibold mb-1"><?= e($product['category']) ?></div>
                            <h5 class="fw-bold mb-2"><?= e($product['name']) ?></h5>
                            <p class="small text-muted mb-3 flex-grow-1"><?= e($product['summary']) ?></p>
                            <div class="small border-top pt-2 mb-3 text-dark">
                                <i class="bi bi-people-fill text-hb-gold-dark me-1"></i> <?= e($product['capacity']) ?>
                            </div>
                            <a href="products.php#<?= e($product['id']) ?>" class="btn btn-sm btn-hb-dark w-100">
                                View Specifications <i class="bi bi-chevron-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Honey Best Elevators -->
<section class="py-5 bg-hb-cream">
    <div class="container py-lg-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 hb-reveal">
                <span class="hb-eyebrow">Why Honey Best Elevators</span>
                <h2 class="display-6 fw-bold mb-3">Local Reliability Meets Modern Lift Engineering</h2>
                <p class="text-muted mb-4">
                    Choosing an elevator is a 20-year commitment. Based right in <strong>Srinagar Colony, Vijayawada</strong>, we pair precision German-grade VVVF drive components with responsive local technicians who know your building personally.
                </p>
                <div class="p-4 bg-white rounded-4 border shadow-sm">
                    <div class="d-flex align-items-center gap-3">
                        <div class="hb-icon-box">
                            <i class="bi bi-headset"></i>
                        </div>
                        <div>
                            <div class="small text-muted">Direct Technical &amp; Sales Desk</div>
                            <a href="<?= e(SITE_PHONE_TEL) ?>" class="fs-4 fw-bold text-dark text-decoration-none"><?= e(SITE_PHONE_DISPLAY) ?></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="row g-3">
                    <?php foreach ($SERVICES as $svc): ?>
                        <div class="col-md-6 hb-reveal">
                            <div class="bg-white p-4 rounded-4 border h-100 shadow-sm">
                                <div class="hb-icon-box mb-3">
                                    <i class="bi <?= e($svc['icon']) ?>"></i>
                                </div>
                                <h5 class="fw-bold mb-2"><?= e($svc['title']) ?></h5>
                                <p class="small text-muted mb-0"><?= e($svc['short']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4-Step Installation Process -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="hb-eyebrow">How We Work</span>
            <h2 class="display-6 fw-bold mb-2">Smooth 4-Step Delivery Process</h2>
            <p class="text-muted">Transparent timelines, clear civil drawings, and zero hidden surprises from shaft survey to handover.</p>
        </div>

        <div class="row g-4">
            <?php
            $steps = [
                ['01', 'Free Site Survey', 'Our Vijayawada engineer inspects your shaft dimensions, pit depth, overhead clearance, and power supply.'],
                ['02', 'Custom Proposal & CAD', 'Receive an itemized quote with cabin finishes, VVVF specs, ARD backup details, and civil drawings.'],
                ['03', 'Precision Erection', 'Certified technicians execute rail alignment, drive mounting, cabin assembly, and door commissioning.'],
                ['04', 'Load Test & AMC Care', 'Full safety testing, handover training, warranty activation, and scheduled monthly preventive care.']
            ];
            foreach ($steps as $st):
            ?>
                <div class="col-md-6 col-lg-3 hb-reveal">
                    <div class="p-4 border rounded-4 h-100 bg-white shadow-sm">
                        <div class="hb-step-num mb-3"><?= e($st[0]) ?></div>
                        <h5 class="fw-bold mb-2"><?= e($st[1]) ?></h5>
                        <p class="small text-muted mb-0"><?= e($st[2]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5 bg-hb-dark text-white hb-hex-pattern">
    <div class="container py-lg-3 position-relative">
        <div class="text-center mb-5">
            <span class="hb-eyebrow hb-eyebrow-dark">Client Trust</span>
            <h2 class="display-6 fw-bold text-white mb-2">Trusted Across Vijayawada Neighborhoods</h2>
            <p class="text-white-50">Real feedback from apartment associations, clinics, and homeowners we serve.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($TESTIMONIALS as $t): ?>
                <div class="col-lg-4 hb-reveal">
                    <div class="p-4 rounded-4 h-100 d-flex flex-column" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(245,196,81,0.2);">
                        <div class="text-hb-gold mb-3">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <p class="text-white-50 flex-grow-1 mb-4">“<?= e($t['quote']) ?>”</p>
                        <div class="border-top border-secondary border-opacity-25 pt-3">
                            <div class="fw-bold text-white"><?= e($t['name']) ?></div>
                            <div class="small text-hb-gold"><?= e($t['role']) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Bottom Call-To-Action Banner -->
<section class="py-5">
    <div class="container">
        <div class="hb-cta-banner p-4 p-md-5 text-white">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="hb-eyebrow hb-eyebrow-dark mb-2">Planning a New Lift or AMC Renewal?</span>
                    <h2 class="fw-bold mb-2">Speak Directly with Honey Best Elevators, Srinagar Colony</h2>
                    <p class="text-white-50 mb-0">Get honest engineering guidance, transparent pricing, and fast installation across Vijayawada &amp; Andhra Pradesh.</p>
                </div>
                <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                    <a href="<?= e(SITE_PHONE_TEL) ?>" class="btn btn-hb-gold btn-lg">
                        <i class="bi bi-telephone-fill me-1"></i> <?= e(SITE_PHONE_RAW) ?>
                    </a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
