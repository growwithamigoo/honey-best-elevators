<?php
require_once __DIR__ . '/config.php';

$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDescription = $pageDescription ?? 'Honey Best Elevators in Srinagar Colony, Vijayawada. Passenger, Home, Hospital, Capsule & Goods Elevators, Installation, Modernization & 24/7 AMC Service. Call 9441847747.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#11151C">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Top Info Bar -->
<div class="hb-topbar py-2 d-none d-lg-block">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center small">
            <div class="d-flex align-items-center gap-4">
                <span><i class="bi bi-geo-alt-fill text-hb-gold me-1"></i> <?= e(SITE_ADDRESS_FULL) ?></span>
                <span><i class="bi bi-clock-fill text-hb-gold me-1"></i> 24/7 Emergency Rescue &amp; Service Support</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="<?= e(SITE_PHONE_TEL) ?>" class="hb-topbar-link fw-semibold">
                    <i class="bi bi-telephone-fill text-hb-gold me-1"></i> <?= e(SITE_PHONE_DISPLAY) ?>
                </a>
                <span class="text-white-50">|</span>
                <a href="<?= e(SITE_WHATSAPP_URL) ?>" target="_blank" rel="noopener" class="hb-topbar-link">
                    <i class="bi bi-whatsapp text-success me-1"></i> WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Sticky Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark hb-navbar sticky-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <span class="hb-brand-mark" aria-hidden="true">
                <svg width="40" height="40" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <polygon points="22,2 40,12 40,32 22,42 4,32 4,12" fill="#1C2331" stroke="#E5A93B" stroke-width="2.2"/>
                    <path d="M16 20L22 13L28 20" stroke="#F5C451" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 25L22 32L28 25" stroke="#E5A93B" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" opacity="0.7"/>
                    <line x1="22" y1="14" x2="22" y2="30" stroke="#F5C451" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="d-flex flex-column lh-1">
                <span class="hb-brand-name">HONEY BEST</span>
                <span class="hb-brand-sub">ELEVATORS • VIJAYAWADA</span>
            </span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#hbNavMenu" aria-controls="hbNavMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="hbNavMenu">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link <?= is_active_page('index.php') ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= is_active_page('about.php') ?>" href="about.php">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= is_active_page('products.php') ?>" href="products.php">Elevators</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= is_active_page('services.php') ?>" href="services.php">Services &amp; AMC</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= is_active_page('projects.php') ?>" href="projects.php">Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= is_active_page('contact.php') ?>" href="contact.php">Contact</a>
                </li>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 mt-3 mt-lg-0">
                <a href="<?= e(SITE_PHONE_TEL) ?>" class="btn btn-outline-light btn-sm px-3 py-2 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-telephone-outbound-fill text-hb-gold"></i>
                    <span><?= e(SITE_PHONE_RAW) ?></span>
                </a>
                <a href="contact.php#quote-form" class="btn btn-hb-gold btn-sm px-3 py-2 fw-semibold">
                    Get Free Quote <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</nav>
<main>
