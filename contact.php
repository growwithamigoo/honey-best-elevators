<?php
require_once __DIR__ . '/includes/inquiry-handler.php';
$pageTitle = 'Contact & Free Quote';
$pageDescription = 'Contact Honey Best Elevators in Srinagar Colony, Vijayawada. Call 9441847747 for new lift quotations, free site inspection, modernization, or 24/7 AMC support.';
$formState = handle_inquiry_submission();
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="hb-page-header hb-hex-pattern">
    <div class="container position-relative">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="index.php" class="text-hb-gold text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">Contact Us</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Contact Honey Best Elevators</h1>
        <p class="lead text-white-50 mb-0 col-lg-8">Visit our office in Srinagar Colony, Vijayawada, call us directly at <?= e(SITE_PHONE_DISPLAY) ?>, or send your building details for a free itemized quotation.</p>
    </div>
</section>

<!-- Contact Info Cards & Quote Form -->
<section id="quote-form" class="py-5">
    <div class="container py-lg-3">
        <div class="row g-5">
            <!-- Left Column: Direct Details -->
            <div class="col-lg-5">
                <span class="hb-eyebrow">Direct Reach</span>
                <h2 class="fw-bold mb-3">Let's Discuss Your Lift Requirement</h2>
                <p class="text-muted mb-4">Whether it's a brand-new G+5 apartment, a compact home villa lift, hospital stretcher elevator, or an urgent repair — we respond promptly.</p>

                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="p-4 rounded-4 border bg-white shadow-sm d-flex gap-3 align-items-start">
                        <div class="hb-icon-box"><i class="bi bi-telephone-fill"></i></div>
                        <div>
                            <div class="small text-muted">Sales &amp; 24/7 Breakdown Helpline</div>
                            <a href="<?= e(SITE_PHONE_TEL) ?>" class="fs-4 fw-bold text-dark text-decoration-none d-block"><?= e(SITE_PHONE_DISPLAY) ?></a>
                            <a href="<?= e(SITE_WHATSAPP_URL) ?>" target="_blank" rel="noopener" class="small text-success fw-semibold text-decoration-none">
                                <i class="bi bi-whatsapp me-1"></i>Message us on WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="p-4 rounded-4 border bg-white shadow-sm d-flex gap-3 align-items-start">
                        <div class="hb-icon-box"><i class="bi bi-geo-alt-fill"></i></div>
                        <div>
                            <div class="small text-muted">Office Address</div>
                            <div class="fw-bold text-dark"><?= e(SITE_NAME) ?></div>
                            <div class="small text-muted"><?= e(SITE_ADDRESS_FULL) ?></div>
                        </div>
                    </div>

                    <div class="p-4 rounded-4 border bg-white shadow-sm d-flex gap-3 align-items-start">
                        <div class="hb-icon-box"><i class="bi bi-clock-fill"></i></div>
                        <div>
                            <div class="small text-muted">Working Hours</div>
                            <div class="fw-semibold text-dark small">Mon – Sat: 9:00 AM – 7:30 PM</div>
                            <div class="small text-hb-gold-dark fw-semibold">Emergency Lift Rescue: Open 24/7</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Full PHP Quote Form -->
            <div class="col-lg-7">
                <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
                    <h3 class="fw-bold mb-1">Request a Free Quote / Site Visit</h3>
                    <p class="small text-muted mb-4">Fill in the details below and our Vijayawada engineer will call you back with shaft specs &amp; pricing.</p>

                    <?php if ($formState['submitted'] && $formState['success']): ?>
                        <div class="alert alert-success border-0 rounded-4 p-4">
                            <h5 class="fw-bold mb-2"><i class="bi bi-check-circle-fill me-2"></i>Inquiry Submitted Successfully!</h5>
                            <p class="mb-2">Thank you for contacting <strong><?= e(SITE_NAME) ?></strong>. Your reference ID is <strong><?= e($formState['reference_id'] ?? '') ?></strong>.</p>
                            <p class="small mb-3">Our technical team in Srinagar Colony, Vijayawada will contact you shortly. For immediate assistance, feel free to call us directly.</p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="<?= e(SITE_PHONE_TEL) ?>" class="btn btn-success btn-sm">
                                    <i class="bi bi-telephone-fill me-1"></i> Call <?= e(SITE_PHONE_DISPLAY) ?>
                                </a>
                                <a href="contact.php" class="btn btn-outline-success btn-sm">Submit Another Inquiry</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php if (!empty($formState['errors'])): ?>
                            <div class="alert alert-danger rounded-3 small">
                                <strong>Please fix the following:</strong>
                                <ul class="mb-0 mt-1 ps-3">
                                    <?php foreach ($formState['errors'] as $err): ?>
                                        <li><?= e($err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="contact.php#quote-form" class="needs-validation" novalidate>
                            <input type="hidden" name="hb_inquiry_form" value="1">
                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                            <input type="text" name="website_url" class="d-none" tabindex="-1" autocomplete="off">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="contactName" class="form-label small fw-semibold">Full Name *</label>
                                    <input type="text" class="form-control" id="contactName" name="name" placeholder="e.g. Srinivas Rao" value="<?= e($formState['old']['name']) ?>" required>
                                    <div class="invalid-feedback">Please enter your name.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="contactPhone" class="form-label small fw-semibold">Mobile Number *</label>
                                    <input type="tel" class="form-control" id="contactPhone" name="phone" placeholder="10-digit mobile number" value="<?= e($formState['old']['phone']) ?>" required>
                                    <div class="invalid-feedback">Please enter a valid 10-digit mobile number.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="contactEmail" class="form-label small fw-semibold">Email Address (Optional)</label>
                                    <input type="email" class="form-control" id="contactEmail" name="email" placeholder="name@example.com" value="<?= e($formState['old']['email']) ?>">
                                </div>

                                <div class="col-md-6">
                                    <label for="contactLocation" class="form-label small fw-semibold">Site Area / Locality *</label>
                                    <input type="text" class="form-control" id="contactLocation" name="location" placeholder="e.g. Srinagar Colony, Vijayawada" value="<?= e($formState['old']['location']) ?>" required>
                                    <div class="invalid-feedback">Please enter your site location.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="contactService" class="form-label small fw-semibold">Service Required</label>
                                    <select class="form-select" id="contactService" name="service_type">
                                        <?php
                                        $serviceOpts = [
                                            'New Elevator Installation',
                                            'Comprehensive AMC',
                                            'Non-Comprehensive AMC',
                                            'Modernization & Upgrades',
                                            '24/7 Emergency Breakdown Repair'
                                        ];
                                        foreach ($serviceOpts as $opt):
                                        ?>
                                            <option value="<?= e($opt) ?>" <?= $formState['old']['service_type'] === $opt ? 'selected' : '' ?>>
                                                <?= e($opt) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="contactElevator" class="form-label small fw-semibold">Elevator Type</label>
                                    <select class="form-select" id="contactElevator" name="elevator_type">
                                        <?php foreach ($PRODUCTS as $prod): ?>
                                            <option value="<?= e($prod['name']) ?>" <?= $formState['old']['elevator_type'] === $prod['name'] ? 'selected' : '' ?>>
                                                <?= e($prod['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="contactFloors" class="form-label small fw-semibold">Number of Floors / Building Size</label>
                                    <select class="form-select" id="contactFloors" name="floors">
                                        <?php
                                        $floorOpts = ['G+1 to G+2 (Home / Villa)', 'G+3 to G+5 (Residential / Clinic)', 'G+6 to G+10 (Commercial / Tower)', 'Industrial / Warehouse', 'Not Sure — Need Site Survey'];
                                        foreach ($floorOpts as $fOpt):
                                        ?>
                                            <option value="<?= e($fOpt) ?>" <?= $formState['old']['floors'] === $fOpt ? 'selected' : '' ?>>
                                                <?= e($fOpt) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="contactMessage" class="form-label small fw-semibold">Project Details or Questions</label>
                                    <textarea class="form-control" id="contactMessage" name="message" rows="4" placeholder="Share shaft dimensions (if ready), passenger capacity, or AMC requirements..."><?= e($formState['old']['message']) ?></textarea>
                                </div>

                                <div class="col-12 pt-2">
                                    <button type="submit" class="btn btn-hb-gold btn-lg w-100">
                                        <i class="bi bi-send-check-fill me-2"></i> Submit Quote Request
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Embedded Map for Srinagar Colony, Vijayawada -->
<section id="map-section" class="py-5 bg-hb-cream">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col-lg-8">
                <span class="hb-eyebrow">Find Us</span>
                <h2 class="fw-bold mb-1">Srinagar Colony, Vijayawada</h2>
                <p class="text-muted mb-0">Centrally located for fast site visits and rapid lift service across Vijayawada.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="https://maps.google.com/?q=Srinagar+Colony+Vijayawada+Andhra+Pradesh" target="_blank" rel="noopener" class="btn btn-hb-dark">
                    <i class="bi bi-map-fill me-1"></i> Open in Google Maps
                </a>
            </div>
        </div>

        <div class="rounded-4 overflow-hidden shadow-sm border bg-white">
            <iframe
                title="Honey Best Elevators — Srinagar Colony, Vijayawada Location Map"
                src="https://www.google.com/maps?q=Srinagar%20Colony%2C%20Vijayawada%2C%20Andhra%20Pradesh&output=embed"
                width="100%"
                height="380"
                style="border:0; display:block;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<!-- FAQs Accordion -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="text-center mb-5">
            <span class="hb-eyebrow">Common Questions</span>
            <h2 class="fw-bold mb-2">Frequently Asked Questions</h2>
            <p class="text-muted">Quick answers about installations, power-backup safety, and AMC plans in Vijayawada.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="accordion accordion-flush border rounded-4 overflow-hidden shadow-sm" id="hbFaqAccordion">
                    <?php foreach ($FAQS as $i => $faq): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading<?= $i ?>">
                                <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?> fw-semibold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse<?= $i ?>" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="faqCollapse<?= $i ?>">
                                    <?= e($faq['q']) ?>
                                </button>
                            </h2>
                            <div id="faqCollapse<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" aria-labelledby="faqHeading<?= $i ?>" data-bs-parent="#hbFaqAccordion">
                                <div class="accordion-body text-muted small lh-lg">
                                    <?= e($faq['a']) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
