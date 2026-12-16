<?php
declare(strict_types=1);

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    header('Location: /blog-details');
    exit;
}
?>
<section class="w-full font-sans text-white bg-[#2f7bbf] bg-[url('/public/images/home-about-construction.png')] bg-cover bg-center bg-no-repeat">
  <div class="w-[1280px] max-w-full h-[461px] max-lg:h-auto mx-auto px-[120px] max-lg:px-8 max-sm:px-5 max-lg:py-24 pt-[116px] flex flex-col items-center text-center">

    <!-- Category + date -->
    <div class="flex items-center gap-5 max-sm:flex-col max-sm:gap-3">
      <span class="inline-flex items-center justify-center h-[54px] px-[25px] bg-[#f58208] text-white font-semibold text-lg rounded">
        Architecture
      </span>
      <span class="font-semibold text-lg">jan 10,2026</span>
    </div>

    <!-- Title -->
    <h1 class="mt-[22px] max-w-[760px] font-bold text-[64px] leading-[77px] max-lg:text-5xl max-lg:leading-[58px] max-sm:text-4xl max-sm:leading-[44px]">
      Smart Design Tips for Commercial Spaces
    </h1>

  </div>
</section>

<!-- Overlapping breadcrumb -->
<div class="relative z-20 mx-auto -mt-9 w-[1040px] max-w-[calc(100%-40px)]">
  <nav class="flex min-h-[72px] flex-wrap items-center gap-3 rounded-[4px] border border-black/5 bg-white px-7 py-4 text-[15px] text-[#555] shadow-[0_20px_48px_rgba(7,11,51,0.20),0_6px_16px_rgba(7,11,51,0.10)]" aria-label="Breadcrumb">
    <a href="/home" class="font-semibold text-[#070b33] hover:text-[#f58208]">Home</a>
    <span class="text-[#f58208]" aria-hidden="true">/</span>
    <a href="/blogs" class="font-semibold text-[#070b33] hover:text-[#f58208]">Blogs</a>
    <span class="text-[#f58208]" aria-hidden="true">/</span>
    <span class="min-w-0 truncate" aria-current="page">Smart Design Tips for Commercial Spaces</span>
  </nav>
</div>

<section class="w-[1280px] max-w-full mx-auto bg-white font-sans">
  <article class="w-full min-h-[817px] max-lg:min-h-0 px-[120px] max-lg:px-8 max-sm:px-5 pt-[44px] pb-10 max-lg:py-12 text-black">

    <!-- Featured demo image -->
    <img
      src="/public/images/blog1.png"
      alt="Modern construction project featured in the article"
      class="mb-9 h-[420px] w-full rounded-[4px] object-cover object-center shadow-[0_16px_36px_rgba(7,11,51,0.14)] max-lg:h-[340px] max-sm:h-[230px]"
      width="1040"
      height="420"
    />

    <!-- Intro -->
    <p class="text-lg leading-[19px] max-lg:leading-7 max-sm:text-base">
      Modern construction projects demand more than solid structures. Today's builders and developers need processes that improve site safety, keep schedules on track and deliver lasting value to every client. Smart construction planning focuses on combining quality materials, skilled workmanship and clear communication to create buildings that perform well for decades.
    </p>

    <!-- Section 1 -->
    <h2 class="mt-[30px] font-bold text-[26px] leading-8 max-sm:text-xl">Plan Before You Build</h2>
    <p class="mt-[22px] text-lg leading-[19px] max-lg:leading-7 max-sm:text-base">
      Detailed planning is the foundation of every successful project. Site surveys, soil testing and accurate cost estimates help teams avoid costly changes later. A well-prepared schedule with clear milestones keeps contractors, suppliers and clients aligned from the first day on site.
    </p>

    <!-- Section 2 -->
    <h2 class="mt-[24px] font-bold text-[26px] leading-8 max-sm:text-xl">Choose Quality Materials</h2>
    <p class="mt-[22px] text-lg leading-[19px] max-lg:leading-7 max-sm:text-base">
      The right materials decide how long a building lasts and how much it costs to maintain. Reinforced concrete, certified steel and weather-resistant finishes may cost more upfront, but they reduce repairs and protect the investment over the life of the property.
    </p>

    <!-- Section 3 -->
    <h2 class="mt-[24px] font-bold text-[26px] leading-8 max-sm:text-xl">Put Safety First</h2>
    <p class="mt-[22px] text-lg leading-[19px] max-lg:leading-7 max-sm:text-base">
      A safe site is a productive site. Regular safety briefings, proper protective equipment and daily equipment checks reduce accidents and delays. Teams that treat safety as a habit, not a checklist, finish projects faster and with fewer problems.
    </p>

    <!-- Section 4 -->
    <h2 class="mt-[24px] font-bold text-[26px] leading-8 max-sm:text-xl">Use Skilled Teams and Modern Tools</h2>
    <p class="mt-[22px] text-lg leading-[19px] max-lg:leading-7 max-sm:text-base">
      Experienced engineers, architects and site supervisors bring accuracy to every stage of the build. Combined with modern tools such as 3D modelling, drone surveys and project tracking software, they spot issues early and keep work within budget.
    </p>

    <!-- Section 5 -->
    <h2 class="mt-[24px] font-bold text-[26px] leading-8 max-sm:text-xl">Finish with Quality Checks and After Care</h2>
    <p class="mt-[22px] text-lg leading-[19px] max-lg:leading-7 max-sm:text-base">
      A project is only complete when every detail is inspected and approved. Final quality checks, a clean handover and reliable after-care support give owners confidence that their building will perform well long after the last brick is laid.
    </p>

  </article>
</section>

<section class="w-[1280px] max-w-full mx-auto bg-white font-sans">
  <div class="w-full h-[563px] max-lg:h-auto px-[120px] max-lg:px-8 max-sm:px-5 pt-[53px] pb-12 max-lg:py-12 flex items-start gap-[93px] max-lg:flex-col max-lg:gap-10">

    <!-- Left content -->
    <div class="w-[320px] max-w-full shrink-0 pt-[4px]">
      <div class="flex items-center border-l-[5px] border-[#f58208] pl-[10px] h-[29px]">
        <span class="font-serif font-bold text-[17px] leading-5 text-black">More Vlogs</span>
      </div>

      <h2 class="mt-[20px] font-bold text-[36px] leading-[44px] text-black max-sm:text-3xl">
        More blogs and Insights
      </h2>

      <a href="#" class="mt-[22px] inline-flex items-center gap-2 h-[54px] px-[25px] bg-[#f58208] hover:bg-[#dd7406] text-white font-semibold text-xl rounded transition">
        Our Work
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>

    <!-- Right blog list -->
    <div class="flex-1 w-full max-w-[653px] flex flex-col gap-[26px]">

      <!-- Blog 1 -->
      <article class="group flex items-stretch justify-between gap-[9px] pb-[6px] border-b-2 border-gray-300 max-sm:flex-col max-sm:gap-4">
        <div class="flex flex-col w-[336px] max-w-full">
          <div class="flex items-center">
            <span class="inline-flex items-center justify-center h-[37px] px-[11px] bg-[#f58208] text-white font-semibold text-base">Architecture</span>
            <span class="ml-[18px] flex-1 h-px bg-[#555]"></span>
            <span class="ml-[22px] text-[#777] text-base whitespace-nowrap">Jan 10, 2026</span>
          </div>
          <h3 class="mt-[48px] font-bold text-[26px] leading-[29px] text-black max-sm:text-xl">Essential steps for successful project</h3>
          <a href="#" aria-label="Read blog" class="mt-auto mb-[6px] w-[40px] h-[40px] border border-black flex items-center justify-center hover:bg-black hover:text-white transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </div>
        <img src="/public/images/blog2.png" alt="Construction site with machinery" class="w-[317px] h-[211px] max-sm:w-full max-sm:h-[220px] object-cover shrink-0" />
      </article>

      <!-- Blog 2 -->
      <article class="group flex items-stretch justify-between gap-[9px] pb-[6px] border-b-2 border-gray-300 max-sm:flex-col max-sm:gap-4">
        <div class="flex flex-col w-[336px] max-w-full">
          <div class="flex items-center">
            <span class="inline-flex items-center justify-center h-[37px] px-[11px] bg-[#f58208] text-white font-semibold text-base">Architecture</span>
            <span class="ml-[18px] flex-1 h-px bg-[#555]"></span>
            <span class="ml-[22px] text-[#777] text-base whitespace-nowrap">Jan 10, 2026</span>
          </div>
          <h3 class="mt-[48px] font-bold text-[26px] leading-[29px] text-black max-sm:text-xl">Essential steps for successful project</h3>
          <a href="#" aria-label="Read blog" class="mt-auto mb-[6px] w-[40px] h-[40px] border border-black flex items-center justify-center hover:bg-black hover:text-white transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </div>
        <img src="/public/images/blog3.png" alt="Modern building construction project" class="w-[317px] h-[211px] max-sm:w-full max-sm:h-[220px] object-cover shrink-0" />
      </article>

    </div>
  </div>
</section>
<section class="w-full font-sans text-white bg-[#0b1a24] bg-[url('/public/images/banner.png')] bg-cover bg-center bg-no-repeat">
  <div class="w-[1280px] max-w-full h-[442px] max-lg:h-auto mx-auto px-[120px] max-lg:px-8 max-sm:px-5 max-lg:py-20 pt-[126px] flex flex-col items-center text-center">

    <h2 class="font-bold text-[48px] leading-[58px] max-sm:text-4xl max-sm:leading-[44px]">
      Our Confidence
    </h2>

    <p class="mt-[14px] max-w-[440px] font-semibold text-xl leading-[24px] max-sm:text-base max-sm:leading-6">
      Turn your ideas into well-crafted spaces with a partner you can trust at every stage.
    </p>

    <a href="#" class="mt-[22px] inline-flex items-center gap-3 h-[54px] px-6 bg-[#f58208] hover:bg-[#dd7406] text-white font-semibold text-xl rounded transition">
      Get Started
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
    </a>

  </div>
</section>
