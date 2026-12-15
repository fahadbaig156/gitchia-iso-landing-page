<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/content.php';
require_once __DIR__ . '/includes/reviews.php';

// Repopulate form after a failed (non-JS) submission
$formErrors = flash('form_errors') ?? [];
$oldData    = flash('form_old') ?? [];
$success    = flash('form_success');

$old = fn(string $k): string => e($oldData[$k] ?? '');
$sel = fn(string $k, string $v): string => (($oldData[$k] ?? '') === $v) ? ' selected' : '';
$err = fn(string $k): string => isset($formErrors[$k])
    ? '<small class="field-error">' . e($formErrors[$k]) . '</small>'
    : '';

$tel = preg_replace('/[^0-9+]/', '', CONTACT_PHONE);
$social = [
    ['https://www.linkedin.com/company/gitchia-official',     'fa-linkedin-in', 'LinkedIn'],
    ['https://www.youtube.com/@gitchia',                      'fa-youtube',     'YouTube'],
    ['https://www.facebook.com/gitchia.Gloal.Certifications', 'fa-facebook-f',  'Facebook'],
    ['https://x.com/',                                        'fa-x-twitter',   'X'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISO Certification Services | <?= e(APP_NAME) ?></title>
    <meta name="description" content="Gitchia Institute of Global Certification provides accredited ISO 9001, 14001, 45001, 22000 and 27001 certification, training and auditing services.">
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:wght@400;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ============ TOP BAR ============ -->
<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-left">
            <a href="tel:<?= e($tel) ?>"><i class="fa-solid fa-phone"></i> <?= e(CONTACT_PHONE) ?></a>
            <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><i class="fa-solid fa-envelope"></i> <?= e(CONTACT_EMAIL) ?></a>
            <span><i class="fa-solid fa-location-dot"></i> Lahore, Pakistan</span>
        </div>
        <div class="topbar-right">
            <?php foreach ($social as [$url, $icon, $label]): ?>
                <a href="<?= e($url) ?>" target="_blank" rel="noopener" aria-label="<?= e($label) ?>"><i class="fa-brands <?= e($icon) ?>"></i></a>
            <?php endforeach; ?>
            <a href="admin/login.php" class="topbar-admin"><i class="fa-solid fa-user-shield" aria-hidden="true"></i> Admin</a>
        </div>
    </div>
</div>

<!-- ============ HEADER ============ -->
<header class="header" id="header">
    <div class="container header-inner">
        <a href="#home" class="logo">
            <img src="assets/img/logo.png" alt="<?= e(APP_NAME) ?>" width="400" height="126" class="logo-img">
        </a>

        <nav class="nav" id="nav" aria-label="Main navigation">
            <ul>
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#about">About Us</a></li>
                <li class="has-dropdown">
                    <a href="#standards">ISO Standards <i class="fa-solid fa-chevron-down"></i></a>
                    <ul class="dropdown">
                        <?php foreach ($standards as $s): ?>
                            <li><a href="#standards"><?= e($s['code']) ?> – <?= e($s['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="has-dropdown">
                    <a href="#services">Our Services <i class="fa-solid fa-chevron-down"></i></a>
                    <ul class="dropdown">
                        <?php foreach ($services as $s): ?>
                            <li><a href="#services"><?= e($s['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li><a href="#process">Process</a></li>
                <li><a href="#faq">FAQ</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <a href="#inquiry" class="btn btn-primary nav-cta-mobile">Get a Quote <i class="fa-solid fa-arrow-right"></i></a>
            <a href="admin/login.php" class="nav-admin-mobile"><i class="fa-solid fa-user-shield" aria-hidden="true"></i> Admin Login</a>
        </nav>

        <a href="#inquiry" class="btn btn-primary header-cta">Get a Quote <i class="fa-solid fa-arrow-right"></i></a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<main>
<!-- ============ HERO ============ -->
<section class="hero" id="home">
    <div class="hero-bg" aria-hidden="true"><span class="hb-blur"></span><span class="hb-photo"></span><span class="hb-shade"></span></div>
    <div class="container hero-inner">
        <div class="hero-copy reveal">
            <span class="eyebrow">ISO Certification Services</span>
            <h1>Achieve Global Standards<br>with <span class="accent">Gitchia</span></h1>
            <p>Get certified, build trust and grow your business with our professional ISO certification services.</p>
            <div class="hero-actions">
                <a href="#inquiry" class="btn btn-hero">Start Your Journey <i class="fa-solid fa-arrow-right"></i></a>
                <a href="https://www.youtube.com/@gitchia" target="_blank" rel="noopener" class="btn btn-hero-outline"><i class="fa-regular fa-circle-play"></i> Watch Video</a>
            </div>
            <ul class="hero-stats">
                <?php foreach ($heroStats as $s): ?>
                    <li>
                        <i class="fa-solid <?= e($s['icon']) ?>" aria-hidden="true"></i>
                        <span><strong><?= e($s['value']) ?></strong><small><?= e($s['label']) ?></small></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<!-- ============ ABOUT ============ -->
<section class="section about-section" id="about">
    <div class="container">
        <div class="about">
            <div class="about-copy reveal">
                <h2>About <span class="accent">Gitchia</span></h2>
                <p class="about-tagline">Your Trusted Partner in ISO Certification and Quality Assurance</p>
                <span class="about-rule" aria-hidden="true"></span>
                <p class="about-lead"><strong>Gitchia Institute of Global Certification</strong> is a leading international <strong>certification body</strong>, dedicated to helping businesses achieve excellence through globally recognized ISO standards. With a commitment to quality, integrity and professionalism, we empower organizations to build trust, improve performance and grow sustainably.</p>
                <ul class="about-points">
                    <li>
                        <span class="ap-icon"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
                        <span><strong>Global Recognition</strong><small>Certificates accepted worldwide</small></span>
                    </li>
                    <li>
                        <span class="ap-icon"><i class="fa-solid fa-handshake" aria-hidden="true"></i></span>
                        <span><strong>Expert Support</strong><small>Professional guidance at every step</small></span>
                    </li>
                    <li>
                        <span class="ap-icon"><i class="fa-solid fa-award" aria-hidden="true"></i></span>
                        <span><strong>Commitment to Quality</strong><small>Upholding the highest standards</small></span>
                    </li>
                </ul>
                <a href="#why" class="btn btn-primary">Learn More <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="about-media reveal">
                <figure class="about-photo">
                    <img src="assets/img/about-iso.jpg" alt="ISO certification: business professional holding a glowing ISO globe beside a framed certificate" width="720" height="540">
                </figure>
                <ul class="about-stats">
                    <?php foreach ($heroStats as $s): ?>
                        <li>
                            <i class="fa-solid <?= e($s['icon']) ?>" aria-hidden="true"></i>
                            <span><strong><?= e($s['value']) ?></strong><small><?= e($s['label']) ?></small></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ============ ISO STANDARDS ============ -->
<?php
// Plaque wording + icons exactly as in "our iso standards" reference
$plaques = [
    'ISO 9001'      => ['Quality Management Systems',              'fa-award'],
    'ISO 14001'     => ['Environmental Management Systems',        'fa-leaf'],
    'ISO 45001'     => ['Occupational Health &amp; Safety Management', 'fa-helmet-safety'],
    'ISO 22000'     => ['Food Safety Management Systems',          'fa-utensils'],
    'ISO/IEC 27001' => ['Information Security Management',         'fa-lock'],
];
$isoMark = '<svg class="iso-mark" viewBox="0 0 120 96" aria-hidden="true"><g fill="none" stroke="#1e2533" stroke-width="2.4"><circle cx="60" cy="48" r="42"/><ellipse cx="60" cy="48" rx="19" ry="42"/><path d="M18 48h84M26 27h68M26 69h68M60 6v84"/></g><text x="60" y="61" text-anchor="middle" font-family="Arial Black, Arial, sans-serif" font-weight="900" font-size="36" fill="#1e2533" stroke="#ffffff" stroke-width="9" paint-order="stroke" stroke-linejoin="round">ISO</text></svg>';
?>
<section class="standards-section" id="standards">
    <div class="standards-bg" aria-hidden="true"></div>
    <div class="container standards">
        <div class="std-head reveal">
            <span class="std-globe" aria-hidden="true"><i class="fa-solid fa-globe"></i></span>
            <h2>Our <span class="accent">ISO Standards</span></h2>
            <p class="std-sub"><span>International Standards for a Better, Safer and More Sustainable Future</span></p>
        </div>
        <div class="plaques">
            <?php foreach ($standards as $i => $s):
                [$label, $icon] = $plaques[$s['code']] ?? [e($s['title']), $s['icon']];
                $num = preg_replace('/^ISO(\/IEC)?\s*/', '', $s['code']) . ':' . $s['year']; ?>
                <article class="plaque reveal" style="--d: <?= $i * 80 ?>ms" title="<?= e($s['code'] . ' – ' . $s['text']) ?>">
                    <div class="plaque-glass">
                        <?= $isoMark ?>
                        <h3><span class="visually-hidden"><?= e($s['code']) ?> </span><?= e($num) ?></h3>
                        <p><?= $label ?></p>
                        <div class="plaque-foot"><i class="fa-solid <?= e($icon) ?>" aria-hidden="true"></i></div>
                    </div>
                    <span class="plaque-base" aria-hidden="true"></span>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="std-band">
        <ul class="container">
            <li><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Global Recognition</li>
            <li><i class="fa-solid fa-handshake" aria-hidden="true"></i> Expert Support</li>
            <li><i class="fa-solid fa-award" aria-hidden="true"></i> Commitment to Quality</li>
        </ul>
    </div>
</section>

<!-- ============ SERVICES ============ -->
<?php
// Service cards: wording + photos as in the "our services" reference
$serviceCards = [
    ['certification', 'Certification',    'fa-award',          'Get internationally recognized ISO certification for your business.', 'Hand stamping a CERTIFIED seal on a document'],
    ['training',      'Training',         'fa-users',          'Enhance your skills with expert-led training programs.',              'Trainer presenting to a professional class'],
    ['inspection',    'Inspection',       'fa-magnifying-glass', 'Ensure compliance with professional inspection services.',          'Inspector in a hard hat with a clipboard in a factory'],
    ['consulting',    'Consulting',       'fa-people-group',   'Get expert advice for sustainable business growth.',                  'Consultants reviewing business charts at a laptop'],
    ['auditing',      'Auditing',         'fa-shield-halved',  'Independent audits for transparency and compliance.',                 'Hand holding a glowing shield with a check mark'],
    ['global',        'Global Assurance', 'fa-globe',          'Building trust across borders with global standards.',                'Glowing globe with worldwide network connections'],
];
?>
<section class="services-section" id="services">
    <div class="services-bg" aria-hidden="true"></div>
    <div class="container services">
        <div class="svc-head reveal">
            <span class="std-globe" aria-hidden="true"><i class="fa-solid fa-globe"></i></span>
            <h2>Our <span class="accent">Services</span></h2>
            <p class="svc-sub">Comprehensive Certification and Quality Assurance Solutions</p>
            <span class="svc-rule" aria-hidden="true"></span>
        </div>
        <div class="svc-grid">
            <?php foreach ($serviceCards as $i => [$key, $title, $icon, $text, $alt]): ?>
                <article class="svc-card reveal" style="--d: <?= $i * 80 ?>ms">
                    <figure class="svc-photo"><img src="assets/img/svc-<?= e($key) ?>.jpg"<?= $key === 'certification' ? ' style="object-position: 88% center"' : '' ?> alt="<?= e($alt) ?>" width="356" height="352" loading="lazy"></figure>
                    <div class="svc-body">
                        <span class="svc-icon"><i class="fa-solid <?= e($icon) ?>" aria-hidden="true"></i></span>
                        <h3><?= e($title) ?></h3>
                        <p><?= e($text) ?></p>
                        <a href="#inquiry" class="svc-link">Learn More <i class="fa-solid fa-arrow-right" aria-hidden="true"></i><span class="visually-hidden"> about <?= e($title) ?></span></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="svc-band">
        <div class="container svc-band-inner">
            <img src="assets/img/logo.png" alt="<?= e(APP_NAME) ?>" width="400" height="126" class="svc-band-logo" loading="lazy">
            <p>Your Partner in Quality, Compliance and Excellence</p>
            <a href="#inquiry" class="btn svc-band-btn">Get in Touch <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ============ WHY CHOOSE US ============ -->
<?php
// Why Choose Us: wording + icons as in the "why choose us" reference
$whyCards = [
    'left' => [
        ['fa-award',      'International Standards', 'Comprehensive ISO solutions that meet global benchmarks.'],
        ['fa-users',      'Expert Team',             'A team of certified professionals with years of experience.'],
        ['fa-handshake',  'Trusted &amp; Reliable',  'A long-standing reputation for quality and integrity.'],
    ],
    'right' => [
        ['fa-clock',      'Timely Support',          'Dedicated support at every step of your certification journey.'],
        ['fa-lightbulb',  'Tailored Solutions',      'Customized services to fit your business needs.'],
        ['fa-chart-line', 'Commitment to Quality',   'Helping you achieve excellence and drive sustainable growth.'],
    ],
];
?>
<section class="why-section" id="why">
    <div class="why-bg" aria-hidden="true"></div>
    <div class="container why-wrap">
        <div class="svc-head reveal">
            <span class="std-globe" aria-hidden="true"><i class="fa-solid fa-globe"></i></span>
            <h2>Why <span class="accent">Choose Us</span></h2>
            <p class="svc-sub">Your Trusted Partner for Global Certification and Quality Assurance</p>
            <span class="svc-rule" aria-hidden="true"></span>
        </div>
        <div class="why-grid">
            <?php foreach (['left', 'right'] as $side): ?>
                <ul class="why-col why-<?= $side ?>">
                    <?php foreach ($whyCards[$side] as $i => [$icon, $title, $text]): ?>
                        <li class="why-card reveal" style="--d: <?= $i * 90 ?>ms">
                            <span class="why-icon"><i class="fa-solid <?= e($icon) ?>" aria-hidden="true"></i></span>
                            <span class="why-text"><strong><?= $title ?></strong><small><?= e($text) ?></small></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>
            <figure class="why-shield reveal">
                <img src="assets/img/why-shield-podium.jpg" alt="Gitchia Institute of Global Certification shield on a podium" width="892" height="830" loading="lazy">
            </figure>
        </div>
    </div>
    <div class="why-band">
        <p class="container"><span>Quality Today</span><i aria-hidden="true">&bull;</i><span>Success Tomorrow</span></p>
    </div>
</section>

<!-- ============ CERTIFICATION PROCESS ============ -->
<?php
// 6 steps: wording + icons as in the "certification process" reference
$procSteps = [
    ['fa-clipboard-list',    'Consultation',   'Discuss your needs and understand your requirements.'],
    ['fa-file-pen',          'Application',    'Submit your application with relevant details.'],
    ['fa-magnifying-glass',  'Assessment',     'Our experts review your systems and processes.'],
    ['fa-gear',              'Implementation', 'Get guidance to meet the required standards.'],
    ['fa-shield-halved',     'Certification',  'Receive your official ISO certificate.'],
    ['fa-arrows-rotate',     'Surveillance',   'Ongoing support and regular audits for continued compliance.'],
];
?>
<section class="process-section" id="process">
    <div class="process-bg" aria-hidden="true"></div>
    <div class="container process">
        <div class="proc-top">
            <div class="proc-copy reveal">
                <h2>Certification <span class="accent">Process</span></h2>
                <p class="proc-tagline">A Simple, Transparent and Professional Journey</p>
                <span class="about-rule" aria-hidden="true"></span>
                <p class="proc-lead">At Gitchia, we make the certification process easy and efficient, helping you achieve international standards with confidence.</p>
            </div>
            <figure class="proc-photo reveal">
                <img src="assets/img/process-stamp.jpg" alt="Hand stamping CERTIFIED on a document beside a glowing ISO globe" width="1250" height="676" loading="lazy">
            </figure>
        </div>

        <ol class="proc-steps">
            <?php foreach ($procSteps as $i => [$icon, $title, $text]): ?>
                <li class="proc-step reveal" style="--d: <?= $i * 80 ?>ms">
                    <span class="ps-num"><?= $i + 1 ?></span>
                    <span class="ps-circle"><i class="fa-solid <?= e($icon) ?>" aria-hidden="true"></i></span>
                    <strong class="ps-label"><?= e($title) ?></strong>
                    <p><?= e($text) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>

        <div class="proc-more">
            <button type="button" class="btn btn-outline" id="toggleProcess" aria-expanded="false" aria-controls="fullProcess">
                <span>View Full Process</span> <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
            <ol class="full-process" id="fullProcess" hidden>
                <?php foreach ($process as $i => $p): ?>
                    <li><span><?= $i + 1 ?></span><div><strong><?= e($p['title']) ?></strong><p><?= e($p['text']) ?></p></div></li>
                <?php endforeach; ?>
            </ol>
    </div>
    <div class="proc-band">
        <div class="container proc-band-inner">
            <ul>
                <li><i class="fa-solid fa-globe" aria-hidden="true"></i> International Standards</li>
                <li><i class="fa-solid fa-handshake" aria-hidden="true"></i> Expert Support</li>
                <li><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Trusted &amp; Reliable</li>
                <li><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Continuous Improvement</li>
            </ul>
            <a href="#inquiry" class="btn svc-band-btn">Start Your Certification Journey <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ============ GOOGLE REVIEWS (verbatim from gitchia.com / Google Business Profile) ============ -->
<?php
$gIcon = '<svg class="g-icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/></svg>';
$reviewCard = static function (array $r, bool $dupe) use ($gIcon): string {
    $stars = str_repeat('<i class="fa-solid fa-star" aria-hidden="true"></i>', (int) $r['stars']);
    return '<article class="rv-card"' . ($dupe ? ' aria-hidden="true"' : '') . '>'
        . '<header class="rv-top"><span class="rv-avatar" style="background:' . e($r['color']) . '">' . e($r['initials']) . '</span>'
        . '<span class="rv-who"><strong>' . e($r['name']) . '</strong><small>' . e($r['desig']) . '</small></span>' . $gIcon . '</header>'
        . '<div class="rv-stars" aria-label="' . (int) $r['stars'] . ' out of 5 stars">' . $stars . '<span class="rv-verified"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Verified</span></div>'
        . '<p class="rv-text">' . nl2br(e($r['text'])) . '</p>'
        . '<footer class="rv-foot"><span>Google Business Review</span><b>' . number_format((float) $r['stars'], 1) . ' / 5.0</b></footer>'
        . '</article>';
};
?>
<section class="reviews-section" id="reviews" aria-labelledby="reviewsTitle">
    <div class="container">
        <div class="rv-head reveal">
            <div>
                <span class="std-globe" aria-hidden="true"><i class="fa-brands fa-google"></i></span>
                <h2 id="reviewsTitle">Real Feedback from Our <span class="accent">Clients &amp; Partners</span></h2>
                <p>Genuine reviews shared on Google Business Profile by organizations, compliance officers, and professionals certified and trained through Gitchia Institute of Global Certification.</p>
            </div>
            <div class="rv-badge">
                <div class="rv-score">
                    <strong><?= e(GOOGLE_RATING) ?></strong>
                    <span class="rv-score-stars" aria-hidden="true"><?= str_repeat('<i class="fa-solid fa-star"></i>', 5) ?></span>
                    <small><?= $gIcon ?> Google Rating</small>
                </div>
                <div class="rv-badge-actions">
                    <a href="<?= e(GOOGLE_REVIEWS_URL) ?>" target="_blank" rel="noopener" class="btn rv-btn-google"><i class="fa-brands fa-google" aria-hidden="true"></i> View on Google</a>
                    <a href="<?= e(GOOGLE_REVIEWS_URL) ?>" target="_blank" rel="noopener" class="rv-write">Write a Review <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="rv-marquee" id="rvMarquee">
        <div class="rv-row" style="--rv-dur: <?= count($reviews) * 7 ?>s">
            <div class="rv-track">
                <?php foreach ($reviews as $r) echo $reviewCard($r, false); ?>
                <?php foreach ($reviews as $r) echo $reviewCard($r, true); ?>
            </div>
        </div>
    </div>

    <div class="container rv-controls">
        <button type="button" class="rv-pause" id="rvPause" aria-pressed="false"><i class="fa-solid fa-pause" aria-hidden="true"></i> <span>Pause reviews</span></button>
        <span class="rv-count"><?= count($reviews) ?> verified Google reviews</span>
    </div>
</section>

<!-- ============ INQUIRY ============ -->
<section class="inquiry-section" id="inquiry">
    <div class="inquiry-bg" aria-hidden="true"></div>
    <div class="container inq-grid">
        <div class="inq-copy reveal">
            <h2>Submit Your <span class="accent">Inquiry</span></h2>
            <span class="about-rule" aria-hidden="true"></span>
            <p class="inq-lead">Have a question or need assistance?<br>Our team is here to help you.</p>
            <ul class="inq-features">
                <li><span><i class="fa-solid fa-headset" aria-hidden="true"></i></span>Expert Support</li>
                <li><span><i class="fa-solid fa-bolt" aria-hidden="true"></i></span>Quick Response</li>
                <li><span><i class="fa-solid fa-handshake" aria-hidden="true"></i></span>Dedicated Assistance</li>
            </ul>
            <p class="inq-tag"><i class="fa-regular fa-envelope" aria-hidden="true"></i><span>Let's Build a More<br>Certified and Quality-Focused Future Together</span></p>
        </div>

        <figure class="inq-photo reveal">
            <img src="assets/img/inquiry-support.jpg" alt="Smiling Gitchia support advisor wearing a headset" width="652" height="1170" loading="lazy">
        </figure>

        <div class="inquiry reveal">
            <h3 class="inq-tab"><i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Inquiry Form</h3>

            <div id="formAlert" class="form-alert<?= $success ? ' success show' : (!empty($formErrors) ? ' error show' : '') ?>" role="alert" aria-live="polite">
                <?php if ($success): ?>
                    <i class="fa-solid fa-circle-check"></i> <?= e($success) ?>
                <?php elseif (!empty($formErrors)): ?>
                    <i class="fa-solid fa-circle-exclamation"></i> <?= e($formErrors['_general'] ?? 'Please correct the highlighted fields.') ?>
                <?php endif; ?>
            </div>

            <form action="submit-inquiry.php" method="POST" id="inquiryForm" novalidate>
                <?= csrf_field() ?>
                <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

                <div class="form-stack">
                    <div class="field has-icon">
                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                        <input type="text" name="full_name" placeholder="Your Name *" aria-label="Your name" autocomplete="name" value="<?= $old('full_name') ?>" maxlength="100" required>
                        <?= $err('full_name') ?>
                    </div>
                    <div class="field has-icon">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <input type="email" name="email" placeholder="Your Email *" aria-label="Your email" autocomplete="email" value="<?= $old('email') ?>" maxlength="150" required>
                        <?= $err('email') ?>
                    </div>
                    <div class="field has-icon">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <input type="tel" name="phone" placeholder="Your Phone Number *" aria-label="Your phone number" autocomplete="tel" value="<?= $old('phone') ?>" maxlength="20" required>
                        <?= $err('phone') ?>
                    </div>
                    <div class="field has-icon">
                        <i class="fa-solid fa-briefcase" aria-hidden="true"></i>
                        <select name="service_type" aria-label="Select service">
                            <option value="">Select Service</option>
                            <?php foreach (SERVICE_OPTIONS as $o): ?>
                                <option value="<?= e($o) ?>"<?= $sel('service_type', $o) ?>><?= e($o) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= $err('service_type') ?>
                    </div>
                    <div class="field has-icon is-textarea">
                        <i class="fa-solid fa-comment-dots" aria-hidden="true"></i>
                        <textarea name="message" rows="3" placeholder="Your Message *" aria-label="Your message" maxlength="2000" required><?= $old('message') ?></textarea>
                        <?= $err('message') ?>
                    </div>
                </div>
                <button type="submit" class="btn btn-send" id="submitBtn">
                    <i class="fa-solid fa-paper-plane"></i> <span>Send Inquiry</span> <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
    <div class="proc-band inq-band">
        <div class="container">
            <ul>
                <li><i class="fa-solid fa-globe" aria-hidden="true"></i> Global Recognition</li>
                <li><i class="fa-solid fa-award" aria-hidden="true"></i> Expert Support</li>
                <li><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Trusted &amp; Reliable</li>
                <li><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Commitment to Quality</li>
            </ul>
        </div>
    </div>
</section>

<!-- ============ FAQ ============ -->
<section class="faq-section" id="faq">
    <div class="faq-bg" aria-hidden="true"></div>
    <div class="container faq-wrap">
        <div class="svc-head reveal">
            <h2>Frequently Asked <span class="accent">Questions</span></h2>
            <p class="svc-sub">Find quick answers to the most common questions about our services, certification process and more.</p>
            <span class="svc-rule" aria-hidden="true"></span>
        </div>
        <div class="faq-grid">
            <figure class="faq-visual reveal">
                <img src="assets/img/faq-visual.jpg" alt="FAQ speech bubble on a podium – Got questions? We're here to help!" width="1095" height="705" loading="lazy">
            </figure>
            <div class="faq-list">
                <div class="accordion">
                    <?php foreach ($faqs as $i => $f): ?>
                        <div class="acc-item<?= $i >= 6 ? ' acc-extra' : '' ?>">
                            <button type="button" class="acc-head" aria-expanded="false" aria-controls="faq-<?= $i ?>">
                                <span class="acc-icon"><i class="fa-solid <?= e($f['icon'] ?? 'fa-circle-question') ?>" aria-hidden="true"></i></span>
                                <span class="acc-q"><?= e($f['q']) ?></span>
                                <i class="fa-solid fa-chevron-down acc-chev" aria-hidden="true"></i>
                            </button>
                            <div class="acc-body" id="faq-<?= $i ?>"><p><?= e($f['a']) ?></p></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="faq-more" id="toggleFaq"><span>View All FAQs</span> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            </div>
        </div>
        <div class="faq-help reveal">
            <div class="fh-item fh-lead">
                <i class="fa-solid fa-headset" aria-hidden="true"></i>
                <span><strong>Need More Help?</strong><small>Our experts are just a call away.</small></span>
            </div>
            <a class="fh-item" href="tel:<?= e(preg_replace('/[^0-9+]/', '', CONTACT_PHONE)) ?>"><i class="fa-solid fa-phone" aria-hidden="true"></i> <?= e(CONTACT_PHONE) ?></a>
            <a class="fh-item" href="mailto:<?= e(CONTACT_EMAIL) ?>"><i class="fa-solid fa-envelope" aria-hidden="true"></i> <?= e(CONTACT_EMAIL) ?></a>
            <a href="#inquiry" class="btn svc-band-btn">Contact Us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>
</main>

<!-- ============ FOOTER ============ -->
<footer class="footer" id="contact">
    <div class="container">
        <div class="footer-cta">
            <div>
                <h2>Ready to Get <span>ISO Certified?</span></h2>
                <p>Talk to our certification experts and get a free, customized quotation.</p>
            </div>
            <div class="footer-cta-actions">
                <a href="#inquiry" class="btn footer-btn-light">Get a Free Quote <i class="fa-solid fa-arrow-right"></i></a>
                <a href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener" class="btn footer-btn-ghost"><i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp</a>
            </div>
        </div>

        <div class="footer-grid">
            <div class="footer-brand">
                <a href="#home" class="footer-logo"><img src="assets/img/logo.png" alt="<?= e(APP_NAME) ?>" width="400" height="126" loading="lazy"></a>
                <p>A leading international certification body helping organizations achieve excellence through globally recognized ISO standards.</p>
                <p class="tagline">Certify Today. Grow Tomorrow.</p>
                <div class="socials">
                    <?php foreach ($social as [$url, $icon, $label]): ?>
                        <a href="<?= e($url) ?>" target="_blank" rel="noopener" aria-label="<?= e($label) ?>"><i class="fa-brands <?= e($icon) ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <nav class="footer-col" aria-label="Quick links">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#standards">ISO Standards</a></li>
                    <li><a href="#why">Why Choose Us</a></li>
                    <li><a href="#process">Certification Process</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>
            </nav>
            <nav class="footer-col" aria-label="Our services">
                <h4>Our Services</h4>
                <ul class="footer-links">
                    <?php foreach (SERVICE_OPTIONS as $o): ?>
                        <li><a href="#services"><?= e($o) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <div class="footer-col">
                <h4>Contact Us</h4>
                <ul class="footer-contact">
                    <li><span class="fc-icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span><span><small>Call Us</small><a href="tel:<?= e($tel) ?>"><?= e(CONTACT_PHONE) ?></a></span></li>
                    <li><span class="fc-icon"><i class="fa-solid fa-mobile-screen" aria-hidden="true"></i></span><span><small>Mobile / WhatsApp</small><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', CONTACT_PHONE_ALT)) ?>"><?= e(CONTACT_PHONE_ALT) ?></a></span></li>
                    <li><span class="fc-icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span><span><small>Email Us</small><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></span></li>
                    <li><span class="fc-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><span><small>Visit Us</small>Johar Town, Lahore, Pakistan</span></li>
                    <li><span class="fc-icon"><i class="fa-solid fa-clock" aria-hidden="true"></i></span><span><small>Working Hours</small><?= e(CONTACT_HOURS) ?></span></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <span>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. All Rights Reserved.</span>
            <span class="footer-legal"><a href="#">Privacy Policy</a><a href="#">Terms &amp; Conditions</a></span>
        </div>
    </div>
</footer>

<a href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>" class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>

<script src="assets/js/main.js"></script>
</body>
</html>
