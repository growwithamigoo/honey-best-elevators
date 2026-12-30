<?php
$pageTitle = 'Elevators & Products';
$pageDescription = 'Explore Passenger, Home Villa, Hospital Stretcher, Capsule Panoramic, Goods & Dumbwaiter Elevators from Honey Best Elevators in Srinagar Colony, Vijayawada.';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="hb-page-header hb-hex-pattern">
    <div class="container position-relative">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="index.php" class="text-hb-gold text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white-50" aria-current="page">Elevators</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Our Elevator Range</h1>
        <p class="lead text-white-50 mb-0 col-lg-8">Custom-configured passenger, home, healthcare, panoramic, and industrial lifts engineered for Vijayawada's residential and commercial architecture.</p>
    </div>
</section>

<!-- Quick Jump Pills -->
<section class="py-3 bg-hb-cream border-bottom">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <?php foreach ($PRODUCTS as $prod): ?>
                <a href="#<?= e($prod['id']) ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                    <?= e($prod['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Detailed Product Sections -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column gap-5">
            <?php foreach ($PRODUCTS as $idx => $product): ?>
                <?php $isReversed = ($idx % 2 === 1); ?>
                <div id="<?= e($product['id']) ?>" class="row align-items-center g-4 g-lg-5 pb-5 border-bottom hb-reveal">
                    <div class="col-lg-5 <?= $isReversed ? 'order-lg-2' : '' ?>">
                        <div class="hb-card border-0">
                            <div class="hb-card-img-wrap" style="aspect-ratio: 4/3;">
                                <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?> — Honey Best Elevators" loading="lazy">
                                <span class="hb-badge-tag"><?= e($product['tag']) ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7 <?= $isReversed ? 'order-lg-1' : '' ?>">
                        <span class="hb-eyebrow"><?= e($product['category']) ?></span>
                        <h2 class="fw-bold mb-2"><?= e($product['name']) ?></h2>
                        <p class="text-muted mb-4"><?= e($product['summary']) ?></p>

                        <!-- Quick Specs Grid -->
                        <div class="row g-2 mb-4">
                            <div class="col-sm-4">
                                <div class="p-3 rounded-3 bg-hb-cream border h-100">
                                    <div class="small text-muted">Capacity</div>
                                    <div class="fw-semibold small text-dark mt-1"><?= e($product['capacity']) ?></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="p-3 rounded-3 bg-hb-cream border h-100">
                                    <div class="small text-muted">Rated Speed</div>
                                    <div class="fw-semibold small text-dark mt-1"><?= e($product['speed']) ?></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="p-3 rounded-3 bg-hb-cream border h-100">
                                    <div class="small text-muted">Drive System</div>
                                    <div class="fw-semibold small text-dark mt-1"><?= e($product['drive']) ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Key Features -->
                        <h6 class="fw-bold text-uppercase small letter-spacing-sm mb-2">Key Engineering Highlights</h6>
                        <ul class="list-unstyled row g-2 mb-4 small">
                            <?php foreach ($product['features'] as $feat): ?>
                                <li class="col-md-6 d-flex gap-2">
                                    <i class="bi bi-check-circle-fill text-hb-gold-dark mt-1 flex-shrink-0"></i>
                                    <span><?= e($feat) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="contact.php?product=<?= urlencode($product['name']) ?>#quote-form" class="btn btn-hb-gold">
                                Get Quote for <?= e($product['name']) ?> <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <a href="<?= e(SITE_PHONE_TEL) ?>" class="btn btn-outline-dark">
                                <i class="bi bi-telephone-fill me-1"></i> Call <?= e(SITE_PHONE_RAW) ?>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Cabin Finishes Showcase -->
<section class="py-5 bg-hb-dark text-white hb-hex-pattern">
    <div class="container py-lg-3 position-relative">
        <div class="text-center mb-5">
            <span class="hb-eyebrow hb-eyebrow-dark">Bespoke Interiors</span>
            <h2 class="display-6 fw-bold text-white mb-2">Designer Cabin Finishes &amp; Doors</h2>
            <p class="text-white-50 col-lg-7 mx-auto">Customize your elevator interior with corrosion-resistant SS-304 panels, anti-skid granite or vinyl flooring, recessed LED ceilings, and COP touch displays.</p>
        </div>

        <div class="row g-4">
            <?php
            $finishes = [
                ['hb-swatch-gold', 'Champagne Gold Titanium', 'PVD-coated hairline & mirror-etched stainless steel for premium apartments and commercial lobbies.'],
                ['hb-swatch-ss', 'Satin Hairline SS-304', 'Timeless architectural matte stainless steel — scratch resistant, hygienic, and easy to clean.'],
                ['hb-swatch-rose', 'Rose Gold Mirror Etched', 'Warm designer finish paired with decorative laser-etched motifs and warm ambient cove lights.'],
                ['hb-swatch-obsidian', 'Obsidian Black & Glass', 'Bold dark titanium trim combined with panoramic toughened glass panels for modern villas.']
            ];
            foreach ($finishes as $fin):
            ?>
                <div class="col-md-6 col-lg-3">
                    <div class="p-4 rounded-4 h-100" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.12);">
                        <div class="hb-swatch <?= e($fin[0]) ?> mb-3"></div>
                        <h5 class="fw-bold text-white mb-2"><?= e($fin[1]) ?></h5>
                        <p class="small text-white-50 mb-0"><?= e($fin[2]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
