<?php
declare(strict_types=1);

$properties = [
    [
        'name' => 'Rudrapur Residence',
        'type' => 'Independent Home',
        'location' => 'Rudrapur, Odisha',
        'status' => 'Completed',
        'image' => '/src/images/RUDRAPUR_ELEVETION.jpg',
        'description' => 'A light-filled family residence with a practical floor plan, strong structural detailing, and a contemporary exterior.',
        'features' => ['Custom planning', 'RCC structure', 'Turnkey delivery'],
    ],
    [
        'name' => 'Millennium City',
        'type' => 'Urban Residential',
        'location' => 'Bhubaneswar, Odisha',
        'status' => 'Completed',
        'image' => '/src/images/millenium_city_elevation.jpg',
        'description' => 'A modern residential development designed around efficient spaces, durable materials, and comfortable everyday living.',
        'features' => ['Modern elevation', 'Efficient layouts', 'Quality finishes'],
    ],
    [
        'name' => 'Nakhara Heights',
        'type' => 'Apartment Living',
        'location' => 'Nakhara, Odisha',
        'status' => 'Featured',
        'image' => '/src/images/nakhara_heights.jpg',
        'description' => 'Well-planned apartments combining privacy, ventilation, convenient circulation, and a clean architectural language.',
        'features' => ['Natural ventilation', 'Connected location', 'Family focused'],
    ],
    [
        'name' => 'Sibansh Villa',
        'type' => 'Duplex Villa',
        'location' => 'Bhubaneswar, Odisha',
        'status' => 'Featured',
        'image' => '/src/images/sibansh_villa_2.jpg',
        'description' => 'A refined duplex villa with generous living areas, a distinctive facade, and thoughtful indoor-outdoor connections.',
        'features' => ['Duplex layout', 'Premium facade', 'Private residence'],
    ],
];
?>

<section class="relative isolate overflow-hidden bg-[#070b33] px-5 py-24 text-white sm:py-28 lg:px-[120px]">
    <img class="absolute inset-0 -z-20 h-full w-full object-cover opacity-35" src="/src/images/millenium_city_elevation.jpg" alt="" aria-hidden="true">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#070b33] via-[#070b33]/90 to-black/35" aria-hidden="true"></div>
    <div class="mx-auto max-w-[1040px]">
        <p class="border-l-4 border-[#ff8200] pl-3 text-sm font-bold uppercase tracking-[0.2em] text-[#ff9b38]">Properties</p>
        <h1 class="mt-5 max-w-3xl text-4xl font-extrabold leading-tight sm:text-6xl">Homes built around the way families live</h1>
        <p class="mt-6 max-w-2xl text-lg leading-8 text-white/80">Explore selected residential work by Sai Prateek Constructions. Every property is planned for durability, comfort, clear circulation, and lasting value.</p>
        <a class="mt-8 inline-flex h-14 items-center justify-center rounded bg-[#ff8200] px-7 text-lg font-bold text-white transition hover:bg-[#e97400]" href="/contact">Discuss a Property</a>
    </div>
</section>

<section class="bg-white px-5 py-20 lg:px-[120px]" aria-labelledby="property-list-heading">
    <div class="mx-auto max-w-[1040px]">
        <div class="max-w-2xl">
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#ff8200]">Selected developments</p>
            <h2 id="property-list-heading" class="mt-3 text-4xl font-extrabold leading-tight text-[#070b33] sm:text-5xl">A portfolio grounded in quality</h2>
            <p class="mt-5 text-lg leading-8 text-slate-600">Availability, specifications, and construction scope vary by project. Contact our team for the latest details or to plan a custom home.</p>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2">
            <?php foreach ($properties as $property): ?>
                <article class="group overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                    <div class="relative h-72 overflow-hidden">
                        <img class="h-full w-full object-cover transition duration-500 group-hover:scale-105" src="<?= htmlspecialchars($property['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($property['name'], ENT_QUOTES, 'UTF-8') ?> property" width="720" height="480" loading="lazy">
                        <span class="absolute left-5 top-5 rounded-full bg-[#ff8200] px-4 py-2 text-sm font-bold text-white"><?= htmlspecialchars($property['status'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="p-7">
                        <p class="text-sm font-bold uppercase tracking-[0.14em] text-[#ff8200]"><?= htmlspecialchars($property['type'], ENT_QUOTES, 'UTF-8') ?></p>
                        <h3 class="mt-2 text-3xl font-bold text-[#070b33]"><?= htmlspecialchars($property['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="mt-2 text-sm font-semibold text-slate-500"><?= htmlspecialchars($property['location'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="mt-4 leading-7 text-slate-600"><?= htmlspecialchars($property['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <ul class="mt-5 flex flex-wrap gap-2" aria-label="Property features">
                            <?php foreach ($property['features'] as $feature): ?>
                                <li class="rounded-full bg-slate-100 px-3 py-1.5 text-sm font-semibold text-slate-700"><?= htmlspecialchars($feature, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a class="mt-7 inline-flex h-12 items-center justify-center rounded bg-[#070b33] px-6 font-bold text-white transition hover:bg-[#ff8200]" href="/contact">Request Details</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-[#f4f5f7] px-5 py-20 lg:px-[120px]">
    <div class="mx-auto grid max-w-[1040px] gap-10 lg:grid-cols-[1fr_0.8fr] lg:items-center">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#ff8200]">Build with us</p>
            <h2 class="mt-3 text-4xl font-extrabold leading-tight text-[#070b33]">Have land or a home idea?</h2>
            <p class="mt-5 max-w-xl text-lg leading-8 text-slate-600">Our team can support planning, design coordination, approvals, construction, finishing, and handover through one accountable process.</p>
        </div>
        <div class="rounded-xl bg-[#070b33] p-8 text-white">
            <p class="text-5xl font-extrabold text-[#ff8200]">170+</p>
            <p class="mt-2 text-xl font-bold">Projects completed</p>
            <p class="mt-4 leading-7 text-white/75">Start with a conversation about your location, plot size, timeline, and priorities.</p>
            <a class="mt-6 inline-flex h-12 items-center justify-center rounded bg-[#ff8200] px-6 font-bold text-white transition hover:bg-[#e97400]" href="tel:+918079777555">Call +91 80797 77555</a>
        </div>
    </div>
</section>
