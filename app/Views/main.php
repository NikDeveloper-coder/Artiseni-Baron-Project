<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Cuti Cuti Baron Mangrove Tour">
  <title>Cuti Cuti Baron</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    /* Custom skeleton animation - 1.5 seconds */
    @keyframes skeleton-pulse {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: 0.5;
      }
    }

    .animate-skeleton {
      animation: skeleton-pulse 1.5s ease-in-out infinite;
    }
  </style>

  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>

<body class="bg-white text-gray-800 overflow-x-hidden">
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
    <div class="w-full flex justify-between items-center px-4 py-3 sm:py-4">

      <a href="<?= base_url('/') ?>" class="flex items-center gap-3 group">
        <?php if (empty($logoUrl) || $logoUrl === base_url('assets/images/png/Logo CCB/Icon CCB White.png')): ?>
          <div role="status" class="flex items-center gap-3">
            <div class="h-10 w-10 bg-gray-300/50 rounded-lg animate-pulse"></div>
            <div class="h-8 w-32 bg-gray-300/50 rounded-full animate-pulse"></div>
            <span class="sr-only">Loading header...</span>
          </div>
        <?php else: ?>
          <div class="bg-blue-600 rounded-xl p-1.5 shadow-md transition-all duration-300 group-hover:shadow-lg group-hover:scale-105">
            <img src="<?= esc($logoUrl) ?>" alt="<?= esc($brand) ?> Logo" class="h-5 w-5 sm:h-6 sm:w-6" />
          </div>
          <h1 id="logo-text" class="text-lg sm:text-xl md:text-2xl lg:text-3xl font-extrabold tracking-tight text-white transition-colors duration-500 group-hover:text-blue-700">
            <?= esc($brand) ?>
          </h1>
        <?php endif; ?>
      </a>

      <nav id="nav-links-container" class="hidden md:flex items-center space-x-6 lg:space-x-8">
        <?php if (empty($nav)): ?>
          <div role="status" class="flex space-x-6">
            <div class="h-5 w-16 bg-gray-300/50 rounded-full animate-pulse"></div>
            <div class="h-5 w-20 bg-gray-300/50 rounded-full animate-pulse"></div>
            <div class="h-5 w-16 bg-gray-300/50 rounded-full animate-pulse"></div>
          </div>
        <?php else: ?>
          <?php foreach ($nav as $item): ?>
            <a href="<?= esc($item['link']) ?>" class="nav-item relative text-white font-semibold text-base lg:text-xl transition-all duration-300 py-2 hover:text-blue-700">
              <?= esc($item['text']) ?>
              <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-blue-400 transition-all duration-300 group-hover:w-full"></span>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </nav>

      <div class="md:hidden flex items-center">
        <?php if (empty($nav)): ?>
          <div class="h-8 w-8 bg-gray-300/50 rounded-lg animate-pulse"></div>
        <?php else: ?>
          <button id="menu-btn" class="text-white focus:outline-none transition-transform duration-300 hover:scale-110 active:scale-95 z-50">
            <svg id="menu-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        <?php endif; ?>
      </div>
    </div>

    <nav id="mobile-menu" class="md:hidden max-h-0 overflow-hidden bg-white/95 backdrop-blur-md rounded-2xl shadow-xl mx-3 sm:mx-4 transition-all duration-500 ease-in-out">
      <div class="p-3 space-y-1">
        <?php if (!empty($nav)): ?>
          <?php foreach ($nav as $index => $item): ?>
            <a href="<?= esc($item['link']) ?>"
              class="block px-5 py-3.5 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-xl transition-all duration-300 transform hover:translate-x-1"
              style="transition-delay: <?= $index * 0.05 ?>s">
              <?= esc($item['text']) ?>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="relative w-full overflow-hidden">
    <div class="relative aspect-video w-full max-w-full">
      <!-- VIDEO SKELETON PLACEHOLDER with 1.5s animation -->
      <?php if (empty($videoUrl) || $videoUrl === base_url('assets/images/Banner.mp4')): ?>
        <div role="status" class="flex items-center justify-center h-full w-full bg-gray-200">
          <svg class="w-11 h-11 text-gray-400 animate-skeleton" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linejoin="round" stroke-width="2" d="M10 3v4a1 1 0 0 1-1 1H5m14-4v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V7.914a1 1 0 0 1 .293-.707l3.914-3.914A1 1 0 0 1 9.914 3H18a1 1 0 0 1 1 1ZM9 12h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1v-2a1 1 0 0 1 1-1Zm5.697 2.395v-.733l1.269-1.219v2.984l-1.268-1.032Z" />
          </svg>
          <span class="sr-only">Loading video...</span>
        </div>
      <?php else: ?>
        <!-- Your actual video -->
        <video
          autoplay
          loop
          muted
          playsinline
          disablepictureinpicture
          preload="none"
          class="w-full h-full object-cover">
          <source src="<?= esc($videoUrl) ?>" type="video/mp4">
        </video>
      <?php endif; ?>
    </div>
  </section>


  <!-- Description -->
  <section class="p-6 bg-cover flex items-center justify-center text-center overflow-hidden">
    <!-- Content Box -->
    <?php if (empty($description)): ?>
      <!-- SKELETON with 1.5s animation -->
      <div role="status" class="max-w-2xl w-full p-10 border border-blue-300 bg-gray-200 backdrop-blur-md">
        <div class="h-8 bg-gray-300 rounded-full w-48 mb-6 mx-auto animate-skeleton"></div>
        <div class="w-12 h-0.5 bg-gray-400 mx-auto mb-4"></div>
        <div class="space-y-3">
          <div class="h-4 bg-gray-300 rounded-full w-full animate-skeleton"></div>
          <div class="h-4 bg-gray-300 rounded-full w-5/6 mx-auto animate-skeleton"></div>
          <div class="h-4 bg-gray-300 rounded-full w-4/6 mx-auto animate-skeleton"></div>
        </div>
        <span class="sr-only">Loading description...</span>
      </div>
    <?php else: ?>
      <div class="relative max-w-2xl border border-blue-300 p-10 bg-[<?= esc($description['background_color']); ?>] backdrop-blur-md" data-aos="fade-down">

        <h3 class="text-4xl font-bold mb-6" style="color: <?= esc($description['title_color']); ?>;" data-aos="fade-up"><?= esc($description['title']) ?></h3>
        <!-- Small Line -->
        <div class="w-12 h-0.5 bg-blue-400 mx-auto mb-4"></div>

        <!-- Description -->
        <p class=" mb-6 font-semibold whitespace-pre-line" style="color: <?= esc($description['text_color']); ?>">
          <?= esc($description['description']) ?>
        </p>
      </div>
    <?php endif; ?>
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
  ?>

  <!--Card Section-->
  <section class="p-6 bg-cover text-center" id="<?= esc($sid) ?>" style="<?= $sectionStyle ?>">
    <!-- SECTION TITLE SKELETON with 1.5s animation -->
    <?php if (empty($cards)): ?>
      <div role="status" class="flex flex-col items-center mb-6">
        <div class="h-10 w-64 bg-gray-300 rounded-full animate-skeleton"></div>
        <span class="sr-only">Loading section title...</span>
      </div>
    <?php else: ?>
      <h3 class="text-4xl font-bold mb-6" data-aos="fade-up" style="color: <?= esc($titleColor) ?>;">
        <?= esc($title) ?>
      </h3>
    <?php endif; ?>

    <div class="flex flex-wrap justify-center gap-6 p-4">
      <?php if (empty($cards)): ?>
        <!-- SKELETON - Cards Placeholder with 1.5s animation -->
        <?php for ($i = 0; $i < 4; $i++): ?>
          <div role="status" class="w-64 h-auto min-h-72 flex flex-col items-center justify-center p-4 rounded-lg shadow-xs bg-gray-200">
            <div class="w-12 h-12 bg-gray-300 rounded-full mb-3 animate-skeleton"></div>
            <div class="h-4 bg-gray-300 rounded-full w-3/4 mb-2 animate-skeleton"></div>
            <div class="h-3 bg-gray-300 rounded-full w-5/6 mb-1 animate-skeleton"></div>
            <div class="h-3 bg-gray-300 rounded-full w-4/6 animate-skeleton"></div>
            <span class="sr-only">Loading cards...</span>
          </div>
        <?php endfor; ?>
      <?php else: ?>
        <?php foreach ($cards as $c): ?>
          <?php
          // Card styles (defaults)
          $cardBg    = $c['card_bg'] ?? '#023e8a';
          $textColor = $c['text_color'] ?? '#ffffff';
          $hoverBg   = $c['hover_bg'] ?? '#93c5fd';
          $hoverText = $c['hover_text'] ?? '#d1d5db';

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
      <?php endif; ?>
    </div>
  </section>

  <!-- Book Now Section -->
  <section id="book" class="my-12 px-6" data-aos="fade-down" data-aos-delay="150">
    <div class="max-w-7xl mx-auto">

      <!-- Title with Skeletons -->
      <?php if (empty($vendor)): ?>
        <div role="status" class="text-center mb-10">
          <div class="h-8 w-48 bg-gray-300 rounded-full mx-auto mb-3 animate-skeleton"></div>
          <div class="h-5 w-64 bg-gray-200 rounded-full mx-auto animate-skeleton"></div>
          <span class="sr-only">Loading book now section...</span>
        </div>
      <?php else: ?>
        <div class="text-center mb-10">
          <h2 class="text-3xl font-bold text-slate-800">Book Now</h2>
          <p class="mt-2 text-slate-500 text-sm">
            Choose your trusted vendor and book instantly
          </p>
        </div>
      <?php endif; ?>

      <?php if (empty($vendor)): ?>
        <!-- SKELETON - Vendor Cards Placeholder with 1.5s animation -->
        <div role="status" class="flex gap-6 overflow-x-auto pb-6">
          <?php for ($i = 0; $i < 3; $i++): ?>
            <div class="snap-start shrink-0 w-[85%] sm:w-[360px]">
              <div class="bg-white border border-blue-100 rounded-2xl overflow-hidden shadow-md">
                <div class="h-52 w-full bg-gray-200 flex items-center justify-center">
                  <svg class="w-11 h-11 text-gray-300 animate-skeleton" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m3 16 5-7 6 6.5m6.5 2.5L16 13l-4.286 6M14 10h.01M4 19h16a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z" />
                  </svg>
                </div>
                <div class="p-6 text-center space-y-3">
                  <div class="h-6 bg-gray-200 rounded-full w-3/4 mx-auto animate-skeleton"></div>
                  <div class="h-4 bg-gray-200 rounded-full w-1/2 mx-auto animate-skeleton"></div>
                  <div class="flex gap-3 justify-center pt-3">
                    <div class="h-9 w-20 bg-gray-200 rounded-lg animate-skeleton"></div>
                    <div class="h-9 w-20 bg-gray-300 rounded-lg animate-skeleton"></div>
                  </div>
                </div>
              </div>
            </div>
          <?php endfor; ?>
          <span class="sr-only">Loading vendors...</span>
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
  <section id="gallery" class="overflow-hidden">
    <div class="w-full relative">
      <div class="swiper multiple-slide-carousel swiper-container relative">
        <div class="swiper-wrapper mb-16">
          <?php if (empty($carouselItems)): ?>
            <!-- SKELETON - Carousel Placeholder with 1.5s animation -->
            <?php for ($i = 0; $i < 3; $i++): ?>
              <div class="swiper-slide">
                <div role="status" class="rounded-2xl h-96 flex justify-center items-center bg-gray-200">
                  <svg class="w-11 h-11 text-gray-300 animate-skeleton" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m3 16 5-7 6 6.5m6.5 2.5L16 13l-4.286 6M14 10h.01M4 19h16a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z" />
                  </svg>
                  <span class="sr-only">Loading carousel...</span>
                </div>
              </div>
            <?php endfor; ?>
          <?php else: ?>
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
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== RATING FORM MODAL - UPDATED WITH NEW QUESTIONS ========== -->
  <!-- Rating Button -->
  <button id="openRatingModalBtn" class="fixed bottom-6 right-6 z-40 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-5 rounded-full shadow-xl transition-all duration-300 flex items-center gap-2 group">
    <i class="fas fa-star text-yellow-300 group-hover:animate-pulse"></i>
    <span class="hidden sm:inline">Rate Us</span>
    <i class="fas fa-comment-dots sm:hidden"></i>
  </button>

  <!-- Rating Modal Overlay -->
  <div id="ratingModalOverlay" class="rating-modal-overlay fixed inset-0 z-50 flex items-end md:items-center justify-center bg-black/70 backdrop-blur-sm opacity-0 invisible transition-all duration-300">
    <!-- Modal Panel - with increased opacity (solid dark background) -->
    <div id="ratingModalPanel" class="rating-modal-panel bg-gray-900/95 w-full md:max-w-lg md:rounded-2xl rounded-2xl shadow-2xl transform transition-all duration-400 ease-out translate-y-full md:translate-y-0 md:scale-95 md:opacity-0 max-w-[95%] md:max-w-lg mx-auto">

      <!-- Rating Form Content -->
      <div class="p-5 md:p-6 rating-modal-scroll overflow-y-auto max-h-[85vh]">
        <!-- Header -->
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl md:text-2xl font-bold text-white flex items-center gap-2">
            <i class="fas fa-star text-white-400"></i>
            Share Your Feedback
          </h2>
          <button id="closeRatingModalBtn" class="text-gray-400 hover:text-white transition-colors text-2xl leading-none">
            <i class="fas fa-times"></i>
          </button>
        </div>

        <p class="text-sm text-gray-300 mb-5 border-l-4 border-blue-500 pl-3">Your feedback helps us improve!</p>

        <form id="ratingForm">
          <!-- Question 1: Design -->
          <div class="form-section">
            <label class="form-label">How do you find the design of the website? <span class="required-star">*</span></label>
            <div class="radio-group-horizontal">
              <label class="radio-option"><input type="radio" name="design" value="Poor"> Poor</label>
              <label class="radio-option"><input type="radio" name="design" value="Average"> Average</label>
              <label class="radio-option"><input type="radio" name="design" value="Good"> Good</label>
              <label class="radio-option"><input type="radio" name="design" value="Excellent"> Excellent</label>
            </div>
            <input type="text" id="designOther" placeholder="Other (please specify)" class="other-input mt-2">
          </div>

          <!-- Question 2: Layout clarity -->
          <div class="form-section">
            <label class="form-label">Is the layout clear and easy to understand? <span class="required-star">*</span></label>
            <div class="radio-group-horizontal">
              <label class="radio-option"><input type="radio" name="layout" value="Yes"> Yes</label>
              <label class="radio-option"><input type="radio" name="layout" value="No"> No</label>
              <label class="radio-option"><input type="radio" name="layout" value="Other"> Other</label>
            </div>
            <input type="text" id="layoutOther" placeholder="Other (please specify)" class="other-input mt-2">
          </div>

          <!-- Question 3: Load speed -->
          <div class="form-section">
            <label class="form-label">How fast does the website load? <span class="required-star">*</span></label>
            <div class="radio-group-horizontal">
              <label class="radio-option"><input type="radio" name="speed" value="Very Slow"> Very Slow</label>
              <label class="radio-option"><input type="radio" name="speed" value="Slow"> Slow</label>
              <label class="radio-option"><input type="radio" name="speed" value="Average"> Average</label>
              <label class="radio-option"><input type="radio" name="speed" value="Fast"> Fast</label>
              <label class="radio-option"><input type="radio" name="speed" value="Very Fast"> Very Fast</label>
            </div>
            <input type="text" id="speedOther" placeholder="Other (please specify)" class="other-input mt-2">
          </div>

          <!-- Question 4: Lag/issues -->
          <div class="form-section">
            <label class="form-label">Did you experience any lag or issues? <span class="required-star">*</span></label>
            <div class="radio-group-horizontal">
              <label class="radio-option"><input type="radio" name="issues" value="Yes"> Yes</label>
              <label class="radio-option"><input type="radio" name="issues" value="No"> No</label>
              <label class="radio-option"><input type="radio" name="issues" value="Other"> Other</label>
            </div>
            <input type="text" id="issuesOther" placeholder="Other (please specify)" class="other-input mt-2">
          </div>

          <!-- Question 5: Missing features -->
          <div class="form-section">
            <label class="form-label">Is there any feature missing that you expected?</label>
            <textarea id="missingFeatures" rows="2" class="feedback-textarea" placeholder="What feature would you like to see?"></textarea>
          </div>

          <!-- Question 6: What did you NOT like? -->
          <div class="form-section">
            <label class="form-label">What did you NOT like about the website?</label>
            <textarea id="dislikes" rows="2" class="feedback-textarea" placeholder="Tell us what didn't meet your expectations..."></textarea>
          </div>

          <!-- Question 7: What can we improve? -->
          <div class="form-section">
            <label class="form-label">What can we improve? <span class="required-star">*</span></label>
            <div class="radio-group-horizontal mb-2">
              <label class="radio-option"><input type="radio" name="improvement" value="Good"> Good</label>
              <label class="radio-option"><input type="radio" name="improvement" value="Ok"> Ok</label>
              <label class="radio-option"><input type="radio" name="improvement" value="Bad"> Bad</label>
            </div>
            <textarea id="improvementDetails" rows="2" class="feedback-textarea" placeholder="Please share your improvement suggestions..."></textarea>
          </div>

          <!-- Error Message -->
          <div id="formErrorMsg" class="text-red-400 text-sm mt-2 hidden"></div>

          <!-- Submit Button -->
          <button id="submitRatingBtn" type="button" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 shadow-md mt-4">
            Submit Feedback
          </button>

          <!-- Success Message -->
          <div id="formSuccessMsg" class="mt-3 text-center text-sm font-medium hidden"></div>
        </form>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <?php include("footer/footer.php"); ?>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="<?= base_url('assets/js/script.js') ?>"></script>
  <script src="<?= base_url('assets/js/carousel.js') ?>"></script>
  <script src="<?= base_url('assets/js/MobileMenu.js') ?>"></script>

</body>

</html>