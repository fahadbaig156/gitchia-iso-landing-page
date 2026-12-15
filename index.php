<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/content.php';

// Repopulate form after a failed (non-JS) submission
$formErrors = flash('form_errors') ?? [];
$oldData    = flash('form_old') ?? [];
$success    = flash('form_success');

$old = fn(string $k): string => e($oldData[$k] ?? '');
$sel = fn(string $k, string $v): string => (($oldData[$k] ?? '') === $v) ? ' selected' : '';
$err = fn(string $k): string => isset($formErrors[$k])
    ? '<small class="field-error">' . e($formErrors[$k]) . '</small>'
    : '';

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
                <a href="#why-certification" class="btn btn-hero-outline" data-play-video><i class="fa-regular fa-circle-play"></i> Watch Video</a>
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
                <a href="#standards" class="btn btn-primary">Learn More <i class="fa-solid fa-arrow-right"></i></a>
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
<section class="standards-section" id="standards">
    <div class="standards-bg" aria-hidden="true"></div>
    <div class="container standards">
        <div class="std-head reveal">
            <span class="std-globe" aria-hidden="true"><i class="fa-solid fa-globe"></i></span>
            <h2>Our <span class="accent">ISO Standards</span></h2>
            <p class="std-sub"><span>International Standards for a Better, Safer and More Sustainable Future</span></p>
        </div>
        <div class="std-grid">
            <?php foreach ($standards as $i => $s): ?>
                <article class="std-card reveal" style="--d: <?= ($i % 4) * 70 ?>ms">
                    <figure class="std-photo">
                        <span class="std-img"><img src="assets/img/std-<?= e($s['img']) ?>.jpg" alt="<?= e($s['code'] . ' ' . $s['title']) ?>" width="900" height="600" loading="lazy" decoding="async"></span>
                        <span class="std-icon"><i class="fa-solid <?= e($s['icon']) ?>" aria-hidden="true"></i></span>
                    </figure>
                    <div class="std-body">
                        <span class="std-code"><?= e($s['code']) ?><?= $s['year'] !== '' ? '<small>:' . e($s['year']) . '</small>' : '' ?></span>
                        <h3><?= e($s['title']) ?></h3>
                        <p><?= e($s['text']) ?></p>
                    </div>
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

<!-- ============ CERTIFICATION PROCESS ============ -->
<?php
// One icon per step of the full 12-step process ($process in includes/content.php)
$procIcons = ['fa-file-pen', 'fa-magnifying-glass', 'fa-file-signature', 'fa-file-invoice', 'fa-calendar-check', 'fa-clipboard-check',
              'fa-screwdriver-wrench', 'fa-scale-balanced', 'fa-certificate', 'fa-globe', 'fa-arrows-rotate', 'fa-award'];
?>
<!-- ============ VIDEO: WHY CERTIFICATION ============ -->
<section class="video-section" id="why-certification">
    <div class="container vs-grid">
        <div class="vs-copy reveal">
            <span class="eyebrow vs-eyebrow">Watch &amp; Learn</span>
            <h2>Why <span class="accent">Certification</span> Matters</h2>
            <span class="about-rule" aria-hidden="true"></span>
            <p class="vs-lead">A good product is not enough on its own. Without the right certifications, buyers hesitate, tenders slip away and export doors stay closed. See how Gitchia helps businesses earn trust and grow.</p>
            <ul class="vs-points">
                <li><span><i class="fa-solid fa-handshake" aria-hidden="true"></i></span>Win the trust of buyers and customers</li>
                <li><span><i class="fa-solid fa-earth-asia" aria-hidden="true"></i></span>Enter export markets with recognised certificates</li>
                <li><span><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>Beat competitors and lead your market</li>
            </ul>
            <a href="#inquiry" class="btn btn-primary">Book a Free Strategy Call <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="vs-media reveal">
            <div class="vs-phone">
                <video id="whyVideo" src="assets/video/gitchia-intro-en.mp4" poster="assets/img/video-poster.jpg" preload="none" playsinline width="720" height="1280" aria-label="Why certification matters – Gitchia Institute video"></video>
                <button type="button" class="vs-play" id="whyPlay" aria-label="Play video"><i class="fa-solid fa-play" aria-hidden="true"></i></button>
            </div>
        </div>
    </div>
</section>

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

        <ol class="proc-grid">
            <?php foreach ($process as $i => $p): ?>
                <li class="proc-card reveal" style="--d: <?= ($i % 4) * 70 ?>ms">
                    <div class="pc-top">
                        <span class="pc-icon"><i class="fa-solid <?= e($procIcons[$i] ?? 'fa-circle-check') ?>" aria-hidden="true"></i></span>
                        <span class="pc-num" aria-hidden="true"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    </div>
                    <h3><span class="visually-hidden">Step <?= $i + 1 ?>: </span><?= e($p['title']) ?></h3>
                    <p><?= e($p['text']) ?></p>
                </li>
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
                    <?php $pc = $oldData['phone_country'] ?? 'PK'; if (!isset(PHONE_COUNTRIES[$pc])) $pc = 'PK'; ?>
                    <div class="field phone-field">
                        <div class="phone-row">
                            <select name="phone_country" id="phoneCountry" class="phone-country" aria-label="Country">
                                <?php foreach (PHONE_COUNTRIES as $code => [$cName, $dial, $min, $max]): ?>
                                    <option value="<?= e($code) ?>" data-dial="<?= e($dial) ?>" data-min="<?= $min ?>" data-max="<?= $max ?>" data-name="<?= e($cName) ?>"<?= $pc === $code ? ' selected' : '' ?>><?= e($cName) ?> (+<?= e($dial) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                            <span class="phone-input">
                                <span class="phone-dial" id="phoneDial" aria-hidden="true">+<?= e(PHONE_COUNTRIES[$pc][1]) ?></span>
                                <input type="tel" name="phone" id="phoneInput" inputmode="numeric" placeholder="Your Phone Number *" aria-label="Your phone number" aria-describedby="phoneHint" autocomplete="tel-national" value="<?= $old('phone') ?>" maxlength="20" required>
                            </span>
                        </div>
                        <small class="phone-hint" id="phoneHint"><?= e(PHONE_COUNTRIES[$pc][0]) ?>: <?= PHONE_COUNTRIES[$pc][2] === PHONE_COUNTRIES[$pc][3] ? PHONE_COUNTRIES[$pc][2] : PHONE_COUNTRIES[$pc][2] . '–' . PHONE_COUNTRIES[$pc][3] ?> digits</small>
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

</main>


<script src="assets/js/main.js"></script>
</body>
</html>
