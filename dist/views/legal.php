<?php
declare(strict_types=1);

$legalPages = [
    'privacy' => [
        'eyebrow' => 'Your information',
        'title' => 'Privacy Policy',
        'intro' => 'This policy explains how Sai Prateek Constructions handles information you share through this website or when contacting our team.',
        'sections' => [
            ['Information we collect', 'We may collect your name, phone number, email address, project location, service requirements, and any information you include in an enquiry. Basic technical information may also be recorded by the hosting service for security and reliability.'],
            ['How we use it', 'We use enquiry information to respond to you, understand your project requirements, prepare proposals, provide services, maintain business records, and improve our customer experience.'],
            ['Sharing and retention', 'We do not sell personal information. Information may be shared with service providers or professional advisers only where needed to operate the business, comply with law, or deliver an agreed service. We retain records only as long as reasonably necessary.'],
            ['Your choices', 'You may ask us to correct or delete information that you have provided, subject to legal and contractual record-keeping requirements. You can also ask us not to contact you for marketing purposes.'],
        ],
    ],
    'terms' => [
        'eyebrow' => 'Website use',
        'title' => 'Terms & Conditions',
        'intro' => 'These terms apply when you browse this website, submit an enquiry, or use information presented by Sai Prateek Constructions.',
        'sections' => [
            ['General information', 'Website content is provided for general information. Project photographs, specifications, timelines, prices, and availability may change and do not form a binding offer unless confirmed in a signed agreement.'],
            ['Project enquiries', 'Submitting a form or contacting us does not create a construction contract. Scope, deliverables, materials, payment terms, and schedules are confirmed separately in writing after review.'],
            ['Intellectual property', 'The Sai Prateek name, branding, written content, layouts, and project media on this website may not be reproduced or used commercially without permission, except where another owner is identified.'],
            ['Liability and links', 'We aim to keep information accurate and the website available, but cannot guarantee uninterrupted access or that every item is error-free. External services are governed by their own terms and policies.'],
        ],
    ],
    'license' => [
        'eyebrow' => 'Professional standards',
        'title' => 'Licenses & Compliance',
        'intro' => 'Sai Prateek Constructions is committed to responsible construction, transparent documentation, and compliance appropriate to each project.',
        'sections' => [
            ['Project approvals', 'Required permissions and approvals depend on the location, land status, building type, scope, and local authority. Responsibility for each approval is documented as part of the project agreement.'],
            ['Safety and site practice', 'Our teams follow project-appropriate site controls, safe working practices, material handling procedures, and supervision standards. Site-specific requirements are reviewed before work begins.'],
            ['Materials and workmanship', 'Specified materials and construction methods are recorded in project documents. Any necessary substitutions or scope changes are discussed and documented before implementation.'],
            ['Verification', 'Clients and partners may request relevant company, tax, insurance, vendor, or project documentation during commercial discussions. Documents are shared where applicable and subject to confidentiality requirements.'],
        ],
    ],
];

$legal = $legalPages[$currentPage] ?? $legalPages['terms'];
?>

<section class="bg-[#070b33] px-5 py-20 text-white lg:px-[120px]">
    <div class="mx-auto max-w-[900px]">
        <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#ff9b38]"><?= htmlspecialchars($legal['eyebrow'], ENT_QUOTES, 'UTF-8') ?></p>
        <h1 class="mt-4 text-4xl font-extrabold sm:text-6xl"><?= htmlspecialchars($legal['title'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="mt-6 max-w-3xl text-lg leading-8 text-white/75"><?= htmlspecialchars($legal['intro'], ENT_QUOTES, 'UTF-8') ?></p>
        <p class="mt-5 text-sm text-white/60">Last updated: 16 December 2026</p>
    </div>
</section>

<section class="bg-white px-5 py-16 lg:px-[120px]">
    <div class="mx-auto max-w-[900px]">
        <div class="grid gap-10">
            <?php foreach ($legal['sections'] as [$heading, $body]): ?>
                <section class="border-b border-slate-200 pb-9">
                    <h2 class="text-2xl font-bold text-[#070b33]"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="mt-4 text-lg leading-8 text-slate-600"><?= htmlspecialchars($body, ENT_QUOTES, 'UTF-8') ?></p>
                </section>
            <?php endforeach; ?>
        </div>
        <div class="mt-12 rounded-xl bg-[#f4f5f7] p-7 sm:p-9">
            <h2 class="text-2xl font-bold text-[#070b33]">Questions about this page?</h2>
            <p class="mt-3 leading-7 text-slate-600">Contact Sai Prateek Constructions at <a class="font-semibold text-[#d96f05]" href="mailto:saiprateekconstructions@gmail.com">saiprateekconstructions@gmail.com</a> or call <a class="font-semibold text-[#d96f05]" href="tel:+918079777555">+91 80797 77555</a>.</p>
        </div>
    </div>
</section>
