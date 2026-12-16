<?php
declare(strict_types=1);

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    header('Location: /blogs');
    exit;
}
?>
<section class="relative h-[461px] w-full overflow-hidden bg-black font-[Inter,sans-serif]">
  <!-- Background image + dark overlay -->
  <img
    src="/public/images/home-about-construction.png"
    alt=""
    class="absolute inset-0 h-full w-full object-cover object-center"
    width="1280"
    height="720"
    fetchpriority="high"
    aria-hidden="true"
  />
  <div class="absolute inset-0 bg-black/30"></div>

  <div class="relative mx-auto flex h-full max-w-[1280px] flex-col items-center justify-center px-4 pt-[100px] text-center md:px-[120px]">
    <h2 class="text-[40px] font-bold leading-[48px] text-white md:text-[64px] md:leading-[77px]">
      News &amp; Updates
    </h2>
    <p class="mt-[6px] max-w-[820px] text-[18px] font-semibold leading-[22px] text-white">
      Latest releases, achievements, and insights from Sai Prateek Constructions.
    </p>
  </div>
</section>
<section class="w-full bg-white font-[Inter,sans-serif]">
  <div class="mx-auto min-h-[620px] max-w-[1280px] px-4 py-[64px] md:px-[120px]">
    <div class="grid grid-cols-1 gap-x-[36px] gap-y-[48px] md:grid-cols-3">
      <?php foreach ($newsItems as $item): ?>
        <article class="flex h-full flex-col">
          <img
            src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>"
            alt="<?= htmlspecialchars($item['alt'], ENT_QUOTES, 'UTF-8') ?>"
            class="h-[210px] w-full object-cover object-center"
            width="320"
            height="210"
            loading="lazy"
          />
          <div class="mt-[10px] flex items-center">
            <span class="bg-[#F5820A] px-[11px] py-[9px] text-[14px] font-semibold leading-[18px] text-white"><?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?></span>
            <span class="mx-[7px] h-px flex-1 bg-[#777]"></span>
            <time class="text-[14px] text-[#777]"><?= htmlspecialchars($item['date'], ENT_QUOTES, 'UTF-8') ?></time>
          </div>
          <h3 class="mt-[16px] text-[24px] font-bold leading-[29px] text-black">
            <a class="transition-colors hover:text-[#F5820A]" href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></a>
          </h3>
          <a class="mt-5 inline-flex w-fit items-center font-bold text-[#F5820A] transition-colors hover:text-[#d96f05]" href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>">
            Read More <span class="ml-2" aria-hidden="true">&rarr;</span>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="relative h-[442px] w-full overflow-hidden bg-black font-[Inter,sans-serif]">
  <!-- Background image + dark overlay -->
  <img
    src="/public/images/home-hero-construction.png"
    alt=""
    class="absolute inset-0 h-full w-full object-cover object-[center_58%]"
    width="1280"
    height="720"
    loading="lazy"
    aria-hidden="true"
  />
  <div class="absolute inset-0 bg-black/30"></div>

  <div class="relative mx-auto flex h-full max-w-[1280px] flex-col items-center justify-center px-4 text-center md:px-[120px]">
    <h2 class="max-w-[460px] text-[32px] font-bold leading-[40px] text-white md:text-[48px] md:leading-[58px]">
      Start Building With Confidence
    </h2>
    <p class="mt-[14px] max-w-[420px] text-[18px] font-semibold leading-[22px] text-white">
      Turn your ideas into well-crafted spaces with a partner you can trust at every stage.
    </p>
    <a href="/contact" class="mt-[26px] inline-flex h-[54px] items-center gap-3 rounded-[3px] bg-[#F5820A] px-6 text-[18px] font-semibold text-white transition hover:bg-[#d96f05]">
      Get Started <span class="text-[16px]">&rarr;</span>
    </a>
  </div>
</section>
