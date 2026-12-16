<?php
declare(strict_types=1);

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    header('Location: /projects');
    exit;
}

$projects = [
    [
        'id' => 'rudrapur',
        'name' => 'Rudrapur Land with building ',
        'type' => 'Residential Development',
        'image' => '/public/images/rudrapur.png',
        'alt' => 'Rudrapur residential construction project by Sai Prateek Constructions',
        'description' => 'A thoughtfully planned residential project focused on dependable structural work, practical layouts, natural light, and comfortable modern living.',
    ],
    [
        'id' => 'millennium-city',
        'name' => 'Millennium City',
        'type' => 'Urban Residential',
        'image' => '/public/images/millenium_city.png',
        'alt' => 'Millennium City residential development by Sai Prateek Constructions',
        'description' => 'A contemporary urban development combining efficient spaces, durable materials, and clean architectural detailing for modern lifestyles.',
    ],
    [
        'id' => 'farm-house',
        'name' => 'Farm House Land with building ',
        'type' => 'Private Residence',
        'image' => '/public/images/farm_house.png',
        'alt' => 'Farm House private residence project by Sai Prateek Constructions',
        'description' => 'A peaceful private retreat designed around open spaces, natural surroundings, lasting comfort, and reliable construction quality.',
    ],
    [
        'id' => 'sibansh-villa',
        'name' => 'Sibansh Villa',
        'type' => 'Private Villa',
        'image' => '/src/images/sibansh_villa_2.jpg',
        'alt' => 'Sibansh Villa residential project by Sai Prateek Constructions',
        'description' => 'A distinctive private villa combining an elegant contemporary elevation, well-planned living spaces, and durable residential construction.',
    ],
    [
        'id' => 'dps-land-with-building',
        'name' => 'DPS Land with Building',
        'type' => 'Land with Building',
        'image' => '/src/images/DPS.png',
        'alt' => 'DPS land with building project by Sai Prateek Constructions',
        'description' => 'A complete land-with-building development planned for practical use, efficient construction, lasting strength, and a refined architectural finish.',
    ],
    [
        'id' => 'nakhara-heights',
        'name' => 'Nakhara Heights',
        'type' => 'Residential Development',
        'image' => '/src/images/nakhara_heights.jpg',
        'alt' => 'Nakhara Heights residential project by Sai Prateek Constructions',
        'description' => 'A modern residential project designed with a strong visual identity, functional spaces, quality materials, and comfortable urban living in mind.',
    ],
    [
        'id' => 'bansi-vihar-land-with-building',
        'name' => 'Bansi Vihar Land with Building',
        'type' => 'Land with Building',
        'image' => '/src/images/bansi_vihar.png',
        'alt' => 'Bansi Vihar land with building project by Sai Prateek Constructions',
        'description' => 'A thoughtfully executed land-with-building project featuring practical planning, contemporary details, and dependable construction quality.',
    ],
    [
        'id' => 'rudrapur-1-land-with-building',
        'name' => 'Rudrapur 1 Land with Building',
        'type' => 'Land with Building',
        'image' => '/src/images/rudrapur1.png',
        'alt' => 'Rudrapur 1 land with building project by Sai Prateek Constructions',
        'description' => 'A complete residential land-with-building project created around efficient layouts, solid structural work, and welcoming modern spaces.',
    ],
];
?>

<section class="relative min-h-[480px] overflow-hidden bg-black font-sans text-white" aria-labelledby="projects-page-title">
    <img class="absolute inset-0 h-full w-full object-cover object-center" src="/public/images/banner.png" alt="" width="2039" height="771" fetchpriority="high" aria-hidden="true">
    <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/55 to-black/20" aria-hidden="true"></div>

    <div class="relative mx-auto flex min-h-[480px] w-[calc(100%-40px)] max-w-[1040px] flex-col justify-center py-20">
        <p class="m-0 text-sm font-bold uppercase tracking-[0.2em] text-[#ff8200]">Our Portfolio</p>
        <h1 id="projects-page-title" class="mb-0 mt-3 max-w-[700px] text-[44px] font-extrabold leading-[1.08] text-white sm:text-[58px]">Projects Built with Purpose and Precision</h1>
        <p class="mb-0 mt-5 max-w-[700px] text-lg leading-7 text-white/90">Explore selected work from 170+ completed projects, delivered through thoughtful planning, premium materials, disciplined construction, and a commitment to complete homeowner satisfaction.</p>
        <a class="mt-7 inline-flex h-[54px] w-fit items-center justify-center rounded-[4px] bg-[#ff8200] px-7 text-lg font-bold text-white no-underline transition hover:-translate-y-px hover:bg-[#e97400] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-orange-300/50" href="/contact">Discuss Your Project</a>
    </div>
</section>

<section class="bg-white px-5 py-16 font-sans text-[#111827] sm:py-20" aria-labelledby="project-gallery-title">
    <div class="mx-auto w-full max-w-[1040px]">
        <div class="mx-auto max-w-[650px] text-center">
            <p class="m-0 text-sm font-bold uppercase tracking-[0.2em] text-[#ff8200]">Featured Work</p>
            <h2 id="project-gallery-title" class="mb-0 mt-3 text-[36px] font-extrabold leading-tight text-[#070b33] sm:text-[44px]">Construction Projects</h2>
            <p class="mb-0 mt-4 text-base leading-7 text-slate-600">Each project reflects our commitment to sound construction, practical design, transparent coordination, and long-term value.</p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3" role="list">
            <?php foreach ($projects as $project): ?>
                <article id="<?= htmlspecialchars($project['id'], ENT_QUOTES, 'UTF-8') ?>" class="group flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-[0_12px_35px_rgba(15,23,42,0.08)]" role="listitem">
                    <div class="overflow-hidden">
                        <img
                            class="h-[280px] w-full object-cover transition duration-500 group-hover:scale-[1.03] sm:h-[300px] lg:h-[240px]"
                            src="<?= htmlspecialchars($project['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($project['alt'], ENT_QUOTES, 'UTF-8') ?>"
                            width="1846"
                            height="852"
                            loading="lazy"
                        >
                    </div>

                    <div class="flex flex-1 flex-col p-6">
                        <p class="m-0 text-sm font-bold uppercase tracking-[0.16em] text-[#ff8200]"><?= htmlspecialchars($project['type'], ENT_QUOTES, 'UTF-8') ?></p>
                        <h3 class="mb-0 mt-2 text-3xl font-bold text-[#070b33]"><?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="mb-0 mt-4 text-base leading-7 text-slate-600"><?= htmlspecialchars($project['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <a class="mt-auto inline-flex h-12 w-fit items-center justify-center rounded-[4px] bg-[#ff8200] px-5 font-bold text-white no-underline transition hover:bg-[#e97400] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-orange-200" href="/contact">
                            Enquire About Project
                            <span class="ml-2" aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-[#070b33] px-5 py-16 font-sans text-white">
    <div class="mx-auto flex w-full max-w-[1040px] flex-col items-start justify-between gap-7 md:flex-row md:items-center">
        <div>
            <p class="m-0 text-sm font-bold uppercase tracking-[0.2em] text-[#ff8200]">Have a Project in Mind?</p>
            <h2 class="mb-0 mt-3 max-w-[650px] text-3xl font-bold leading-tight text-white sm:text-4xl">Let&rsquo;s plan a space that meets your needs and stands the test of time.</h2>
        </div>
        <a class="inline-flex h-[54px] shrink-0 items-center justify-center rounded-[4px] bg-[#ff8200] px-7 text-lg font-bold text-white no-underline transition hover:-translate-y-px hover:bg-[#e97400] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-orange-300/50" href="/contact">Get In Touch</a>
    </div>
</section>
