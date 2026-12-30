<?php
$pageTitle = 'Projects & Gallery';
$pageDescription = 'View recent residential, hospital, villa, and commercial elevator installations by Honey Best Elevators across Srinagar Colony and Vijayawada.';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="hb-page-header hb-hex-pattern">
    <div class="container position-relative">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="index.php" class="text-hb-gold text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">Projects</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Projects &amp; Installations</h1>
        <p class="lead text-white-50 mb-0 col-lg-8">A glimpse of the residential apartments, independent villas, healthcare clinics, and commercial towers we elevate across Vijayawada.</p>
    </div>
</section>

<!-- Filterable Gallery -->
<section class="py-5">
    <div class="container py-lg-3">
        <!-- Category Filter Buttons -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
            <button type="button" class="hb-filter-btn active" data-project-filter="all">All Projects</button>
            <button type="button" class="hb-filter-btn" data-project-filter="residential">Residential Apartments</button>
            <button type="button" class="hb-filter-btn" data-project-filter="villa">Home Villas</button>
            <button type="button" class="hb-filter-btn" data-project-filter="hospital">Hospitals &amp; Clinics</button>
            <button type="button" class="hb-filter-btn" data-project-filter="commercial">Commercial</button>
        </div>

        <div class="row g-4">
            <?php foreach ($PROJECTS as $proj): ?>
                <div class="col-md-6 col-lg-4 hb-reveal" data-project-category="<?= e($proj['category']) ?>">
                    <div class="hb-card d-flex flex-column">
                        <div class="hb-card-img-wrap">
                            <img src="<?= e($proj['image']) ?>" alt="<?= e($proj['title']) ?> — <?= e($proj['locality']) ?>" loading="lazy">
                            <span class="hb-badge-tag"><?= e($proj['category_label']) ?></span>
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="small text-hb-gold-dark fw-semibold mb-1">
                                <i class="bi bi-geo-alt-fill me-1"></i><?= e($proj['locality']) ?>
                            </div>
                            <h5 class="fw-bold mb-2"><?= e($proj['title']) ?></h5>
                            <p class="small text-muted mb-3 flex-grow-1"><?= e($proj['specs']) ?></p>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-dark w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#projectLightboxModal"
                                data-title="<?= e($proj['title']) ?>"
                                data-locality="<?= e($proj['locality']) ?>"
                                data-specs="<?= e($proj['specs']) ?>"
                                data-image="<?= e($proj['image']) ?>"
                            >
                                <i class="bi bi-arrows-fullscreen me-1"></i> Preview Installation
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- CTA Strip -->
        <div class="hb-cta-banner p-4 p-md-5 text-white mt-5">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h3 class="fw-bold mb-1">Want to inspect one of our running lifts in Vijayawada?</h3>
                    <p class="text-white-50 mb-0">Call us and we'll happily arrange a live ride demo at a nearby completed site in or around Srinagar Colony.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="<?= e(SITE_PHONE_TEL) ?>" class="btn btn-hb-gold btn-lg">
                        <i class="bi bi-telephone-fill me-1"></i> Call <?= e(SITE_PHONE_RAW) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Project Preview Lightbox Modal -->
<div class="modal fade" id="projectLightboxModal" tabindex="-1" aria-labelledby="lightboxTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header bg-hb-dark text-white border-0">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="lightboxTitle"></h5>
                    <small class="text-hb-gold" id="lightboxLocality"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-dark">
                <img id="lightboxImg" src="" alt="Project Preview" class="img-fluid w-100" style="max-height: 500px; object-fit: cover;">
            </div>
            <div class="modal-footer justify-content-between bg-light">
                <span class="small fw-semibold text-dark" id="lightboxSpecs"></span>
                <a href="contact.php#quote-form" class="btn btn-sm btn-hb-gold">Request Similar Lift</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
