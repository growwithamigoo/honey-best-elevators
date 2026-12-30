<?php
$pageTitle = 'About Us';
$pageDescription = 'Learn about Honey Best Elevators in Srinagar Colony, Vijayawada — our engineering standards, safety systems, and service coverage across Andhra Pradesh.';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="hb-page-header hb-hex-pattern">
    <div class="container position-relative">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="index.php" class="text-hb-gold text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">About Us</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">About Honey Best Elevators</h1>
        <p class="lead text-white-50 mb-0 col-lg-8">Dedicated vertical-mobility specialists rooted in Srinagar Colony, Vijayawada — combining modern engineering with dependable personal service.</p>
    </div>
</section>

<!-- Company Story -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 hb-reveal">
                <div class="position-relative">
                    <img src="assets/images/home-elevator.jpg" alt="Honey Best Elevators modern cabin craftsmanship" class="img-fluid rounded-4 shadow-lg w-100">
                    <div class="bg-hb-dark text-white p-3 p-md-4 rounded-4 shadow position-absolute bottom-0 start-0 m-3 border border-warning border-opacity-25">
                        <div class="small text-hb-gold fw-semibold text-uppercase">Vijayawada Headquarters</div>
                        <div class="fw-bold">Srinagar Colony, Vijayawada</div>
                        <a href="<?= e(SITE_PHONE_TEL) ?>" class="small text-white-50 text-decoration-none">
                            <i class="bi bi-telephone-fill text-hb-gold me-1"></i><?= e(SITE_PHONE_DISPLAY) ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 hb-reveal">
                <span class="hb-eyebrow">Who We Are</span>
                <h2 class="display-6 fw-bold mb-3">Built on Safety, Smooth Rides &amp; Honest Support</h2>
                <p class="text-muted">
                    <strong>Honey Best Elevators</strong> was founded with a straightforward goal: to give builders, apartment associations, hospitals, and homeowners in Vijayawada world-class elevators without the frustration of slow corporate call centers.
                </p>
                <p class="text-muted">
                    Operating directly out of <strong>Srinagar Colony, Vijayawada</strong>, our engineers handle every stage in-house — from shaft survey and structural guidance to installation, load certification, modernization, and 24/7 Annual Maintenance Contracts (AMC).
                </p>

                <div class="row g-3 mt-3">
                    <div class="col-sm-6">
                        <div class="p-3 bg-hb-cream rounded-3 border h-100">
                            <h6 class="fw-bold mb-1"><i class="bi bi-bullseye text-hb-gold-dark me-1"></i> Our Mission</h6>
                            <p class="small text-muted mb-0">Deliver safe, energy-efficient elevators with rapid local maintenance that keeps every lift running like new.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 bg-hb-cream rounded-3 border h-100">
                            <h6 class="fw-bold mb-1"><i class="bi bi-eye-fill text-hb-gold-dark me-1"></i> Our Vision</h6>
                            <p class="small text-muted mb-0">To be Vijayawada and Andhra Pradesh's most trusted name for residential, healthcare, and commercial vertical transport.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6-Layer Safety Architecture -->
<section class="py-5 bg-hb-cream">
    <div class="container py-lg-3">
        <div class="text-center mb-5">
            <span class="hb-eyebrow">Safety First</span>
            <h2 class="display-6 fw-bold mb-2">Standard Safety Architecture in Every Lift</h2>
            <p class="text-muted col-lg-7 mx-auto">Every elevator supplied or modernized by Honey Best Elevators adheres strictly to IS-14665 safety standards.</p>
        </div>

        <div class="row g-4">
            <?php
            $safetyFeatures = [
                ['bi-battery-charging', 'Automatic Rescue Device (ARD)', 'Automatically glides the cabin to the nearest landing and opens doors during sudden power failures.'],
                ['bi-upc-scan', 'Full-Height Infrared Curtain', 'Multi-beam door sensors instantly reopen sliding doors if a child, hand, or wheelchair enters the threshold.'],
                ['bi-speedometer2', 'Overspeed Governor & Safety Gear', 'Mechanical safety jaws lock onto guide rails immediately if cabin speed ever exceeds rated parameters.'],
                ['bi-exclamation-diamond', 'Overload Sensor & Indicator', 'Prevents departure when cabin capacity is exceeded, protecting passengers and extending motor life.'],
                ['bi-sliders2-vertical', 'Closed-Loop VVVF Drive', 'Ensures silky-smooth acceleration, precise floor leveling (±3mm), and up to 35% lower electricity consumption.'],
                ['bi-telephone-plus', 'Emergency Alarm & Intercom', 'Battery-backed cabin alarm bell, emergency LED light, and hands-free intercom connected to security desk.']
            ];
            foreach ($safetyFeatures as $sf):
            ?>
                <div class="col-md-6 col-lg-4 hb-reveal">
                    <div class="bg-white p-4 rounded-4 border h-100 shadow-sm">
                        <div class="hb-icon-box mb-3">
                            <i class="bi <?= e($sf[0]) ?>"></i>
                        </div>
                        <h5 class="fw-bold mb-2"><?= e($sf[1]) ?></h5>
                        <p class="small text-muted mb-0"><?= e($sf[2]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Service Coverage Areas -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="hb-eyebrow">Service Network</span>
                <h2 class="fw-bold mb-3">Serving Vijayawada &amp; Nearby AP Cities</h2>
                <p class="text-muted mb-4">
                    Our Srinagar Colony headquarters gives us quick road connectivity across the entire Vijayawada metropolitan belt and capital region for installations and rapid breakdown calls.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <?php
                    $areas = [
                        'Srinagar Colony', 'Benz Circle', 'MG Road', 'Patamata', 'Poranki',
                        'Kanuru', 'Auto Nagar', 'Gunadala', 'Gollapudi', 'Currency Nagar',
                        'Labbipet', 'Governorpet', 'Guntur', 'Mangalagiri', 'Amaravati', 'Tenali', 'Eluru'
                    ];
                    foreach ($areas as $area):
                    ?>
                        <span class="badge rounded-pill text-bg-light border px-3 py-2 fw-medium text-dark">
                            <i class="bi bi-geo-alt text-hb-gold-dark me-1"></i><?= e($area) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="bg-hb-dark text-white p-4 p-md-5 rounded-4">
                    <h4 class="fw-bold mb-3 text-hb-gold">Need an Engineer Visit at Your Site?</h4>
                    <p class="text-white-50 mb-4">Whether you are constructing a new G+5 apartment or retrofitting an independent villa, we offer complimentary shaft evaluation and transparent advice.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= e(SITE_PHONE_TEL) ?>" class="btn btn-hb-gold">
                            <i class="bi bi-telephone-fill me-1"></i> Call <?= e(SITE_PHONE_DISPLAY) ?>
                        </a>
                        <a href="contact.php#quote-form" class="btn btn-outline-light">
                            Schedule Inspection
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
