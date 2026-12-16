<?php
declare(strict_types=1);

$routes = [
    'home' => [
        'title' => 'Home',
        'view' => __DIR__ . '/views/home.php',
    ],
    'about' => [
        'title' => 'About Us',
        'view' => __DIR__ . '/views/about.php',
    ],
    'services' => [
        'title' => 'Services',
        'view' => __DIR__ . '/views/services.php',
    ],
    'projects' => [
        'title' => 'Projects',
        'view' => __DIR__ . '/views/projects.php',
    ],
    'gallery' => [
        'title' => 'Gallery',
        'view' => __DIR__ . '/views/gallery.php',
    ],
    'blogs' => [
        'title' => 'Blogs',
        'view' => __DIR__ . '/views/blog.php',
    ],
    'blog-details' => [
        'title' => 'Smart Design Tips for Commercial Spaces',
        'view' => __DIR__ . '/views/blog_details.php',
    ],
    'property' => [
        'title' => 'Properties',
        'view' => __DIR__ . '/views/property.php',
    ],
    'career' => [
        'title' => 'Careers',
        'view' => __DIR__ . '/views/career.php',
    ],
    'privacy' => [
        'title' => 'Privacy Policy',
        'view' => __DIR__ . '/views/legal.php',
    ],
    'terms' => [
        'title' => 'Terms & Conditions',
        'view' => __DIR__ . '/views/legal.php',
    ],
    'license' => [
        'title' => 'Licenses & Compliance',
        'view' => __DIR__ . '/views/legal.php',
    ],
    'contact' => [
        'title' => 'Contact Us',
        'view' => __DIR__ . '/views/contact.php',
    ],
];

$requestPath = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$pathPage = $requestPath === '' ? 'home' : strtolower($requestPath);
$requestedPage = strtolower(trim((string) ($_GET['page'] ?? $pathPage)));
$currentPage = array_key_exists($requestedPage, $routes) ? $requestedPage : 'not-found';

if ($currentPage === 'not-found') {
    http_response_code(404);
    $pageTitle = 'Page Not Found | Sai Prateek';
    $viewFile = null;
} else {
    $pageTitle = $routes[$currentPage]['title'] . ' | Sai Prateek';
    $viewFile = $routes[$currentPage]['view'];
}

$manifestPath = __DIR__ . '/.vite/manifest.json';
$isDevelopment = !is_file($manifestPath);
$builtAssets = null;

if (!$isDevelopment) {
    $manifestContents = file_get_contents($manifestPath);
    if ($manifestContents === false) {
        throw new RuntimeException('Unable to read the Vite build manifest.');
    }

    $manifest = json_decode($manifestContents, true, 512, JSON_THROW_ON_ERROR);
    $builtAssets = $manifest['src/js/app.js'] ?? null;

    if (!is_array($builtAssets) || !isset($builtAssets['file'])) {
        throw new RuntimeException('The Vite build manifest is missing the app entry.');
    }
}

// Shared by every page that renders the services section.
$services = [
    [
        'title' => 'Residential Construction',
        'description' => 'Complete home construction with strong structural work, quality materials, and careful finishing.',
    ],
    [
        'title' => 'Commercial Construction',
        'description' => 'Functional offices, retail spaces, and commercial buildings planned for performance and durability.',
    ],
    [
        'title' => 'General Contracting',
        'description' => 'End-to-end coordination of labour, materials, schedules, vendors, and on-site execution.',
    ],
    [
        'title' => 'Renovation & Remodeling',
        'description' => 'Practical upgrades that improve space, safety, comfort, appearance, and long-term property value.',
    ],
    [
        'title' => 'Project Management',
        'description' => 'Structured planning, cost control, progress monitoring, and clear communication at every stage.',
    ],
    [
        'title' => 'Structural & Civil Work',
        'description' => 'Reliable foundations, RCC work, masonry, waterproofing, and essential civil construction services.',
    ],
];

// Shared by the News & Updates listings across the site.
$newsItems = [
    [
        'category' => 'Press Release',
        'date' => '30 June 2026',
        'title' => 'Bhubaneswar Real Estate Boom: Why Sai Prateek is the Trusted Name',
        'image' => '/public/images/blog3.png',
        'alt' => 'Sai Prateek construction development in Bhubaneswar',
        'href' => '/blog-details',
    ],
    [
        'category' => 'Blog',
        'date' => '15 June 2026',
        'title' => "Sustainable Construction Practices: Sai Prateek's Commitment to Green Bhubaneswar",
        'image' => '/public/images/blog2.png',
        'alt' => 'Sustainable construction by Sai Prateek Constructions',
        'href' => '/blog-details',
    ],
    [
        'category' => 'Blog',
        'date' => '10 June 2026',
        'title' => "Green Building Movement Gains Momentum in Bhubaneswar's Construction Sector",
        'image' => '/public/images/blog1.png',
        'alt' => 'Green building construction in Bhubaneswar',
        'href' => '/blog-details',
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sai Prateek Constructions builds independent houses, duplex homes, luxury apartments, and standalone villas with 9+ years of core experience and 170+ completed projects.">

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <?php if ($isDevelopment): ?>
        <script type="module" src="http://localhost:5174/@vite/client"></script>
        <script type="module" src="http://localhost:5174/src/js/app.js"></script>
    <?php else: ?>
        <?php foreach ($builtAssets['css'] ?? [] as $stylesheet): ?>
            <link rel="stylesheet" href="<?= htmlspecialchars('/' . $stylesheet, ENT_QUOTES, 'UTF-8') ?>">
        <?php endforeach; ?>
        <script type="module" src="<?= htmlspecialchars('/' . $builtAssets['file'], ENT_QUOTES, 'UTF-8') ?>"></script>
    <?php endif; ?>
</head>

<body
    id="top"
    class="min-h-screen bg-white font-sans text-slate-950 antialiased"
    data-page="<?= htmlspecialchars($currentPage, ENT_QUOTES, 'UTF-8') ?>"
    <?= in_array($currentPage, ['gallery', 'blogs', 'blog-details'], true) ? 'data-motion="off"' : '' ?>
>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main>
        <?php if ($viewFile !== null): ?>
            <?php require $viewFile; ?>
        <?php else: ?>
            <section class="mx-auto flex min-h-[50vh] max-w-5xl flex-col items-center justify-center px-6 py-20 text-center">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#ff8200]">404 error</p>
                <h1 class="mt-3 text-4xl font-bold text-slate-950 md:text-5xl">Page not found</h1>
                <p class="mt-4 max-w-lg text-base leading-7 text-slate-600">
                    The page you requested does not exist or has not been published yet.
                </p>
                <a class="mt-8 inline-flex h-12 items-center justify-center rounded-[5px] bg-[#ff8200] px-7 font-bold text-white transition hover:bg-[#e97400]" href="/home">
                    Return Home
                </a>
            </section>
        <?php endif; ?>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
