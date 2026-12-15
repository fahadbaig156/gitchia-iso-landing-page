<?php
/**
 * Landing page content, rendered dynamically by index.php.
 */

declare(strict_types=1);

// All ISO standards certified by Gitchia (as listed on gitchia.com / gitchia.online), with the photo gitchia.com uses for each
$standards = [
    ['code' => 'ISO 9001',        'year' => '2015', 'img' => '9001',  'icon' => 'fa-award',            'title' => 'Quality Management System',                  'text' => 'Show your commitment to quality, international compliance and continuous operational improvement.'],
    ['code' => 'ISO 14001',       'year' => '2015', 'img' => '14001', 'icon' => 'fa-leaf',             'title' => 'Environmental Management System',            'text' => 'Reduce your environmental impact, meet legal compliance and demonstrate ecological responsibility.'],
    ['code' => 'ISO 45001',       'year' => '2018', 'img' => '45001', 'icon' => 'fa-helmet-safety',    'title' => 'Occupational Health & Safety',               'text' => 'Protect your workforce, prevent workplace injuries and ensure occupational safety excellence.'],
    ['code' => 'ISO 22000',       'year' => '2018', 'img' => '22000', 'icon' => 'fa-utensils',         'title' => 'Food Safety Management (incl. FSSC 22000)',  'text' => 'Ensure farm-to-fork food hygiene, satisfy food safety regulations and secure export certifications.'],
    ['code' => 'ISO/IEC 27001',   'year' => '2022', 'img' => '27001', 'icon' => 'fa-lock',             'title' => 'Information Security Management',            'text' => 'Protect corporate data, secure client information and meet international cybersecurity requirements.'],
    ['code' => 'ISO 13485',       'year' => '2016', 'img' => '13485', 'icon' => 'fa-heart-pulse',      'title' => 'Medical Devices Quality Management',         'text' => 'Ensure regulatory compliance for medical device manufacturing, surgical instruments and medical software.'],
    ['code' => 'ISO 21001',       'year' => '2025', 'img' => '21001', 'icon' => 'fa-graduation-cap',   'title' => 'Educational Organizations Management',       'text' => 'A recognized quality framework for universities, schools, academies and training providers.'],
    ['code' => 'ISO 50001',       'year' => '2018', 'img' => '50001', 'icon' => 'fa-bolt',             'title' => 'Energy Management System',                   'text' => 'Optimize energy efficiency, lower utility overheads and meet corporate ESG commitments.'],
    ['code' => 'ISO 20121',       'year' => '2024', 'img' => '20121', 'icon' => 'fa-calendar-check',   'title' => 'Event Sustainability Management',            'text' => 'Integrate sustainability across corporate events, summits, exhibitions and festivals.'],
    ['code' => 'ISO/UNDP 53001',  'year' => '',     'img' => '53001', 'icon' => 'fa-earth-asia',       'title' => 'SDG Management System',                      'text' => 'Align governance, strategy and ESG targets with the 17 UN Sustainable Development Goals.'],
    ['code' => 'ISO/IEC 20000-1', 'year' => '2018', 'img' => '20000', 'icon' => 'fa-server',           'title' => 'IT Service Management',                      'text' => 'Align IT services with business goals, ensure SLA compliance and resolve incidents efficiently.'],
    ['code' => 'ISO 55001',       'year' => '2024', 'img' => '55001', 'icon' => 'fa-boxes-stacked',    'title' => 'Asset Management System',                    'text' => 'Maximize asset performance, balance lifecycle costs and extend the life of critical assets.'],
    ['code' => 'ISO/IEC 42001',   'year' => '2023', 'img' => '42001', 'icon' => 'fa-robot',            'title' => 'Artificial Intelligence Management',         'text' => 'Ethical AI governance, risk management, model transparency and regulatory compliance.'],
    ['code' => 'ISO 14877',       'year' => '',     'img' => '14877', 'icon' => 'fa-user-shield',      'title' => 'Protective Clothing for Abrasive Blasting',  'text' => 'Safety requirements and test methods for protective suits, hoods and gloves used in abrasive blasting.'],
];

$services = [
    [
        'icon'   => 'fa-award',
        'title'  => 'Certification',
        'short'  => 'Get internationally recognized certification for your business.',
        'text'   => 'Independent third-party certification of management systems against international ISO standards, with globally recognized certificates.',
        'points' => ['Stage 1 & Stage 2 audits', 'Accredited certificates', 'Online verification registry'],
    ],
    [
        'icon'   => 'fa-person-chalkboard',
        'title'  => 'Training',
        'short'  => 'Enhance skills with our expert training programs.',
        'text'   => 'Professional courses that build in-house competence, from awareness programs to Lead Auditor and Internal Auditor qualifications.',
        'points' => ['Lead Auditor courses', 'Internal Auditor training', 'Awareness workshops'],
    ],
    [
        'icon'   => 'fa-magnifying-glass-chart',
        'title'  => 'Auditing',
        'short'  => 'Ensure compliance with professional audits.',
        'text'   => 'Gap analysis, surveillance and re-certification audits by qualified auditors to keep your system effective and compliant.',
        'points' => ['Gap analysis', 'Annual surveillance audits', 'Re-certification audits'],
    ],
];

$process = [
    ['title' => 'Application Submission',            'text' => 'Submit your formal certification application along with organization scope and standard criteria.'],
    ['title' => 'Application Review',                'text' => 'Detailed technical review of application data to assess conformity requirements and audit feasibility.'],
    ['title' => 'Proposal & Contract Signing',       'text' => 'Finalize the certification proposal, scope agreement, and formal contract signing.'],
    ['title' => 'Invoicing',                         'text' => 'Transparent fee invoicing and formal confirmation of audit lifecycle scheduling.'],
    ['title' => 'Audit Planning',                    'text' => 'Audit itinerary preparation, assigning qualified lead auditors, and scheduling dates.'],
    ['title' => 'Stage 1 & Stage 2 Audit',           'text' => 'Stage 1 documentation review followed by Stage 2 comprehensive on-site or remote audit.'],
    ['title' => 'NCR Closing',                       'text' => 'Review of corrective action plans, non-conformance closing, and verification of evidence.'],
    ['title' => 'Certification Decision',            'text' => 'Independent evaluation by the technical certification committee for final approval.'],
    ['title' => 'Certificate Issuance',              'text' => 'Official issuance and delivery of accredited international certificate with unique ID.'],
    ['title' => 'Client Details on Portal',          'text' => 'Publishing verified organization details onto the online Global Verification Registry.'],
    ['title' => 'Annual Surveillance (Year 1 & 2)',  'text' => 'Scheduled Year 1 and Year 2 surveillance audits to maintain certification validity.'],
    ['title' => 'Re-Certification (Every 3 Years)',  'text' => 'Comprehensive renewal audit every 3 years for continuous excellence and compliance.'],
];

/* Hero stats strip */
$heroStats = [
    ['icon' => 'fa-trophy',          'value' => '20+',   'label' => 'Years of Excellence'],
    ['icon' => 'fa-globe',           'value' => '5000+', 'label' => 'Satisfied Clients'],
    ['icon' => 'fa-shield-halved',   'value' => '100%',  'label' => 'Trusted Certification'],
];
