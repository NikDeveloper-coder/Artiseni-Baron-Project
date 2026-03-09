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

  <!--Card Section-->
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
  <section id="book" class="my-12 mx-6" data-aos="fade-down" data-aos-delay="150">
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
                  class="bg-white border border-blue-100
                   rounded-2xl overflow-hidden
                   shadow-md hover:shadow-xl
                   hover:-translate-y-1
                   transition duration-30">

                  <!-- Image -->
                  <div class="relative">
                    <img
                      src="<?= base_url("assets/images/png/static.png") ?>"
                      alt="<?= esc($v['vendor_name'] ?? 'Vendor') ?>"
                      loading="lazy"
                      class="h-52 w-full object-cover" />

                    <!-- Gradient Overlay -->
                    <div class="absolute inset-0 bg-linear-to-t from-blue-900/60 to-transparent"></div>

                    <!-- Badge -->
                    <span
                      class="absolute top-4 left-4
                     bg-white/90 backdrop-blur-sm
                     text-blue-600
                     text-xs font-semibold
                     px-3 py-1 rounded-full
                     shadow">
                      Trusted Vendor
                    </span>
                  </div>

                  <!-- Content -->
                  <div class="p-6 text-center space-y-3">

                    <!-- Title -->
                    <h3 class="text-2xl font-bold text-blue-900">
                      <?= esc($v['vendor_name'] ?? 'Unknown Vendor') ?>
                    </h3>

                    <!-- Subtitle -->
                    <p class="text-sm text-blue-500">
                      Fast booking • Verified partner
                    </p>

                    <!-- Buttons -->
                    <div class="flex gap-3 justify-center pt-3">

                      <a
                        href="<?= site_url('detail/' . urlencode($v['vendor_name'] ?? '')) ?>"
                        class="inline-flex items-center
                        border border-blue-500
                        text-blue-600
                        hover:bg-blue-50
                        font-medium rounded-lg
                        text-sm px-5 py-2.5
                        transition">
                        Read More
                      </a>

                      <?php if (!session()->get('booking_channel') == 'physical'): ?>
                        <a
                          href="<?= site_url('packageBooking/' . urlencode($v['vendor_name'] ?? '')) ?>"
                          class="inline-flex items-center
                          border border-blue-500
                          text-white
                          bg-blue-600   
                          hover:bg-blue-700                          
                          font-medium rounded-lg
                          text-sm px-5 py-2.5
                          transition">
                          Book Now
                        </a>
                      <?php else: ?>
                        <a
                          href="<?= site_url('packageBooking/physical/' . urlencode($v['vendor_name'] ?? '')) ?>"
                          class="inline-flex items-center
                          border border-blue-500
                          text-white
                          bg-blue-600   
                          hover:bg-blue-700                          
                          font-medium rounded-lg
                          text-sm px-5 py-2.5
                          transition">
                          Book Now
                        </a>
                      <?php endif; ?>

                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>

            <?php
            $vendorCount = count($vendor);
            $ghostCards = max(0, 4 - $vendorCount);

            for ($i = 0; $i < $ghostCards; $i++): ?>

              <div class="snap-start shrink-0 w-[85%] sm:w-[360px] opacity-40 pointer-events-none">

                <div class="bg-white border border-dashed border-slate-300
                rounded-2xl overflow-hidden
                shadow-sm">

                  <div class="h-52 w-full bg-slate-100 flex items-center justify-center">
                    <span class="text-slate-400 text-sm">Coming Soon</span>
                  </div>

                  <div class="p-6 text-center space-y-3">
                    <h3 class="text-xl font-semibold text-slate-400">
                      More Vendors Soon
                    </h3>
                    <p class="text-sm text-slate-400">
                      Stay tuned for new partners
                    </p>
                  </div>

                </div>

              </div>

            <?php endfor; ?>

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
  <section id="gallery">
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
  <?php include("footer/footer.php"); ?>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="<?= base_url('assets/js/script.js') ?>"></script>
  <script src="<?= base_url('assets/js/carousel.js') ?>"></script>
  <script src="<?= base_url('assets/js/MobileMenu.js') ?>"></script>

</body>

</html>