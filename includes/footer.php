</main>

<!-- Footer -->
<footer class="hb-footer text-light pt-5 pb-4 mt-auto">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
            <!-- Brand & Bio -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <svg width="36" height="36" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <polygon points="22,2 40,12 40,32 22,42 4,32 4,12" fill="#1C2331" stroke="#E5A93B" stroke-width="2.2"/>
                        <path d="M16 20L22 13L28 20" stroke="#F5C451" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16 25L22 32L28 25" stroke="#E5A93B" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" opacity="0.7"/>
                    </svg>
                    <div>
                        <div class="fw-bold fs-5 lh-1 text-white">HONEY BEST ELEVATORS</div>
                        <small class="text-hb-gold letter-spacing-sm">Srinagar Colony, Vijayawada</small>
                    </div>
                </div>
                <p class="text-white-50 small mb-3">
                    Delivering safe, smooth, and energy-efficient vertical transportation across Vijayawada and Andhra Pradesh. Specializing in Passenger, Home Villa, Hospital, Capsule &amp; Goods Elevators with dependable 24/7 AMC care.
                </p>
                <div class="d-flex gap-2">
                    <a href="<?= e(SITE_PHONE_TEL) ?>" class="hb-social-btn" aria-label="Call Honey Best Elevators">
                        <i class="bi bi-telephone-fill"></i>
                    </a>
                    <a href="<?= e(SITE_WHATSAPP_URL) ?>" target="_blank" rel="noopener" class="hb-social-btn" aria-label="WhatsApp Honey Best Elevators">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <a href="contact.php#map-section" class="hb-social-btn" aria-label="Location Map">
                        <i class="bi bi-geo-alt-fill"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h6 class="text-white fw-semibold mb-3 text-uppercase small letter-spacing-sm">Quick Links</h6>
                <ul class="list-unstyled hb-footer-links small">
                    <li><a href="index.php"><i class="bi bi-chevron-right me-1"></i>Home</a></li>
                    <li><a href="about.php"><i class="bi bi-chevron-right me-1"></i>About Us</a></li>
                    <li><a href="products.php"><i class="bi bi-chevron-right me-1"></i>Our Elevators</a></li>
                    <li><a href="services.php"><i class="bi bi-chevron-right me-1"></i>Services &amp; AMC</a></li>
                    <li><a href="projects.php"><i class="bi bi-chevron-right me-1"></i>Projects Gallery</a></li>
                    <li><a href="contact.php"><i class="bi bi-chevron-right me-1"></i>Contact &amp; Quote</a></li>
                </ul>
            </div>

            <!-- Elevator Range -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-white fw-semibold mb-3 text-uppercase small letter-spacing-sm">Elevator Solutions</h6>
                <ul class="list-unstyled hb-footer-links small">
                    <li><a href="products.php#passenger-elevators"><i class="bi bi-chevron-right me-1"></i>Passenger Elevators (MRL)</a></li>
                    <li><a href="products.php#home-villa-elevators"><i class="bi bi-chevron-right me-1"></i>Home &amp; Villa Elevators</a></li>
                    <li><a href="products.php#hospital-stretcher-elevators"><i class="bi bi-chevron-right me-1"></i>Hospital Stretcher Lifts</a></li>
                    <li><a href="products.php#capsule-panoramic-elevators"><i class="bi bi-chevron-right me-1"></i>Capsule Panoramic Lifts</a></li>
                    <li><a href="products.php#goods-freight-elevators"><i class="bi bi-chevron-right me-1"></i>Goods &amp; Freight Lifts</a></li>
                    <li><a href="services.php#amc-plans"><i class="bi bi-chevron-right me-1"></i>AMC &amp; Modernization</a></li>
                </ul>
            </div>

            <!-- Contact Card -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-white fw-semibold mb-3 text-uppercase small letter-spacing-sm">Reach Us in Vijayawada</h6>
                <ul class="list-unstyled small text-white-50 mb-0">
                    <li class="d-flex gap-2 mb-3">
                        <i class="bi bi-geo-alt-fill text-hb-gold fs-6 mt-1"></i>
                        <span><?= e(SITE_ADDRESS_FULL) ?></span>
                    </li>
                    <li class="d-flex gap-2 mb-3">
                        <i class="bi bi-telephone-fill text-hb-gold fs-6 mt-1"></i>
                        <div>
                            <a href="<?= e(SITE_PHONE_TEL) ?>" class="text-white text-decoration-none fw-semibold fs-6 d-block"><?= e(SITE_PHONE_DISPLAY) ?></a>
                            <span class="text-white-50">Direct Sales &amp; 24/7 Service Desk</span>
                        </div>
                    </li>
                    <li class="d-flex gap-2">
                        <i class="bi bi-clock-fill text-hb-gold fs-6 mt-1"></i>
                        <span>Mon – Sat: 9:00 AM – 7:30 PM<br>Emergency Rescue: 24/7</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 small text-white-50 gap-2">
            <div>&copy; <?= CURRENT_YEAR ?> <strong class="text-white"><?= e(SITE_NAME) ?></strong>, Srinagar Colony, Vijayawada. All rights reserved.</div>
            <div>Safety Engineered • IS 14665 Compliant Vertical Mobility</div>
        </div>
    </div>
</footer>

<!-- Floating Action Buttons (Call + WhatsApp) -->
<div class="hb-fab-stack" aria-label="Quick Contact Actions">
    <a href="<?= e(SITE_WHATSAPP_URL) ?>" target="_blank" rel="noopener" class="hb-fab hb-fab-whatsapp" title="Chat on WhatsApp">
        <i class="bi bi-whatsapp"></i>
        <span class="hb-fab-label">WhatsApp</span>
    </a>
    <a href="<?= e(SITE_PHONE_TEL) ?>" class="hb-fab hb-fab-call" title="Call <?= e(SITE_PHONE_DISPLAY) ?>">
        <i class="bi bi-telephone-fill"></i>
        <span class="hb-fab-label"><?= e(SITE_PHONE_RAW) ?></span>
    </a>
</div>

<!-- Bootstrap 5.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
