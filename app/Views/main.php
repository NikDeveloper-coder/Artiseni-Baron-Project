<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Cuti Cuti Baron Mangrove Tour">
  <title>Cuti Cuti Baron</title>
  <script src="https://cdn.tailwindcss.com"></script>


  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">



</head>

<body class="bg-white text-gray-800">

  <?php
  // fallback values (if DB empty)
  $logoUrl  = !empty($header['logo_url']) ? $header['logo_url'] : base_url('assets/images/png/Logo CCB/Icon CCB White.png');
  $brand    = !empty($header['brand_title']) ? $header['brand_title'] : 'Cuti Cuti Baron';
  $videoUrl = !empty($header['video_url']) ? $header['video_url'] : base_url('assets/images/Banner.mp4');

  // only show active nav (if you later add is_active column)
  // for now show all:
  $nav = $navItems ?? [];
  ?>

  <header id="main-header" class="fixed top-0 left-0 w-full z-50 bg-transparent transition-all duration-500 rounded-b-xl">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-2">
      <a href="<?= base_url('/') ?>" class="flex items-center gap-3">
        <img
          src="<?= esc($logoUrl) ?>"
          alt="<?= esc($brand) ?> Logo"
          class="h-10 w-auto" />

        <h1
          id="logo-text"
          class="text-3xl font-extrabold tracking-tight text-white transition-colors duration-500">
          <?= esc($brand) ?>
        </h1>
      </a>

      <!-- Desktop Navigation -->
      <nav id="nav-links" class="hidden md:flex space-x-8">
        <?php if (empty($nav)): ?>
          <!-- fallback if no nav items in DB -->
          <a href="<?= base_url('/') ?>" class="text-xl nav-item relative text-white font-semibold transition duration-300 group">
            Home
            <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-blue-300 transition-all duration-300 group-hover:w-full"></span>
          </a>
        <?php else: ?>
          <?php foreach ($nav as $item): ?>
            <a href="<?= esc($item['link']) ?>"
              class="text-xl nav-item relative text-white font-semibold transition duration-300 group">
              <?= esc($item['text']) ?>
              <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-blue-300 transition-all duration-300 group-hover:w-full"></span>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </nav>

      <!-- Mobile Menu Button -->
      <button id="menu-btn" class="md:hidden text-white focus:outline-none transition-transform duration-300 hover:scale-110" type="button">
        <svg id="menu-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Mobile Dropdown Menu -->
    <nav id="mobile-menu" class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out md:hidden bg-white/90 backdrop-blur-md rounded-xl shadow-lg mx-4 mt-3 space-y-2">
      <?php if (empty($nav)): ?>
        <a href="<?= base_url('/') ?>" class="block px-6 py-3 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-lg transition">
          Home
        </a>
      <?php else: ?>
        <?php foreach ($nav as $item): ?>
          <a href="<?= esc($item['link']) ?>"
            class="block px-6 py-3 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-lg transition">
            <?= esc($item['text']) ?>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="relative h-screen flex items-center justify-center text-center overflow-hidden">
    <div class="absolute inset-0">
      <video
        autoplay
        loop
        muted
        playsinline
        disablepictureinpicture
        preload="none"
        class="w-full h-full object-cover aspect-square">
        <source src="<?= esc($videoUrl) ?>" type="video/mp4">
      </video>
    </div>
  </section>


  <!-- Description -->
  <section class="p-6 bg-cover flex items-center justify-center text-center overflow-hidden">
    <!-- Content Box -->
    <div class="relative max-w-2xl border border-blue-300 p-10 bg-[<?= esc($description['background_color']); ?>] backdrop-blur-md" data-aos="fade-down">

      <h3 class="text-4xl font-bold mb-6" style="color: <?= esc($description['title_color']); ?>;" data-aos="fade-up"><?= esc($description['title']) ?></h3>
      <!-- Small Line -->
      <div class="w-12 h-0.5 bg-blue-400 mx-auto mb-4"></div>

      <!-- Description -->
      <p class=" mb-6 font-semibold whitespace-pre-line" style="color: <?= esc($description['text_color']); ?>">
        <?= esc($description['description']) ?>
      </p>
    </div>

  </section>

  <!-- About Us -->
  <?php
  $sid        = $settings['section_id'] ?? 'about';
  $title      = $settings['title'] ?? 'Why Choose Us';
  $titleColor = $settings['title_color'] ?? '#1f2937';

  $bgType = $settings['section_bg_type'] ?? 'color';
  $bgVal  = $settings['section_bg'] ?? '#ffffff';

  $sectionStyle = ($bgType === 'image')
    ? "background-image:url('" . esc($bgVal) . "'); background-size:cover; background-position:center;"
    : "background:" . esc($bgVal) . ";";

  echo $settings['id'];
  ?>

  <!--Card Section--!>
  <section class="p-6 bg-cover text-center" id="<?= esc($sid) ?>" style="<?= $sectionStyle ?>">
    <h3 class="text-4xl font-bold mb-6" data-aos="fade-up" style="color: <?= esc($titleColor) ?>;">
      <?= esc($title) ?>
    </h3>

    <div class="flex flex-wrap justify-center gap-6 p-4">
      <?php if (!empty($cards)): ?>
        <?php foreach ($cards as $c): ?>
          <?php
          // Card styles (defaults)
          $cardBg    = $c['card_bg'] ?? '#023e8a';
          $textColor = $c['text_color'] ?? '#ffffff';
          $hoverBg   = $c['hover_bg'] ?? '#93c5fd';  // close to hover:bg-blue-300
          $hoverText = $c['hover_text'] ?? '#d1d5db'; // close to hover:text-gray-300

          $aos   = $c['aos'] ?? 'zoom-in';
          $delay = (int)($c['aos_delay'] ?? 0);
          ?>

          <div
            class="w-64 sm:w-60 md:w-64 h-auto min-h-72 flex flex-col items-center justify-center
                 text-center rounded-lg shadow-md transition p-4"
            data-aos="<?= esc($aos) ?>"
            data-aos-delay="<?= esc((string)$delay) ?>"
            style="background: <?= esc($cardBg) ?>; color: <?= esc($textColor) ?>;"
            onmouseenter="this.style.background='<?= esc($hoverBg) ?>'; this.style.color='<?= esc($hoverText) ?>';"
            onmouseleave="this.style.background='<?= esc($cardBg) ?>'; this.style.color='<?= esc($textColor) ?>';">
            <?php if (!empty($c['icon'])): ?>
              <img src="<?= esc($c['icon']) ?>" class="w-12 h-12 mb-3" alt="<?= esc($c['heading'] ?? 'Icon') ?>">
            <?php endif; ?>

            <h3 class="font-bold text-lg mb-1"><?= esc($c['heading'] ?? '') ?></h3>
            <p class="text-sm"><?= esc($c['description'] ?? '') ?></p>
          </div>

        <?php endforeach; ?>
      <?php else: ?>
        <!-- fallback if no cards -->
  <div class="text-sm text-gray-500">No cards configured yet.</div>
<?php endif; ?>
</div>
</section>

<!-- Book Now Section -->
<section id="book" class="py-14 my-12 mx-6" data-aos="fade-down" data-aos-delay="150">
  <div class="max-w-7xl mx-auto">

    <!-- Title -->
    <div class="text-center mb-10">
      <h2 class="text-3xl font-bold text-slate-800">Book Now</h2>
      <p class="mt-2 text-slate-500 text-sm">
        Choose your trusted vendor and book instantly
      </p>
    </div>

    <?php if (empty($vendor)): ?>
      <div class="text-center text-slate-500 py-10">
        No vendors available.
      </div>
    <?php else: ?>

      <div class="relative">

        <!-- SCROLLER -->
        <div
          id="vendorScroller"
          class="flex gap-6
                 overflow-x-auto
                 pb-6
                 scroll-smooth
                 snap-x snap-mandatory
                 cursor-grab active:cursor-grabbing
                 [-webkit-overflow-scrolling:touch]
                 [scrollbar-width:none]
                 [&::-webkit-scrollbar]:hidden">

          <?php foreach ($vendor as $v): ?>
            <div class="snap-start shrink-0 w-[85%] sm:w-[360px]">

              <!-- CARD -->
              <div
                class="bg-white border border-slate-200
                       rounded-xl shadow-sm
                       hover:shadow-md transition">

                <!-- Image -->
                <img
                  src="<?= base_url("assets/images/png/static.png") ?>"
                  alt="<?= esc($v['vendor_name'] ?? 'Vendor') ?>"
                  loading="lazy"
                  class="rounded-t-xl h-48 w-full object-cover" />

                <!-- Content -->
                <div class="p-6 text-center">

                  <!-- Badge -->
                  <span
                    class="inline-flex items-center
                           bg-teal-100 text-teal-700
                           text-xs font-medium
                           px-2 py-0.5 rounded-full">
                    Trusted Vendor
                  </span>

                  <!-- Title -->
                  <h3 class="mt-3 mb-2 text-xl font-semibold text-slate-800">
                    <?= esc($v['vendor_name'] ?? 'Unknown Vendor') ?>
                  </h3>

                  <p class="text-sm text-slate-500 mb-5">
                    Fast booking • Verified partner
                  </p>

                  <!-- Buttons -->
                  <div class="flex gap-3 justify-center">

                    <a
                      href="<?= site_url('detail/' . urlencode($v['vendor_name'] ?? '')) ?>"
                      class="inline-flex items-center
                             text-slate-700
                             border border-slate-300
                             hover:bg-slate-100
                             font-medium rounded-lg
                             text-sm px-4 py-2.5
                             transition">
                      Read more
                    </a>

                    <?php if (!session()->get('booking_channel') == 'physical'): ?>
                    <a
                      href="<?= site_url('packageBooking/' . urlencode($v['vendor_name'] ?? '')) ?>"
                      class="inline-flex items-center
                             text-white bg-teal-500
                             hover:bg-teal-600
                             font-semibold rounded-lg
                             text-sm px-4 py-2.5
                             shadow-sm
                             transition
                             focus:outline-none
                             focus-visible:ring-2
                             focus-visible:ring-teal-400">
                      Book Now
                    </a>
                    <?php else: ?>
                    <a
                      href="<?= site_url('packageBooking/physical/' . urlencode($v['vendor_name'] ?? '')) ?>"
                      class="inline-flex items-center
                             text-white bg-teal-500
                             hover:bg-teal-600
                             font-semibold rounded-lg
                             text-sm px-4 py-2.5
                             shadow-sm
                             transition
                             focus:outline-none
                             focus-visible:ring-2
                             focus-visible:ring-teal-400">
                      Book Now
                    </a>
                      
                    <?php endif; ?>

                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>

        </div>

        <!-- Scroll Hint -->
        <p class="mt-4 text-center text-sm text-slate-500 lg:hidden">
          Tip: swipe left or right to see more
        </p>

      </div>
    <?php endif; ?>
  </div>
</section>



<!-- Carousel -->
<section id="gallery" class="py-12">
  <div class="w-full relative">
    <div class="swiper multiple-slide-carousel swiper-container relative">
      <div class="swiper-wrapper mb-16">

        <?php if (!empty($carouselItems)): ?>
          <?php foreach ($carouselItems as $it): ?>
            <div class="swiper-slide">
              <div class="rounded-2xl h-96 flex justify-center items-center">
                <img
                  src="<?= esc($it['image_url']) ?>"
                  alt="<?= esc($it['alt_text'] ?? '') ?>"
                  class="rounded-2xl h-96 object-cover w-full"
                  loading="lazy" />
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <!-- fallback if no images in DB -->
          <div class="swiper-slide">
            <div class="rounded-2xl h-96 flex justify-center items-center bg-base-200">
              <span class="text-gray-500 text-sm">No carousel images yet.</span>
            </div>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </div>


</section>


</div>
</section>
<!-- Footer -->
<footer
  id="footer"
  class="text-white text-center text-sm py-6"
  data-aos="fade-down"
  style="background: #023e8a">
  <div class="mx-auto w-full max-w-7xl px-4 py-4 lg:py-2 justify-center items-center">
    <div class="w-full flex justify-center">

      <div
        class="grid grid-cols-1 md:grid-cols-[auto_auto]
         items-center justify-center
         gap-6 md:gap-10
         text-center md:pl-32">

        <!-- LOGO -->
        <div class="flex items-center justify-center pl-12">
          <img
            src="<?= base_url('assets/images/png/Logo CCB/CCB_White_NEW.png') ?>"
            class="h-40 -translate-y-4 md:-ml-12"
            alt="CCB Logo" />
        </div>

        <!-- LINKS -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-8 sm:gap-6 justify-center">

          <!-- LINKS -->
          <div>
            <h2 class="mb-6 text-sm font-semibold uppercase border-b border-white pb-1">
              Links
            </h2>
            <ul class="text-gray-300 font-medium">
              <li class="mb-4">
                <a href="<?= base_url('/') ?>" class="hover:underline hover:text-white">
                  Home
                </a>
              </li>
              <li>
                <a href="<?= site_url('packageBooking') ?>" class="hover:underline hover:text-white">
                  Book Now
                </a>
              </li>
            </ul>
          </div>

          <!-- FOLLOW US -->
          <div>
            <h2 class="mb-6 text-sm font-semibold uppercase border-b border-white pb-1">
              Follow us
            </h2>
            <ul class="text-gray-300 font-medium">
              <li class="mb-4">
                <a href="<?= $social_media['facebook'] ?? 'https://www.facebook.com/malibestresort' ?>"
                  class="hover:underline hover:text-white">
                  Facebook
                </a>
              </li>
              <li>
                <a href="<?= $social_media['instagram'] ?? 'https://www.instagram.com/malibestresort' ?>"
                  class="hover:underline hover:text-white">
                  Instagram
                </a>
              </li>
            </ul>
          </div>

          <!-- CONTACT -->
          <div class="col-span-2 sm:col-span-1 text-center sm:mb-6">
            <h2
              class="mb-6 text-sm font-semibold uppercase
                 inline-block border-b border-white pb-1 w-48">
              Contact
            </h2>
            <ul class="text-gray-300 font-medium">
              <li class="mb-4">
                <a href="#" class="hover:underline hover:text-white">Whatsapp</a>
              </li>
              <li class="mb-8">
                <a href="#" class="hover:underline hover:text-white">Email</a>
              </li>
            </ul>
          </div>

        </div>

      </div>
    </div>



    <!-- PAYMENT METHOD -->
    <div class="max-w-8xl mx-auto">
      <h2 class="mb-8 text-center text-sm font-semibold uppercase border-b border-white pb-1">
        Payment Methods
      </h2>

      <div class="flex flex-wrap justify-center gap-6 mt-4">
        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/FPX.png') ?>" class="h-12 rounded-lg" alt="FPX">
        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/MAYBANKQRPAY.png') ?>" class="h-12 rounded-lg" alt="Maybank QRPay">
        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/TNG.png') ?>" class="h-12 rounded-lg" alt="TNG">
        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/BOOST.png') ?>" class="h-12 rounded-lg" alt="Boost">
        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/GRABPAY.png') ?>" class="h-12 rounded-lg" alt="GrabPay">
        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/PAYLATERGRAB.png') ?>" class="h-12 rounded-lg" alt="Grab PayLater">
        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/SHOPEEPAY.png') ?>" class="h-12 rounded-lg" alt="ShopeePay">
        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/MASTERCARD.png') ?>" class="h-12 rounded-lg" alt="Mastercard">
        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/VISA.png') ?>" class="h-12 rounded-lg" alt="Visa">
      </div>
    </div>



    <hr
      class="my-6 border-gray-200 sm:mx-auto dark:border-white lg:my-8" />

    <div
      class="sm:flex sm:items-center sm:justify-between text-gray-300 text-xs leading-tight">
      <!-- Logo + Company Info -->
      <div class="flex flex-col items-center sm:items-start mb-4 sm:mb-0">
        <img
          src="<?= base_url('assets/images/png/Logo CCB/De Baron Holiday.png') ?>"
          alt="Cuti Cuti Baron Logo"
          class="h-20 mb-2" />

        <span class="text-center sm:text-left block">
          Operated by:<br />
          DE BARON HOLIDAYS SDN BHD<br />
          855648-A (KPL/LN 6195)<br />
        </span>
      </div>
      <div class="flex justify-center mt-4 sm:justify-start sm:mt-0">
        <a href="<?= $social_media['facebook'] ?? 'https://www.facebook.com/malibestresort/' ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
          <img src="<?= base_url('assets/images/png/link/Facebook.png') ?>" alt="Facebook" class="w-16 h-12 hover:opacity-80" />
        </a>

        <a href="<?= $social_media['tiktok'] ?? 'https://www.tiktok.com/@malibestresort' ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
          <img src="<?= base_url('assets/images/png/link/Tiktok.png') ?>" alt="TikTok" class="w-16 h-12 hover:opacity-80" />
        </a>

        <a href="<?= $social_media['instagram'] ?? 'https://www.instagram.com/malibestresort/' ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
          <img src="<?= base_url('assets/images/png/link/Instagram.png') ?>" alt="Instagram" class="w-16 h-12 hover:opacity-80" />
        </a>

        <a href="<?= $social_media['youtube'] ?? 'https://www.youtube.com/@malibestresort3930' ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
          <img src="<?= base_url('assets/images/png/link/Youtube.png') ?>" alt="YouTube" class="w-16 h-12 hover:opacity-80" />
        </a>
      </div>

    </div>
  </div>
  <div class="mt-auto pt-4">
    <p class="text-center text-xs text-white">
      © Copyright <?= date('Y') ?> Developed by Artiseni Sdn Bhd
    </p>
  </div>

</footer>


<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?= base_url('assets/js/script.js') ?>"></script>
<script src="<?= base_url('assets/js/carousel.js') ?>"></script>
<script src="<?= base_url('assets/js/MobileMenu.js') ?>"></script>

</body>

</html>