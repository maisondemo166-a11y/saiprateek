<?php
declare(strict_types=1);

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    header('Location: /gallery');
    exit;
}

$galleryProjects = [
    [
        'id' => 'rudrapur',
        'name' => 'Rudrapur',
        'type' => 'Residential Development',
        'description' => 'A collection of project views highlighting thoughtful planning, reliable construction, and comfortable residential design.',
        'images' => [
            ['src' => '/public/images/rudrapur.png', 'alt' => 'Rudrapur residential development exterior'],
            ['src' => '/public/images/home-about-construction.png', 'alt' => 'Construction progress view for the Rudrapur project'],
            ['src' => '/public/images/about.jpg', 'alt' => 'Structural construction work related to the Rudrapur project'],
            ['src' => '/public/images/banner.png', 'alt' => 'Completed residential architecture inspiration for Rudrapur'],
        ],
    ],
    [
        'id' => 'millennium-city',
        'name' => 'Millennium City',
        'type' => 'Urban Residential',
        'description' => 'Contemporary urban living shaped by efficient layouts, modern architecture, durable materials, and careful execution.',
        'images' => [
            ['src' => '/public/images/millenium_city.png', 'alt' => 'Millennium City residential development exterior'],
            ['src' => '/public/images/home-hero-construction.png', 'alt' => 'Construction progress view for Millennium City'],
            ['src' => '/public/images/banner.png', 'alt' => 'Modern residential architecture at Millennium City'],
            ['src' => '/public/images/about.jpg', 'alt' => 'Structural construction work related to Millennium City'],
        ],
    ],
    [
        'id' => 'farm-house',
        'name' => 'Farm House',
        'type' => 'Private Residence',
        'description' => 'A private retreat designed around open spaces, natural surroundings, lasting comfort, and dependable construction quality.',
        'images' => [
            ['src' => '/public/images/farm_house.png', 'alt' => 'Farm House private residence exterior'],
            ['src' => '/public/images/banner.png', 'alt' => 'Architectural view related to the Farm House project'],
            ['src' => '/public/images/home-about-construction.png', 'alt' => 'Construction progress view for the Farm House project'],
            ['src' => '/public/images/rudrapur.png', 'alt' => 'Residential design reference from the Sai Prateek portfolio'],
        ],
    ],
    [
        'id' => 'sibansh-villa',
        'name' => 'Sibansh Villa',
        'type' => 'Private Villa',
        'description' => 'A distinctive private villa combining an elegant contemporary elevation, well-planned living spaces, and durable residential construction.',
        'images' => [
            ['src' => '/src/images/sibansh_villa_2.jpg', 'alt' => 'Sibansh Villa residential project exterior'],
        ],
    ],
    [
        'id' => 'dps-land-with-building',
        'name' => 'DPS Land with Building',
        'type' => 'Land with Building',
        'description' => 'A complete land-with-building development planned for practical use, efficient construction, lasting strength, and a refined architectural finish.',
        'images' => [
            ['src' => '/src/images/DPS.png', 'alt' => 'DPS land with building project exterior'],
        ],
    ],
    [
        'id' => 'nakhara-heights',
        'name' => 'Nakhara Heights',
        'type' => 'Residential Development',
        'description' => 'A modern residential project designed with a strong visual identity, functional spaces, quality materials, and comfortable urban living in mind.',
        'images' => [
            ['src' => '/src/images/nakhara_heights.jpg', 'alt' => 'Nakhara Heights residential project exterior'],
        ],
    ],
    [
        'id' => 'bansi-vihar-land-with-building',
        'name' => 'Bansi Vihar Land with Building',
        'type' => 'Land with Building',
        'description' => 'A thoughtfully executed land-with-building project featuring practical planning, contemporary details, and dependable construction quality.',
        'images' => [
            ['src' => '/src/images/bansi_vihar.png', 'alt' => 'Bansi Vihar land with building project exterior'],
        ],
    ],
    [
        'id' => 'rudrapur-1-land-with-building',
        'name' => 'Rudrapur 1 Land with Building',
        'type' => 'Land with Building',
        'description' => 'A complete residential land-with-building project created around efficient layouts, solid structural work, and welcoming modern spaces.',
        'images' => [
            ['src' => '/src/images/rudrapur1.png', 'alt' => 'Rudrapur 1 land with building project exterior'],
        ],
    ],
];
?>

<section class="relative min-h-[440px] overflow-hidden bg-black font-sans text-white" aria-labelledby="gallery-page-title">
    <img class="absolute inset-0 h-full w-full object-cover object-center" src="/public/images/banner.png" alt="" width="2039" height="771" fetchpriority="high" aria-hidden="true">
    <div class="absolute inset-0 bg-gradient-to-r from-black/85 via-black/60 to-black/25" aria-hidden="true"></div>

    <div class="relative mx-auto flex min-h-[440px] w-[calc(100%-40px)] max-w-[1040px] flex-col justify-center py-16">
        <p class="m-0 text-sm font-bold uppercase tracking-[0.2em] text-[#ff8200]">Project Gallery</p>
        <h1 id="gallery-page-title" class="mb-0 mt-3 max-w-[700px] text-[44px] font-extrabold leading-[1.08] text-white sm:text-[58px]">Explore Our Work, Project by Project</h1>
        <p class="mb-0 mt-5 max-w-[650px] text-lg leading-7 text-white/90">Select a project to browse its collection of construction and architectural views.</p>
    </div>
</section>

<section class="relative overflow-hidden bg-[#F3F1EC] px-5 py-16 font-sans text-[#111827] sm:py-24" aria-labelledby="project-gallery-heading" data-project-gallery>
    <div class="pointer-events-none absolute -right-28 top-12 h-72 w-72 rounded-full border-[48px] border-white/60" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-[#ff8200]/5" aria-hidden="true"></div>

    <div class="relative mx-auto w-full max-w-[1160px]">
        <div class="grid items-end gap-6 border-b border-[#CBC6BC] pb-8 lg:grid-cols-[1fr_470px]">
            <div>
                <p class="m-0 text-sm font-bold uppercase tracking-[0.22em] text-[#ff8200]">Selected Developments</p>
                <h2 id="project-gallery-heading" class="mb-0 mt-3 max-w-[620px] text-[36px] font-extrabold leading-[1.08] text-[#070b33] sm:text-[48px]">Spaces We Have Brought to Life</h2>
            </div>
            <p class="mb-0 text-base leading-7 text-slate-600 lg:pb-1">Select a project to reveal its complete image collection in a multi-image grid of architecture, construction details, and completed views.</p>
        </div>

        <div class="mt-10 grid items-start gap-8 lg:grid-cols-[300px_minmax(0,1fr)] lg:gap-12">
            <div class="space-y-3" role="tablist" aria-label="Gallery projects">
                <p class="mb-5 text-xs font-bold uppercase tracking-[0.2em] text-slate-500">Choose a project</p>
                <?php foreach ($galleryProjects as $index => $project): ?>
                    <button
                        id="gallery-tab-<?= htmlspecialchars($project['id'], ENT_QUOTES, 'UTF-8') ?>"
                        class="group flex w-full items-center gap-4 overflow-hidden rounded-xl border border-[#DEDAD1] bg-white px-4 py-4 text-left text-[#070b33] shadow-[0_7px_24px_rgba(15,23,42,0.05)] transition duration-200 hover:-translate-y-0.5 hover:border-[#ff8200]/50 aria-selected:border-[#070b33] aria-selected:bg-[#070b33] aria-selected:text-white aria-selected:shadow-[0_14px_32px_rgba(7,11,51,0.2)]"
                        type="button"
                        role="tab"
                        aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"
                        aria-controls="gallery-panel-<?= htmlspecialchars($project['id'], ENT_QUOTES, 'UTF-8') ?>"
                        tabindex="<?= $index === 0 ? '0' : '-1' ?>"
                        data-gallery-tab
                    >
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#ff8200]/10 text-sm font-extrabold text-[#ff8200] group-aria-selected:bg-[#ff8200] group-aria-selected:text-white">
                            <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-[18px] font-bold leading-6"><?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="mt-1 block truncate text-[11px] uppercase tracking-[0.12em] text-slate-500 group-aria-selected:text-[#ffb15c]" data-gallery-tab-type><?= htmlspecialchars($project['type'], ENT_QUOTES, 'UTF-8') ?></span>
                        </span>
                        <span class="text-xl text-[#ff8200] transition-transform group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                    </button>
                <?php endforeach; ?>

                <div class="mt-6 hidden border-l-2 border-[#ff8200] pl-4 text-sm leading-6 text-slate-600 lg:block">
                    Each project reflects our focus on thoughtful planning, quality materials, and disciplined execution.
                </div>
            </div>

            <div class="min-w-0">
                <?php foreach ($galleryProjects as $projectIndex => $project): ?>
                    <div
                        id="gallery-panel-<?= htmlspecialchars($project['id'], ENT_QUOTES, 'UTF-8') ?>"
                        role="tabpanel"
                        aria-labelledby="gallery-tab-<?= htmlspecialchars($project['id'], ENT_QUOTES, 'UTF-8') ?>"
                        data-gallery-panel
                        <?= $projectIndex === 0 ? '' : 'hidden' ?>
                    >
                        <article class="rounded-2xl bg-white p-4 shadow-[0_20px_50px_rgba(15,23,42,0.12)] sm:p-6">
                            <div class="flex flex-col justify-between gap-4 border-b border-slate-200 pb-5 sm:flex-row sm:items-end">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#ff8200]"><?= htmlspecialchars($project['type'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <h3 class="mb-0 mt-1 text-[30px] font-extrabold leading-tight text-[#070b33]"><?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                                </div>
                                <span class="w-fit rounded-full bg-[#070b33] px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] text-white"><?= count($project['images']) ?> Images</span>
                            </div>

                            <p class="mb-0 mt-5 max-w-[720px] text-base leading-7 text-slate-600"><?= htmlspecialchars($project['description'], ENT_QUOTES, 'UTF-8') ?></p>

                            <div class="mt-6 grid auto-rows-[150px] grid-cols-2 gap-3 sm:auto-rows-[210px] sm:grid-cols-6 sm:gap-4" aria-label="<?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8') ?> image gallery">
                                <?php foreach ($project['images'] as $imageIndex => $image): ?>
                                    <?php
                                    $gridClass = match ($imageIndex) {
                                        0 => count($project['images']) === 1
                                            ? 'col-span-2 row-span-2 sm:col-span-6 sm:row-span-2'
                                            : 'col-span-2 row-span-2 sm:col-span-4 sm:row-span-2',
                                        1, 2 => 'sm:col-span-2',
                                        3 => 'col-span-2 sm:col-span-6',
                                        default => 'sm:col-span-3',
                                    };
                                    ?>
                                    <button
                                        type="button"
                                        class="group relative m-0 block cursor-zoom-in overflow-hidden rounded-xl bg-slate-200 text-left <?= $gridClass ?>"
                                        aria-label="Open <?= htmlspecialchars($image['alt'], ENT_QUOTES, 'UTF-8') ?> in image viewer"
                                        data-gallery-image
                                        data-gallery-src="<?= htmlspecialchars($image['src'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-gallery-alt="<?= htmlspecialchars($image['alt'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-gallery-project="<?= htmlspecialchars($project['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                        <img
                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                            src="<?= htmlspecialchars($image['src'], ENT_QUOTES, 'UTF-8') ?>"
                                            alt="<?= htmlspecialchars($image['alt'], ENT_QUOTES, 'UTF-8') ?>"
                                            width="760"
                                            height="460"
                                            <?= $imageIndex === 0 ? '' : 'loading="lazy"' ?>
                                        >
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-80 transition group-hover:opacity-100" aria-hidden="true"></div>
                                        <span class="absolute bottom-3 left-3 right-3 flex items-end justify-between text-white sm:bottom-4 sm:left-4 sm:right-4">
                                            <span class="text-sm font-semibold">View <?= str_pad((string) ($imageIndex + 1), 2, '0', STR_PAD_LEFT) ?></span>
                                            <span class="flex h-8 w-8 items-center justify-center rounded-full border border-white/50 bg-black/25 text-lg backdrop-blur-sm" aria-hidden="true">&#128269;</span>
                                        </span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<dialog
    class="m-auto w-[min(94vw,1280px)] max-w-none overflow-visible border-0 bg-transparent p-0 text-white outline-none"
    aria-labelledby="gallery-lightbox-title"
    data-gallery-lightbox
>
    <div class="relative flex max-h-[92vh] min-h-[300px] flex-col overflow-hidden rounded-2xl bg-black/90 shadow-2xl">
        <h2 id="gallery-lightbox-title" class="sr-only">Project image viewer</h2>

        <button
            type="button"
            class="absolute right-3 top-3 z-20 flex h-11 w-11 items-center justify-center rounded-full border border-white/30 bg-black/60 text-3xl leading-none text-white backdrop-blur-sm transition hover:bg-[#ff8200] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-orange-300/50 sm:right-5 sm:top-5"
            aria-label="Close image viewer"
            data-gallery-lightbox-close
        >&times;</button>

        <div class="relative flex min-h-0 flex-1 items-center justify-center px-3 pb-2 pt-16 sm:px-20 sm:pt-5">
            <img
                class="max-h-[76vh] max-w-full select-none object-contain"
                src=""
                alt=""
                width="1600"
                height="1000"
                data-gallery-lightbox-image
            >

            <button
                type="button"
                class="absolute left-2 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-white/30 bg-black/60 text-4xl leading-none text-white backdrop-blur-sm transition hover:bg-[#ff8200] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-orange-300/50 disabled:cursor-not-allowed disabled:opacity-30 sm:left-5"
                aria-label="Previous image"
                data-gallery-lightbox-prev
            >&#8249;</button>

            <button
                type="button"
                class="absolute right-2 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full border border-white/30 bg-black/60 text-4xl leading-none text-white backdrop-blur-sm transition hover:bg-[#ff8200] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-orange-300/50 disabled:cursor-not-allowed disabled:opacity-30 sm:right-5"
                aria-label="Next image"
                data-gallery-lightbox-next
            >&#8250;</button>
        </div>

        <div class="flex items-center justify-between gap-4 border-t border-white/15 px-5 py-4 sm:px-8">
            <div class="min-w-0">
                <p class="m-0 truncate text-sm font-bold text-white" data-gallery-lightbox-project></p>
                <p class="m-0 mt-1 truncate text-xs text-white/70" data-gallery-lightbox-caption></p>
            </div>
            <p class="m-0 shrink-0 text-sm font-bold text-[#ffb15c]" data-gallery-lightbox-counter></p>
        </div>
    </div>
</dialog>

<section class="bg-[#070b33] px-5 py-14 font-sans text-white">
    <div class="mx-auto flex w-full max-w-[1040px] flex-col items-start justify-between gap-7 md:flex-row md:items-center">
        <div>
            <p class="m-0 text-sm font-bold uppercase tracking-[0.18em] text-[#ff8200]">Start Your Project</p>
            <h2 class="mb-0 mt-3 max-w-[620px] text-3xl font-extrabold leading-tight sm:text-4xl">Ready to create a space worth showcasing?</h2>
        </div>
        <a class="inline-flex h-[54px] shrink-0 items-center justify-center rounded-[4px] bg-[#ff8200] px-7 text-lg font-bold text-white no-underline transition hover:-translate-y-px hover:bg-[#e97400] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-orange-300/50" href="/contact">Discuss Your Project</a>
    </div>
</section>
