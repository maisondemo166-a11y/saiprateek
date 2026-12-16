<?php declare(strict_types=1); ?>

<section class="bg-[#070b33] px-5 py-24 text-white lg:px-[120px]">
    <div class="mx-auto max-w-[1040px]">
        <p class="border-l-4 border-[#ff8200] pl-3 text-sm font-bold uppercase tracking-[0.2em] text-[#ff9b38]">Careers</p>
        <h1 class="mt-5 max-w-3xl text-4xl font-extrabold leading-tight sm:text-6xl">Build meaningful spaces—and a strong career</h1>
        <p class="mt-6 max-w-2xl text-lg leading-8 text-white/75">Join a practical, quality-focused construction team where planning, craftsmanship, safety, and honest communication matter.</p>
        <a class="mt-8 inline-flex h-14 items-center justify-center rounded bg-[#ff8200] px-7 text-lg font-bold text-white transition hover:bg-[#e97400]" href="mailto:saiprateekconstructions@gmail.com?subject=Career%20application%20-%20Sai%20Prateek">Send Your Profile</a>
    </div>
</section>

<section class="bg-white px-5 py-20 lg:px-[120px]">
    <div class="mx-auto max-w-[1040px]">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#ff8200]">Work with purpose</p>
                <h2 class="mt-3 text-4xl font-extrabold leading-tight text-[#070b33]">A team that takes ownership</h2>
                <p class="mt-5 text-lg leading-8 text-slate-600">We value people who solve problems calmly, respect the site, communicate clearly, and care about the quality of the finished work. Whether you work in design, engineering, supervision, procurement, or customer support, your decisions shape a family’s future home.</p>
            </div>
            <img class="h-[420px] w-full rounded-xl object-cover" src="/public/images/home-about-construction.png" alt="Construction professionals working on a residential project" width="640" height="500" loading="lazy">
        </div>

        <div class="mt-16 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ([
                ['Safety first', 'We protect people, sites, and surrounding communities.'],
                ['Quality always', 'We sweat the details that make buildings perform for years.'],
                ['Clear ownership', 'We communicate early and follow through on commitments.'],
                ['Continuous learning', 'Every project is a chance to sharpen our craft.'],
            ] as [$title, $copy]): ?>
                <article class="rounded-xl border border-slate-200 p-6">
                    <span class="block h-1 w-12 bg-[#ff8200]" aria-hidden="true"></span>
                    <h3 class="mt-5 text-xl font-bold text-[#070b33]"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="mt-3 leading-7 text-slate-600"><?= htmlspecialchars($copy, ENT_QUOTES, 'UTF-8') ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-[#f4f5f7] px-5 py-20 lg:px-[120px]" aria-labelledby="open-roles-heading">
    <div class="mx-auto max-w-[1040px]">
        <h2 id="open-roles-heading" class="text-4xl font-extrabold text-[#070b33]">Work with Sai Prateek</h2>
        <div class="mt-8 rounded-xl bg-white p-7 shadow-sm sm:p-9">
            <h3 class="text-2xl font-bold text-[#070b33]">General applications</h3>
            <p class="mt-3 max-w-3xl leading-7 text-slate-600">We welcome profiles from civil engineers, site supervisors, quantity surveyors, architects, procurement professionals, skilled tradespeople, and customer coordinators. Openings depend on active project requirements.</p>
            <p class="mt-4 font-semibold text-slate-700">Email your resume with your preferred role, experience, current location, and availability.</p>
            <a class="mt-6 inline-flex h-12 items-center justify-center rounded bg-[#ff8200] px-6 font-bold text-white transition hover:bg-[#e97400]" href="mailto:saiprateekconstructions@gmail.com?subject=Career%20application%20-%20Sai%20Prateek">Apply by Email</a>
        </div>
    </div>
</section>
