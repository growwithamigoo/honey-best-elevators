<?php
/**
 * Honey Best Elevators — Global Site Configuration & Data Catalog
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Business Identity
define('SITE_NAME', 'Honey Best Elevators');
define('SITE_TAGLINE', 'Precision Vertical Mobility & 24/7 Lift Care in Vijayawada');
define('SITE_PHONE_RAW', '9441847747');
define('SITE_PHONE_DISPLAY', '+91 94418 47747');
define('SITE_PHONE_TEL', 'tel:+919441847747');
define('SITE_WHATSAPP_URL', 'https://wa.me/919441847747?text=' . urlencode('Hello Honey Best Elevators, I would like to inquire about elevator installation / AMC service in Vijayawada.'));
define('SITE_EMAIL', 'info@honeybestelevators.com');
define('SITE_ADDRESS_SHORT', 'Srinagar Colony, Vijayawada, AP');
define('SITE_ADDRESS_FULL', 'Srinagar Colony, Vijayawada, Andhra Pradesh – 520008, India');
define('SITE_HOURS', 'Mon – Sat: 9:00 AM – 7:30 PM | 24/7 Emergency Breakdown Support');
define('CURRENT_YEAR', date('Y'));

// CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function is_active_page(string $pageName): string {
    $current = basename($_SERVER['PHP_SELF'] ?? 'index.php');
    return $current === $pageName ? 'active' : '';
}

// Elevator Products Catalog
$PRODUCTS = [
    [
        'id' => 'passenger-elevators',
        'name' => 'Passenger Elevators',
        'category' => 'Residential & Commercial',
        'tag' => 'Most Popular',
        'image' => 'assets/images/hero-elevator.jpg',
        'capacity' => '4 to 20 Passengers (272 – 1360 kg)',
        'speed' => '0.65 – 1.75 m/s',
        'drive' => 'MRL Gearless / Geared VVVF',
        'summary' => 'Whisper-quiet, energy-efficient passenger lifts engineered for apartments, office towers, and commercial hubs across Vijayawada.',
        'features' => [
            'Machine Room-Less (MRL) & Machine Room configurations',
            'VVVF closed-loop drive for jerk-free starts and stops',
            'Automatic Rescue Device (ARD) for zero power-cut anxiety',
            'Full-height infrared light curtain door safety',
            'Hairline / Gold-Titanium / Mirror-Etched SS cabin choices'
        ]
    ],
    [
        'id' => 'home-villa-elevators',
        'name' => 'Home & Villa Elevators',
        'category' => 'Luxury Residences',
        'tag' => 'Pitless Options',
        'image' => 'assets/images/home-elevator.jpg',
        'capacity' => '2 to 6 Passengers (200 – 408 kg)',
        'speed' => '0.30 – 0.50 m/s',
        'drive' => 'Hydraulic / Gearless Belt',
        'summary' => 'Compact, single-phase luxury home lifts requiring minimal pit and headroom — ideal for duplexes, independent villas, and senior-friendly homes.',
        'features' => [
            'Runs on standard single-phase domestic power supply',
            'Low-pit (150mm) or pitless shaft options for retrofits',
            'Panoramic glass shaft or bespoke wood-finish cabins',
            'Ultra-quiet operation under 50 dB inside living areas',
            'Battery-backed auto-lowering to ground floor on power loss'
        ]
    ],
    [
        'id' => 'hospital-stretcher-elevators',
        'name' => 'Hospital & Stretcher Lifts',
        'category' => 'Healthcare',
        'tag' => 'IS 14665 Compliant',
        'image' => 'assets/images/hospital-elevator.jpg',
        'capacity' => '15 to 26 Passengers (1020 – 1768 kg)',
        'speed' => '0.75 – 1.50 m/s',
        'drive' => 'Precision VVVF Gearless',
        'summary' => 'Extra-deep cabins with micro-leveling accuracy (±3mm) for smooth wheelchair and patient-stretcher movement in clinics and multi-specialty hospitals.',
        'features' => [
            'High-precision floor leveling for zero stretcher bumps',
            'Priority emergency bypass & attendant-only operation mode',
            'Anti-bacterial matte SS-304 cabin & glare-free LED lighting',
            'Wide center-opening telescopic automatic doors',
            'Emergency intercom & heavy-duty ARD backup'
        ]
    ],
    [
        'id' => 'capsule-panoramic-elevators',
        'name' => 'Capsule & Panoramic Lifts',
        'category' => 'Architectural',
        'tag' => 'Statement Design',
        'image' => 'assets/images/capsule-elevator.jpg',
        'capacity' => '6 to 16 Passengers (408 – 1088 kg)',
        'speed' => '0.75 – 1.50 m/s',
        'drive' => 'Gearless Traction / Hydraulic',
        'summary' => 'Architectural toughened-glass lifts in 3-side, 5-side, or curved capsule profiles that elevate the visual appeal of malls, hotels, and showrooms.',
        'features' => [
            'Laminated toughened safety glass with UV protection',
            'Brushed champagne-gold, rose-gold, or black titanium trims',
            'Custom ambient LED ceiling and under-floor lighting',
            'Smooth ride comfort with real-time floor announcement',
            'Weather-sealed options for exterior facade installations'
        ]
    ],
    [
        'id' => 'goods-freight-elevators',
        'name' => 'Goods & Freight Elevators',
        'category' => 'Industrial & Warehouse',
        'tag' => 'Heavy Duty',
        'image' => 'assets/images/hospital-elevator.jpg',
        'capacity' => '500 kg to 5000 kg',
        'speed' => '0.25 – 0.50 m/s',
        'drive' => 'Heavy-Duty Geared / Hydraulic',
        'summary' => 'Rugged industrial freight lifts built with chequered steel flooring, reinforced car frames, and collapsible or bi-parting doors for factories and godowns.',
        'features' => [
            'Heavy-gauge chequered MS/SS anti-skid cabin flooring',
            'Side-wall bumper guards against trolley & pallet impacts',
            'Overload protection buzzer and phase-failure relay',
            'Available in collapsible, swing, or heavy telescopic doors',
            'Built for continuous multi-shift commercial loading'
        ]
    ],
    [
        'id' => 'dumbwaiter-kitchen-lifts',
        'name' => 'Dumbwaiters & Service Lifts',
        'category' => 'Hotels & Restaurants',
        'tag' => 'Compact Utility',
        'image' => 'assets/images/home-elevator.jpg',
        'capacity' => '50 kg to 300 kg',
        'speed' => '0.25 – 0.40 m/s',
        'drive' => 'Compact Traction Motor',
        'summary' => 'Food-grade SS-304 service dumbwaiters tailored for hotels, multi-floor restaurants, diagnostic labs, and commercial kitchens.',
        'features' => [
            'Hygienic SS-304 food-grade removable shelf trays',
            'Table-height or floor-level bi-parting hatch doors',
            'Door-interlock safety prevents motion when hatch is open',
            'Quick installation with self-supporting steel structure',
            'Low power consumption and minimal maintenance'
        ]
    ]
];

// Services Catalog
$SERVICES = [
    [
        'icon' => 'bi-building-up',
        'title' => 'New Elevator Installation',
        'short' => 'End-to-end shaft inspection, CAD planning, supply, erection, testing, and handover for new residential and commercial buildings.',
        'points' => ['Free site & shaft measurement in Vijayawada', 'Turnkey civil coordination & wiring guidance', 'Rigorous load & safety commissioning tests']
    ],
    [
        'icon' => 'bi-shield-check',
        'title' => 'Annual Maintenance (AMC)',
        'short' => 'Preventive monthly servicing plans (Comprehensive & Non-Comprehensive) to maximize lift uptime, ride smoothness, and component life.',
        'points' => ['Scheduled 12-point monthly preventive checkups', 'Genuine OEM spare parts & lubrication', 'Priority breakdown attendance across Vijayawada']
    ],
    [
        'icon' => 'bi-stars',
        'title' => 'Modernization & Upgrades',
        'short' => 'Transform aging manual-door or jerky relays into modern microprocessor VVVF auto-door elevators without rebuilding your shaft.',
        'points' => ['Collapsible to automatic sliding door conversion', 'VVVF controller & ARD power-backup retrofits', 'Designer SS cabin, LED ceiling & granite flooring refresh']
    ],
    [
        'icon' => 'bi-telephone-inbound',
        'title' => '24/7 Emergency Breakdown Repair',
        'short' => 'Rapid-response local technicians stationed in Srinagar Colony, Vijayawada for passenger rescue and urgent fault rectification.',
        'points' => ['Direct helpline: ' . SITE_PHONE_DISPLAY, 'Multi-brand troubleshooting expertise', 'Stocked critical spares for same-day restoration']
    ]
];

// Projects Portfolio
$PROJECTS = [
    [
        'title' => 'Sri Lakshmi Residency',
        'locality' => 'Srinagar Colony, Vijayawada',
        'category' => 'residential',
        'category_label' => 'Residential',
        'specs' => '6-Passenger MRL • G+5 Floors • Auto-Door SS',
        'image' => 'assets/images/hero-elevator.jpg'
    ],
    [
        'title' => 'Arogya Multi-Specialty Clinic',
        'locality' => 'Benz Circle, Vijayawada',
        'category' => 'hospital',
        'category_label' => 'Hospital',
        'specs' => '15-Passenger Stretcher Lift • G+4 Floors • Micro-Leveling',
        'image' => 'assets/images/hospital-elevator.jpg'
    ],
    [
        'title' => 'Golden Palms Villa',
        'locality' => 'Poranki, Vijayawada',
        'category' => 'villa',
        'category_label' => 'Home Villa',
        'specs' => '4-Passenger Glass Hydraulic • G+2 • Single Phase',
        'image' => 'assets/images/home-elevator.jpg'
    ],
    [
        'title' => 'Krishna Trade Arcade',
        'locality' => 'MG Road, Vijayawada',
        'category' => 'commercial',
        'category_label' => 'Commercial',
        'specs' => '10-Passenger Capsule Lift • G+6 • Panoramic Glass',
        'image' => 'assets/images/capsule-elevator.jpg'
    ],
    [
        'title' => 'Surya Enclave Apartments',
        'locality' => 'Patamata, Vijayawada',
        'category' => 'residential',
        'category_label' => 'Residential',
        'specs' => '8-Passenger Gearless • G+5 Floors • Gold-Etched Cabin',
        'image' => 'assets/images/hero-elevator.jpg'
    ],
    [
        'title' => 'Kanuru Commercial Hub',
        'locality' => 'Kanuru, Vijayawada',
        'category' => 'commercial',
        'category_label' => 'Commercial',
        'specs' => '1500 kg Goods + 8P Passenger • G+4 • Heavy Duty',
        'image' => 'assets/images/capsule-elevator.jpg'
    ]
];

// Testimonials
$TESTIMONIALS = [
    [
        'quote' => 'Honey Best Elevators installed a 6-passenger MRL lift in our Srinagar Colony apartment right on schedule. The ride is completely silent and the ARD backup works seamlessly during power cuts.',
        'name' => 'Ramesh Babu K.',
        'role' => 'Apartment Association President, Srinagar Colony'
    ],
    [
        'quote' => 'We upgraded our old manual collapsible-door lift to an automatic SS door system with Honey Best. Their technicians are polite, punctual, and just one phone call away.',
        'name' => 'Dr. Sravani Devi',
        'role' => 'Managing Director, Clinic near Benz Circle'
    ],
    [
        'quote' => 'For our G+2 independent home in Poranki, they designed a compact single-phase glass elevator without heavy civil work. My parents use it comfortably every single day.',
        'name' => 'Venkateswara Rao M.',
        'role' => 'Homeowner, Poranki, Vijayawada'
    ]
];

// FAQs
$FAQS = [
    [
        'q' => 'What areas around Vijayawada does Honey Best Elevators serve?',
        'a' => 'Our office is located in Srinagar Colony, Vijayawada, and we provide full installation, modernization, and AMC services across Vijayawada (Benz Circle, MG Road, Patamata, Poranki, Kanuru, Gollapudi, Auto Nagar, Gunadala) as well as Guntur, Mangalagiri, Amaravati, Tenali, Eluru, and Gudivada.'
    ],
    [
        'q' => 'What happens if there is a power failure while someone is inside the elevator?',
        'a' => 'All our passenger, home, and hospital elevators come equipped with an Automatic Rescue Device (ARD). During a power cut, the ARD automatically powers the lift using its inbuilt battery, safely takes the cabin to the nearest floor, and opens the doors so passengers can step out calmly.'
    ],
    [
        'q' => 'Can you install a home elevator in an already constructed house?',
        'a' => 'Yes! We offer compact hydraulic and belt-driven home elevators with minimal pit depth (as low as 150 mm) or pitless options, plus self-supporting aluminum/steel glass shafts that fit neatly beside staircases or exterior walls.'
    ],
    [
        'q' => 'Do you service and provide AMC for elevators installed by other brands?',
        'a' => 'Yes. Our experienced technicians handle multi-brand breakdown repairs, modernization, and Comprehensive or Non-Comprehensive Annual Maintenance Contracts (AMC) across Vijayawada.'
    ],
    [
        'q' => 'How quickly can I get a site inspection and quotation?',
        'a' => 'Call us directly at ' . SITE_PHONE_DISPLAY . ' or submit the inquiry form on our Contact page. For sites within Vijayawada, our engineer typically visits within 24 hours for free shaft measurement and a transparent, itemized quote.'
    ]
];
