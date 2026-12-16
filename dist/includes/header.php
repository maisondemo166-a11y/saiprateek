<?php
declare(strict_types=1);

$currentPage = $currentPage ?? 'home';

$navigationItems = [
    'home' => ['label' => 'Home', 'href' => '/home'],
    'about' => ['label' => 'About Us', 'href' => '/about'],
    'services' => ['label' => 'Services', 'href' => '/services'],
    'projects' => ['label' => 'Projects', 'href' => '/projects'],
    'property' => ['label' => 'Properties', 'href' => '/property'],
    'gallery' => ['label' => 'Gallery', 'href' => '/gallery'],
    'blogs' => ['label' => 'Blogs', 'href' => '/blogs'],
];
?>

<header class="relative z-50 min-h-[110px] w-full border-b border-[#eeeeee] bg-white font-sans">
    <div class="mx-auto flex h-[110px] w-[calc(100%-32px)] max-w-[1024px] items-center md:w-[calc(100%-40px)]">
        <a
            class="flex h-[104px] w-[108px] shrink-0 items-center justify-center"
            href="/home"
            aria-label="Sai Prateek Constructions home"
        >
            <img
                class="h-[84px] w-[84px] object-contain"
                src="/src/images/Sai_Prateek_Construction_LOGO.png"
                alt="Sai Prateek Constructions"
                width="84"
                height="84"
                fetchpriority="high"
            >
        </a>

        <button
            class="ml-auto inline-flex h-12 w-12 items-center justify-center rounded-[5px] border border-[#ff8200] bg-white text-[#070b33] outline-none transition hover:bg-orange-50 focus-visible:ring-4 focus-visible:ring-orange-200 md:hidden"
            type="button"
            aria-expanded="false"
            aria-controls="primary-navigation"
            aria-label="Open navigation menu"
            data-menu-toggle
        >
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" data-menu-open-icon>
                <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
            <svg class="hidden h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" data-menu-close-icon>
                <path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" />
            </svg>
        </button>

        <nav
            class="absolute left-0 right-0 top-[110px] hidden bg-white px-4 pb-[18px] pt-3 shadow-[0_14px_24px_rgba(7,11,51,0.1)] md:static md:ml-auto md:flex md:self-stretch md:bg-transparent md:p-0 md:shadow-none md:translate-x-1"
            id="primary-navigation"
            aria-label="Primary navigation"
            data-primary-navigation
        >
            <ul class="m-0 block list-none p-0 md:flex md:self-stretch">
                <?php foreach ($navigationItems as $page => $item): ?>
                    <?php $isActive = $currentPage === $page || ($page === 'blogs' && $currentPage === 'blog-details'); ?>
                    <li class="block md:flex md:items-stretch">
                        <a
                            class="relative block px-2.5 py-3.5 text-[15px] leading-[1.2] text-[#070b33] no-underline outline-none transition-colors after:absolute after:bottom-1.5 after:left-2.5 after:h-px after:w-9 after:origin-center after:bg-[#ff7a00] after:transition-transform hover:text-[#ff7a00] hover:after:scale-x-100 focus-visible:text-[#ff7a00] focus-visible:ring-4 focus-visible:ring-orange-200 focus-visible:after:scale-x-100 md:flex md:items-center md:px-3.5 md:py-0 md:pt-px md:leading-none md:after:bottom-auto md:after:left-1/2 md:after:top-[15px] md:after:w-20 md:after:-translate-x-1/2 <?= $isActive ? 'after:scale-x-100' : 'after:scale-x-0' ?>"
                            href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
                            <?= $isActive ? 'aria-current="page"' : '' ?>
                        >
                            <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <a
                class="mt-2 inline-flex h-[54px] w-full items-center justify-center rounded-[5px] text-lg font-bold leading-none text-white no-underline outline-none transition hover:-translate-y-px focus-visible:ring-4 focus-visible:ring-orange-200 md:my-auto md:ml-[17px] md:w-[153px] <?= $currentPage === 'contact' ? 'bg-[#d96f05]' : 'bg-[#ff8200] hover:bg-[#e97400]' ?>"
                href="/contact"
                <?= $currentPage === 'contact' ? 'aria-current="page"' : '' ?>
            >
                Contact
                <svg class="ml-[11px] h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9" />
                </svg>
            </a>
        </nav>
    </div>
</header>

<script>
    (() => {
        const script = document.currentScript;
        const header = script?.previousElementSibling;
        const toggle = header?.querySelector('[data-menu-toggle]');
        const navigation = header?.querySelector('[data-primary-navigation]');
        const openIcon = toggle?.querySelector('[data-menu-open-icon]');
        const closeIcon = toggle?.querySelector('[data-menu-close-icon]');

        if (!toggle || !navigation) return;

        const setMenuState = (isOpen) => {
            navigation.classList.toggle('hidden', !isOpen);
            toggle.setAttribute('aria-expanded', String(isOpen));
            toggle.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
            openIcon?.classList.toggle('hidden', isOpen);
            closeIcon?.classList.toggle('hidden', !isOpen);
        };

        toggle.addEventListener('click', () => {
            const isOpen = toggle.getAttribute('aria-expanded') !== 'true';
            setMenuState(isOpen);
        });

        navigation.addEventListener('click', (event) => {
            if (event.target.closest('a') && window.innerWidth < 768) {
                setMenuState(false);
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                setMenuState(false);
            }
        });
    })();
</script>
