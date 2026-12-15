<?php
/**
 * Landing page content, rendered dynamically by index.php.
 */

declare(strict_types=1);

$standards = [
    [
        'code'  => 'ISO 9001',
        'year'  => '2015',
        'title' => 'Quality Management System',
        'short' => 'Quality Management',
        'icon'  => 'fa-globe',
        'text'  => 'Build consistent processes, improve customer satisfaction and drive continual improvement across your organization.',
    ],
    [
        'code'  => 'ISO 14001',
        'year'  => '2015',
        'title' => 'Environmental Management System',
        'short' => 'Environmental Management',
        'icon'  => 'fa-leaf',
        'text'  => 'Reduce your environmental footprint, meet legal obligations and demonstrate commitment to sustainability.',
    ],
    [
        'code'  => 'ISO 45001',
        'year'  => '2018',
        'title' => 'Occupational Health & Safety',
        'short' => 'Occupational Health & Safety',
        'icon'  => 'fa-helmet-safety',
        'text'  => 'Protect your workforce, prevent workplace incidents and create a safer, healthier working environment.',
    ],
    [
        'code'  => 'ISO 22000',
        'year'  => '2018',
        'title' => 'Food Safety Management System',
        'short' => 'Food Safety Management',
        'icon'  => 'fa-utensils',
        'text'  => 'Control food safety hazards across the supply chain and earn the trust of consumers and regulators.',
    ],
    [
        'code'  => 'ISO/IEC 27001',
        'year'  => '2022',
        'title' => 'Information Security Management',
        'short' => 'Information Security',
        'icon'  => 'fa-shield-halved',
        'text'  => 'Safeguard sensitive data, manage cyber risks and prove your security posture to clients and partners.',
    ],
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

// First 6 = exactly as in the FAQ reference picture (shown by default); the rest open with "View All FAQs".
$faqs = [
    [
        'icon' => 'fa-award',
        'q' => 'What is ISO Certification?',
        'a' => 'ISO certification is independent confirmation that your management system meets the requirements of an international standard. It builds customer trust, improves efficiency, helps you win tenders and opens access to international markets.',
    ],
    [
        'icon' => 'fa-clock',
        'q' => 'How long does the certification process take?',
        'a' => 'Timelines depend on the size of your organization, the standard and how ready your system is. Many organizations complete the process within a few weeks to a few months. We confirm a clear timeline in your quotation.',
    ],
    [
        'icon' => 'fa-users',
        'q' => 'Who can apply for ISO certification?',
        'a' => 'Any organization can apply, whatever its size or industry: small businesses, large enterprises, manufacturers, service providers, educational institutions and public bodies.',
    ],
    [
        'icon' => 'fa-file-lines',
        'q' => 'What are the benefits of ISO certification?',
        'a' => 'ISO certification improves quality and efficiency, builds trust with customers and partners, helps you win tenders and enter international markets, and shows your commitment to recognized standards.',
    ],
    [
        'icon' => 'fa-headset',
        'q' => 'Do you provide training as well?',
        'a' => 'Yes. Alongside certification and auditing, we offer expert-led training programs that help your team understand ISO requirements and prepare for certification.',
    ],
    [
        'icon' => 'fa-globe',
        'q' => 'How can I get started?',
        'a' => 'Submit the inquiry form or call us. Our team will discuss your needs and send you a customized proposal with a clear timeline.',
    ],
    [
        'icon' => 'fa-scale-balanced',
        'q' => 'Is ISO certification mandatory?',
        'a' => 'ISO certification is generally voluntary, but many clients, government tenders, export markets and regulators require or strongly prefer certified suppliers. It is often a key requirement for winning contracts.',
    ],
    [
        'icon' => 'fa-money-bill-wave',
        'q' => 'How much does it cost?',
        'a' => 'Fees depend on the standard, the number of employees, sites and the scope of certification. Submit the inquiry form and we will send you a transparent, customized quotation.',
    ],
    [
        'icon' => 'fa-calendar-check',
        'q' => 'How long is an ISO certificate valid?',
        'a' => 'An ISO certificate is valid for three years, subject to successful annual surveillance audits in Year 1 and Year 2. A re-certification audit is conducted before the end of the third year.',
    ],
    [
        'icon' => 'fa-laptop',
        'q' => 'Can audits be conducted remotely?',
        'a' => 'Yes. Depending on the standard and scope, Stage 1 and parts of Stage 2 audits can be conducted remotely or as a combination of on-site and remote assessment.',
    ],
    [
        'icon' => 'fa-layer-group',
        'q' => 'Can I get certified for more than one standard at the same time?',
        'a' => 'Yes. Integrated audits (for example ISO 9001, ISO 14001 and ISO 45001 together) save time and cost by assessing common requirements once.',
    ],
    [
        'icon' => 'fa-circle-check',
        'q' => 'How can my clients verify our certificate?',
        'a' => 'Every certificate carries a unique ID, and certified client details are published on our online Global Verification Registry, so anyone can confirm its authenticity.',
    ],
];
