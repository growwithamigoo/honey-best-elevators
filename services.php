<?php
$pageTitle = 'Services & AMC Plans';
$pageDescription = 'New Elevator Installation, Annual Maintenance Contracts (AMC), Lift Modernization & 24/7 Emergency Repair in Srinagar Colony, Vijayawada. Call 9441847747.';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="hb-page-header hb-hex-pattern">
    <div class="container position-relative">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="index.php" class="text-hb-gold text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">Services &amp; AMC</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Elevator Services, Modernization &amp; AMC</h1>
        <p class="lead text-white-50 mb-0 col-lg-8">Complete lifecycle care for every lift brand across Vijayawada — from brand-new erection to 24/7 emergency passenger rescue.</p>
    </div>
</section>

<!-- Core Services Detailed Grid -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="row g-4">
            <?php foreach ($SERVICES as $svc): ?>
                <div class="col-md-6 hb-reveal">
                    <div class="hb-card p-4 p-lg-5">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="hb-icon-box">
                                <i class="bi <?= e($svc['icon']) ?>"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-1"><?= e($svc['title']) ?></h4>
                                <p class="text-muted small mb-0"><?= e($svc['short']) ?></p>
                            </div>
                        </div>
                        <ul class="list-unstyled small mb-4 pt-3 border-top">
                            <?php foreach ($svc['points'] as $pt): ?>
                                <li class="mb-2 d-flex gap-2">
                                    <i class="bi bi-check2-circle text-hb-gold-dark fs-6"></i>
                                    <span><?= e($pt) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="contact.php?service=<?= urlencode($svc['title']) ?>#quote-form" class="btn btn-sm btn-outline-hb-gold">
                            Inquire About <?= e($svc['title']) ?> <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- AMC Comparison Plans -->
<section id="amc-plans" class="py-5 bg-hb-cream">
    <div class="container py-lg-3">
        <div class="text-center mb-5">
            <span class="hb-eyebrow">Annual Maintenance Contracts</span>
            <h2 class="display-6 fw-bold mb-2">Flexible AMC Plans for Vijayawada Buildings</h2>
            <p class="text-muted col-lg-7 mx-auto">Keep your residents and visitors safe with scheduled monthly inspections and rapid local breakdown response.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Non-Comprehensive AMC -->
            <div class="col-lg-5 hb-reveal">
                <div class="bg-white rounded-4 border p-4 p-lg-5 h-100 d-flex flex-column shadow-sm">
                    <span class="badge bg-secondary-subtle text-dark align-self-start mb-3 px-3 py-2 rounded-pill">Essential Care</span>
                    <h3 class="fw-bold mb-2">Non-Comprehensive AMC</h3>
                    <p class="small text-muted mb-4">Ideal for newer elevators or small residential buildings wanting dependable monthly servicing while paying only for spares if needed.</p>
                    <ul class="list-unstyled small mb-4 flex-grow-1">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-hb-gold-dark me-2"></i>12 Scheduled Monthly Preventive Visits / Year</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-hb-gold-dark me-2"></i>Guide rail lubrication, door track &amp; sensor cleaning</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-hb-gold-dark me-2"></i>Control panel, VVVF drive &amp; ARD battery checks</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-hb-gold-dark me-2"></i>Unlimited Emergency Breakdown Callouts</li>
                        <li class="mb-2 text-muted"><i class="bi bi-dash-circle me-2"></i>Replacement spares billed transparently at actuals</li>
                    </ul>
                    <a href="contact.php?service=Non-Comprehensive%20AMC#quote-form" class="btn btn-hb-dark w-100 py-2">
                        Request AMC Pricing
                    </a>
                </div>
            </div>

            <!-- Comprehensive AMC -->
            <div class="col-lg-5 hb-reveal">
                <div class="bg-white rounded-4 hb-plan-featured p-4 p-lg-5 h-100 d-flex flex-column shadow">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge text-bg-warning text-dark px-3 py-2 rounded-pill fw-semibold">Recommended • Zero Surprises</span>
                        <i class="bi bi-award-fill text-hb-gold-dark fs-4"></i>
                    </div>
                    <h3 class="fw-bold mb-2">Comprehensive AMC</h3>
                    <p class="small text-muted mb-4">Complete peace of mind for busy apartments, hospitals, and commercial complexes — covering routine maintenance plus major spare parts.</p>
                    <ul class="list-unstyled small mb-4 flex-grow-1">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-hb-gold-dark me-2"></i>12+ Monthly Preventive Inspections &amp; Safety Audits</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-hb-gold-dark me-2"></i>Priority 24/7 Breakdown &amp; Passenger Rescue Support</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-hb-gold-dark me-2"></i>Covers wear-and-tear electrical &amp; mechanical spares</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-hb-gold-dark me-2"></i>Door sensor, push button, relay &amp; contactor coverage</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-hb-gold-dark me-2"></i>Dedicated Vijayawada technician assigned to your site</li>
                    </ul>
                    <a href="contact.php?service=Comprehensive%20AMC#quote-form" class="btn btn-hb-gold w-100 py-2">
                        Get Comprehensive AMC Quote <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modernization Checklist -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hb-eyebrow">Lift Modernization</span>
                <h2 class="fw-bold mb-3">Is Your Building's Elevator Over 10 Years Old?</h2>
                <p class="text-muted mb-4">
                    You don't need to demolish your shaft to enjoy a quiet, modern, power-saving elevator. Honey Best Elevators upgrades existing lifts in Vijayawada with minimal building downtime:
                </p>
                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <div class="p-3 border rounded-3 h-100">
                            <i class="bi bi-door-open-fill text-hb-gold-dark fs-4 d-block mb-2"></i>
                            <div class="fw-bold mb-1">Auto-Door Conversion</div>
                            <div class="text-muted">Replace noisy manual/collapsible grills with safe infrared automatic sliding doors.</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 border rounded-3 h-100">
                            <i class="bi bi-cpu-fill text-hb-gold-dark fs-4 d-block mb-2"></i>
                            <div class="fw-bold mb-1">VVVF + ARD Retrofit</div>
                            <div class="text-muted">Eliminate jerks, cut power bills, and add automatic battery floor rescue.</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="bg-hb-dark text-white p-4 p-md-5 rounded-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="hb-icon-box hb-icon-box-dark"><i class="bi bi-exclamation-triangle-fill"></i></span>
                        <div>
                            <div class="small text-hb-gold text-uppercase fw-semibold">24/7 Emergency Breakdown?</div>
                            <h4 class="fw-bold mb-0">Vijayawada Rapid Rescue Desk</h4>
                        </div>
                    </div>
                    <p class="text-white-50 mb-4">Lift stuck or malfunctioning in Vijayawada? Call our Srinagar Colony technical team immediately for fast fault diagnosis and multi-brand repair.</p>
                    <a href="<?= e(SITE_PHONE_TEL) ?>" class="btn btn-hb-gold btn-lg w-100">
                        <i class="bi bi-telephone-outbound-fill me-2"></i> Emergency Helpline: <?= e(SITE_PHONE_DISPLAY) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
