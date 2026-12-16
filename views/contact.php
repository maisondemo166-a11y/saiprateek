<?php
declare(strict_types=1);

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    header('Location: /contact');
    exit;
}
?>
<section class="w-[1280px] max-w-full mx-auto bg-white font-sans">
  <div class="w-full min-h-[1130px] max-lg:min-h-0 px-[120px] max-lg:px-8 max-sm:px-5 pt-[70px] pb-[70px] max-lg:py-12">

    <!-- Label -->
    <div class="flex items-center gap-[9px] border-l-[5px] border-[#f58208] pl-[10px] h-[30px]">
      <span class="font-serif font-bold text-[17px] leading-5 text-black">Contact Us</span>
    </div>

    <!-- Heading -->
    <h2 class="mt-[30px] pl-[11px] max-sm:pl-0 font-bold text-[64px] leading-[77px] text-[#2f2a2a] max-lg:text-5xl max-lg:leading-[58px] max-sm:text-4xl max-sm:leading-[44px]">
      Your<br />
      <span class="text-[#f58208]">Construction<br />Partner</span> Awaits
    </h2>

    <p class="mt-5 max-w-[720px] pl-[11px] text-[17px] leading-7 text-[#4B5563] max-sm:pl-0">
      Start your project with a team backed by 9+ years of core experience, 170+ completed projects, and a commitment to quality, transparency, and timely delivery.
    </p>

    <!-- Form card -->
    <form
    action="/backend/contact_submit.php"
    method="POST"
    data-contact-form
    class="mt-[22px] w-full border border-gray-400 rounded-[22px] px-[37px] pt-[54px] pb-[44px] max-sm:px-5 max-sm:pt-8 max-sm:pb-8">

    <div class="hidden" aria-hidden="true">
        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off" /></label>
    </div>

    <!-- Row 1 -->
    <div class="grid grid-cols-2 gap-x-[20px] max-md:grid-cols-1 max-md:gap-y-5">

        <!-- Full Name -->
        <label class="flex items-center gap-3 h-[60px] px-[30px] border border-black rounded-[16px] bg-white">

            <svg class="w-6 h-6 shrink-0 text-black"
                fill="none" stroke="currentColor"
                stroke-width="1.6" viewBox="0 0 24 24">
                <circle cx="12" cy="8" r="4"/>
                <path stroke-linecap="round"
                    d="M4 21c0-4 3.6-6 8-6s8 2 8 6z"/>
            </svg>

            <input
                type="text"
                name="name"
                placeholder="Full Name*"
                aria-label="Full Name"
                maxlength="150"
                required
                class="w-full bg-transparent outline-none text-black text-2xl placeholder-black max-sm:text-lg"
            />

        </label>

        <!-- Email Address -->
        <label class="flex items-center gap-3 h-[60px] px-[30px] border border-black rounded-[16px] bg-white">

            <svg class="w-6 h-6 shrink-0 text-black"
                fill="none" stroke="currentColor"
                stroke-width="1.6" viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="14" rx="2"/>
                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M3 7l9 6 9-6"/>
            </svg>

            <input
                type="email"
                name="email"
                placeholder="Email Address*"
                aria-label="Email Address"
                maxlength="150"
                required
                class="w-full bg-transparent outline-none text-black text-2xl placeholder-black max-sm:text-lg"
            />

        </label>

    </div>

    <!-- Row 2 -->
    <div class="mt-[50px] max-md:mt-5 grid grid-cols-2 gap-x-[20px] max-md:grid-cols-1 max-md:gap-y-5">

        <!-- Phone Number -->
        <label class="flex items-center gap-3 h-[60px] px-[30px] border border-black rounded-[16px] bg-white">

            <svg class="w-6 h-6 shrink-0 text-black"
                fill="none" stroke="currentColor"
                stroke-width="1.6" viewBox="0 0 24 24">
                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/>
            </svg>

            <input
                type="tel"
                name="mobile"
                placeholder="Phone Number*"
                aria-label="Phone Number"
                maxlength="20"
                required
                class="w-full bg-transparent outline-none text-black text-2xl placeholder-black max-sm:text-lg"
            />

        </label>

        <!-- Service Required -->
        <label class="flex items-center gap-3 h-[60px] px-[30px] border border-black rounded-[16px] bg-white">

            <svg class="w-6 h-6 shrink-0 text-black"
                fill="none" stroke="currentColor"
                stroke-width="1.6" viewBox="0 0 24 24">
                <rect x="5" y="3" width="14" height="5" rx="1.5"/>
                <rect x="5" y="10" width="14" height="5" rx="1.5"/>
                <rect x="5" y="17" width="14" height="4" rx="1.5"/>
            </svg>

            <select
                name="service"
                aria-label="Service Required"
                class="w-full bg-transparent outline-none text-black text-2xl max-sm:text-lg">

                <option value="">Service Required</option>
                <option value="Design">Design</option>
                <option value="Construction">Construction</option>
                <option value="After Care">After Care</option>

            </select>

        </label>

    </div>

    <!-- Message -->
    <label class="mt-[35px] max-md:mt-5 flex items-start gap-3 h-[152px] px-[12px] pt-[11px] border border-black rounded-[16px] bg-white">

        <svg class="w-6 h-6 shrink-0 text-black"
            fill="none" stroke="currentColor"
            stroke-width="1.6" viewBox="0 0 24 24">
            <path stroke-linejoin="round"
                d="M4 4h16v12h-9l-5 4v-4H4zM8 9h8M8 12h5"/>
        </svg>

        <textarea
            name="message"
            placeholder="Your Message"
            aria-label="Your Message"
            maxlength="10000"
            class="w-full h-full resize-none bg-transparent outline-none text-black text-2xl placeholder-black max-sm:text-lg"></textarea>

    </label>

    <!-- Checkbox -->
    <label class="mt-[42px] flex items-center gap-[14px] pl-[5px] cursor-pointer">

        <input
            type="checkbox"
            name="consent"
            value="1"
            required
            class="w-[18px] h-[18px] accent-[#f58208]"
        />

        <span class="text-[#333] text-xl tracking-wide max-sm:text-base">
            I agree to be contacted by the team
        </span>

    </label>

    <!-- Submit -->
    <button
        type="submit"
        data-contact-submit
        class="mt-[30px] w-full h-[54px] bg-[#f58208] hover:bg-[#dd7406] text-white font-semibold text-lg rounded-[4px] inline-flex items-center justify-center gap-2 transition">

        Send Message

        <svg class="w-5 h-5"
            fill="none" stroke="currentColor"
            stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round"
                stroke-linejoin="round"
                d="M5 12h14M13 6l6 6-6 6"/>
        </svg>

    </button>

    <p class="mt-[30px] text-center text-[#333] text-lg">
        Required field*
    </p>

    <p class="mt-4 hidden rounded-lg px-4 py-3 text-center text-base font-semibold" role="status" data-contact-status></p>

</form>

  </div>
</section>
