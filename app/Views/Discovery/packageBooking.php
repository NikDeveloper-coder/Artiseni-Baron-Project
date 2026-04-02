<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover, user-scalable=yes">
  <title>Cuti Cuti Baron | Island Jet Ski Tours</title>

  <!-- Tailwind + Font Awesome + Google Fonts -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">
</head>

<body>

  <!-- STICKY HEADER - Plain colors -->
  <header class="bg-white shadow-sm sticky top-0 z-50 border-b border-gray-200" id="mainHeader">
    <div class="container mx-auto px-4 sm:px-5 py-2 flex justify-between items-center">
      <a href="<?= base_url('/') ?>" class="flex items-center gap-2 sm:gap-3 group">
        <div class="bg-blue-600 rounded-xl p-1.5 shadow-md">
          <img src="<?= base_url('assets/images/png/Logo CCB/Icon CCB White.png') ?>" class="h-5 w-5 sm:h-6 sm:w-6" alt="logo">
        </div>
        <h1 class="text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tight text-blue-700">Cuti Cuti Baron</h1>
      </a>
      <nav class="hidden md:flex gap-6 lg:gap-8 font-medium">
        <a href="<?= base_url('/') ?>" class="text-gray-700 hover:text-blue-600 transition flex items-center gap-1"><i class="fas fa-home text-sm"></i> Home</a>
      </nav>
      <button id="menu-btn" class="md:hidden text-gray-700 text-xl"><i class="fas fa-bars"></i></button>
    </div>
    <!-- Mobile Dropdown Menu -->
    <nav id="mobile-menu" class="hidden md:hidden bg-white/95 backdrop-blur-md rounded-2xl shadow-xl mx-3 sm:mx-4 mt-2 overflow-hidden transition-all duration-300 ease-out" style="max-height: 0;">
      <?php if (empty($nav)): ?>
        <!-- MOBILE MENU SKELETON with 1.5s animation -->
        <div role="status" class="space-y-2 p-3">
          <div class="h-12 bg-gray-200 rounded-xl w-full animate-skeleton"></div>
          <div class="h-12 bg-gray-200 rounded-xl w-full animate-skeleton"></div>
          <div class="h-12 bg-gray-200 rounded-xl w-full animate-skeleton"></div>
          <div class="h-12 bg-gray-200 rounded-xl w-full animate-skeleton"></div>
          <span class="sr-only">Loading mobile menu...</span>
        </div>
      <?php elseif (empty($nav)): ?>
        <a href="<?= base_url('/') ?>" class="block px-5 py-3.5 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-xl transition-all duration-300 mx-1 my-1">
          Home
        </a>
      <?php else: ?>
        <?php foreach ($nav as $index => $item): ?>
          <a href="<?= esc($item['link']) ?>"
            class="block px-5 py-3.5 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-xl transition-all duration-300 mx-1 my-1 transform hover:translate-x-1"
            style="animation: slideIn 0.25s ease-out <?= $index * 0.03 ?>s forwards; opacity: 0; transform: translateX(-10px);">
            <?= esc($item['text']) ?>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </nav>
  </header>

  <!-- HERO MINI -->
  <div class="relative overflow-hidden pt-4 sm:pt-6 pb-2 px-4 sm:px-5">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap justify-between items-end gap-3">
        <div data-aos="fade-right">
          <span class="text-xs sm:text-sm font-semibold text-blue-700 bg-blue-100 px-3 sm:px-4 py-1 rounded-full"><i class="fas fa-water mr-1"></i> Langkawi Exclusive</span>
          <h2 class="text-2xl sm:text-3xl md:text-4xl font-black mt-2 tracking-tight">Island Explorer <span class="text-blue-600">Jet Ski</span></h2>
        </div>
      </div>
    </div>
  </div>

  <!-- MAIN PACKAGE SECTION -->
  <section class="py-6 sm:py-8 pb-12 sm:pb-16 px-4 sm:px-5">
    <div class="container mx-auto max-w-7xl grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-8">

      <!-- LEFT CARD: Options -->
      <div class="lg:col-span-2 bg-gray-50 rounded-2xl p-5 sm:p-6 lg:p-7 shadow-md border border-gray-200" data-aos="fade-up" data-aos-duration="600">
        <div class="real-content">
          <!-- Date + availability row -->
          <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
            <h2 class="text-xl sm:text-2xl font-black flex items-center gap-2"><i class="fas fa-tag text-blue-500"></i> Package options</h2>
            <button id="checkAvailability" class="bg-blue-600 hover:bg-blue-700 text-white px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-semibold shadow-md transition-all flex items-center gap-2"><i class="far fa-calendar-alt"></i> Check Date</button>
          </div>
          <div id="datePickerWrapper" class="hidden mb-5 bg-blue-50 p-3 rounded-2xl flex flex-wrap items-center gap-3 border border-blue-100">
            <label class="font-semibold text-blue-800 text-sm"><i class="far fa-calendar-check mr-1"></i> Select date:</label>
            <input type="date" id="tourDate" class="border border-gray-300 rounded-xl p-2 px-3 bg-white shadow-sm focus:ring-2 focus:ring-blue-300 text-sm">
            <span class="text-xs text-gray-500">📅 Min 2 days ahead</span>
          </div>

          <!-- Package type grid -->
          <div class="mt-2">
            <h3 class="font-bold text-base sm:text-lg mb-3 flex items-center gap-2"><i class="fas fa-ship"></i> Choose your adventure</h3>
            <div id="packageOptions" class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
              <?php
              if (!empty($packages)): ?>
                <?php foreach ($packages as $p): ?>
                  <?php
                  $itinerary = json_decode($p['itinerary'], true) ?: [];
                  $what_included = json_decode($p['what_included'], true) ?: [];
                  $locations = json_decode($p['locations'], true) ?: [];
                  $time = $p['time'] ? json_decode($p['time'], true) : [];
                  ?>
                  <button
                    type="button"
                    class="package-btn rounded-2xl p-3 sm:p-4 text-left transition-all package border border-gray-200 hover:border-blue-400 hover:bg-blue-50"
                    data-name="<?= esc($p['package_name']) ?>"
                    data-description="<?= esc($p['package_description']) ?>"
                    data-price="<?= esc($p['price']) ?>"
                    data-itinerary='<?= esc(json_encode($itinerary)) ?>'
                    data-included='<?= esc(json_encode($what_included)) ?>'
                    data-time='<?= esc(json_encode($time)) ?>'
                    data-type_price='<?= esc($p['type_price']) ?>'
                    data-locations='<?= esc(json_encode($locations)) ?>'>

                    <div class="font-extrabold text-base sm:text-lg"><?= esc($p['package_name']) ?></div>
                    <div class="text-gray-500 text-xs sm:text-sm mt-1"><?= esc($p['package_description']) ?></div>
                    <div class="mt-2 text-blue-600 font-bold text-lg sm:text-xl">RM <?= esc(number_format($p['price'], 2)) ?></div>
                    <div class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                      <i class="far fa-clock"></i>
                      <?php if (!empty($time)): ?>
                        <?= implode(' / ', array_map(function ($t) {
                          return date('g:i A', strtotime($t));
                        }, $time)) ?>
                      <?php else: ?>
                        Flexible timing
                      <?php endif; ?>
                    </div>
                  </button>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="text-gray-500 italic col-span-2 text-center py-8">No packages available.</div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Time slot picker (dynamic) -->
          <div id="timePickerContainer" class="mt-5 hidden"></div>

          <!-- Pax selection -->
          <div class="mt-6 sm:mt-8 border-t border-gray-200 pt-5 sm:pt-6">
            <h3 class="font-bold text-base sm:text-lg mb-3 sm:mb-4 flex items-center gap-2"><i class="fas fa-users"></i> Number of Pax</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
              <div class="flex items-center justify-between bg-gray-50 rounded-2xl p-3 shadow-sm border border-gray-200">
                <span class="font-semibold flex items-center gap-2 text-sm sm:text-base"><i class="fas fa-user text-blue-500"></i> Adult (12+)</span>
                <div class="flex items-center gap-2 sm:gap-3">
                  <button class="quantity-btn w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-gray-200 hover:bg-gray-300 text-lg font-bold flex items-center justify-center" data-type="adult" data-action="decrease">−</button>
                  <span id="adultQty" class="text-lg sm:text-xl font-bold w-6 text-center">0</span>
                  <button class="quantity-btn w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-gray-200 hover:bg-gray-300 text-lg font-bold flex items-center justify-center" data-type="adult" data-action="increase">+</button>
                </div>
              </div>
              <div class="flex items-center justify-between bg-gray-50 rounded-2xl p-3 shadow-sm border border-gray-200">
                <span class="font-semibold flex items-center gap-2 text-sm sm:text-base"><i class="fas fa-child text-cyan-500"></i> Children (3-11)</span>
                <div class="flex items-center gap-2 sm:gap-3">
                  <button class="quantity-btn w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-gray-200 hover:bg-gray-300 text-lg font-bold flex items-center justify-center" data-type="children" data-action="decrease">−</button>
                  <span id="childrenQty" class="text-lg sm:text-xl font-bold w-6 text-center">0</span>
                  <button class="quantity-btn w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-gray-200 hover:bg-gray-300 text-lg font-bold flex items-center justify-center" data-type="children" data-action="increase">+</button>
                </div>
              </div>
            </div>
          </div>

          <!-- Total & Book now -->
          <div class="mt-6 sm:mt-8 flex flex-wrap items-center justify-between gap-4 pt-3 border-t border-gray-200">
            <div>
              <span class="text-xs uppercase tracking-wide text-gray-500">Total estimate</span>
              <p class="text-2xl sm:text-3xl font-black text-blue-700">RM <span id="totalPrice">0.00</span></p>
            </div>
            <button id="openBookingPopup" class="bg-blue-600 hover:bg-blue-700 text-white px-6 sm:px-8 py-2.5 sm:py-3 rounded-full font-bold shadow-md transition-all flex items-center gap-2 text-sm sm:text-base">Book Now</button>
          </div>
        </div>
      </div>

      <!-- RIGHT CARD: Itinerary & included -->
      <div class="bg-gray-50 rounded-2xl p-5 sm:p-6 h-fit sticky top-28 shadow-md border border-gray-200" data-aos="fade-up" data-aos-delay="150">
        <!-- Desktop View -->
        <div class="hidden md:block desktop-details">
          <details id="itineraryDetails" class="mb-5 group" open>
            <summary class="detail-summary flex justify-between items-center cursor-pointer list-none font-bold text-gray-800"><span><i class="fas fa-map-marked-alt text-blue-500 mr-2"></i> Epic Itinerary</span> <i class="fas fa-chevron-down text-gray-400 group-open:rotate-180 transition"></i></summary>
            <ul id="itineraryList" class="mt-3 space-y-2 text-sm text-gray-700 pl-2 border-l-2 border-blue-200 ml-1"></ul>
          </details>
          <details id="includedDetails" class="mb-5 group" open>
            <summary class="detail-summary flex justify-between items-center cursor-pointer list-none font-bold text-gray-800"><span><i class="fas fa-check-circle text-green-500 mr-2"></i> What's included</span> <i class="fas fa-chevron-down text-gray-400"></i></summary>
            <ul id="includedList" class="mt-3 space-y-2 text-sm text-gray-700 pl-2"></ul>
          </details>
          <details id="jettyDetails" class="group" open>
            <summary class="detail-summary flex justify-between items-center cursor-pointer list-none font-bold text-gray-800"><span><i class="fas fa-map-pin text-red-500 mr-2"></i> Jetty Locations</span> <i class="fas fa-chevron-down text-gray-400"></i></summary>
            <a id="jettyList" href="#" target="_blank" class="inline-flex items-center gap-2 mt-3 bg-gray-100 hover:bg-blue-100 rounded-2xl px-4 py-2 transition-all"><i class="fas fa-map-marker-alt text-blue-600 text-xl"></i> <span class="text-sm font-medium">Open in Google Maps</span> <i class="fas fa-external-link-alt text-xs"></i></a>
          </details>
        </div>

        <!-- Mobile View -->
        <div class="md:hidden mobile-details space-y-3">
          <button id="mobileItineraryBtn" class="w-full flex items-center justify-between bg-gray-50 hover:bg-blue-50 rounded-xl p-4 transition-all border border-gray-200">
            <span class="font-semibold flex items-center gap-2"><i class="fas fa-map-marked-alt text-blue-500 text-lg"></i>Itinerary</span>
            <i class="fas fa-chevron-right text-gray-400"></i>
          </button>
          <button id="mobileIncludedBtn" class="w-full flex items-center justify-between bg-gray-50 hover:bg-blue-50 rounded-xl p-4 transition-all border border-gray-200">
            <span class="font-semibold flex items-center gap-2"><i class="fas fa-check-circle text-green-500 text-lg"></i> What's included</span>
            <i class="fas fa-chevron-right text-gray-400"></i>
          </button>
          <details id="jettyDetails" class="group" open>
            <summary class="detail-summary flex justify-between items-center cursor-pointer list-none font-bold text-gray-800"><span><i class="fas fa-map-pin text-red-500 mr-2"></i> Jetty Locations</span> <i class="fas fa-chevron-down text-gray-400"></i></summary>
            <a id="jettyListMobile" href="#" target="_blank" class="inline-flex items-center gap-2 mt-3 bg-gray-100 hover:bg-blue-100 rounded-2xl px-4 py-2 transition-all"><i class="fas fa-map-marker-alt text-blue-600 text-xl"></i> <span class="text-sm font-medium">Open in Google Maps</span> <i class="fas fa-external-link-alt text-xs"></i></a>
          </details>
        </div>

      </div>
    </div>
  </section>

  <!-- MOBILE POPUP MODALS -->
  <div id="mobileItineraryPopup" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-all duration-300">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md max-h-[80vh] overflow-y-auto p-6 relative mx-4">
      <button id="closeItineraryPopup" class="absolute top-4 right-5 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
      <h2 class="text-xl font-black flex items-center gap-2 mb-4"><i class="fas fa-map-marked-alt text-blue-500"></i>Itinerary</h2>
      <ul id="mobileItineraryList" class="space-y-3 text-gray-700"></ul>
    </div>
  </div>

  <div id="mobileIncludedPopup" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 transition-all duration-300">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md max-h-[80vh] overflow-y-auto p-6 relative mx-4">
      <button id="closeIncludedPopup" class="absolute top-4 right-5 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
      <h2 class="text-xl font-black flex items-center gap-2 mb-4"><i class="fas fa-check-circle text-green-500"></i> What's included</h2>
      <ul id="mobileIncludedList" class="space-y-3 text-gray-700"></ul>
    </div>
  </div>

  <!-- ENHANCED BOOKING POPUP - Plain Colors -->
  <div id="bookingPopup" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50 transition-all duration-300 p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl relative max-h-[90vh] overflow-y-auto">

      <!-- Close Button -->
      <button id="closePopup" class="absolute top-4 right-5 z-10 w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 hover:text-gray-700 transition-all flex items-center justify-center">
        <i class="fas fa-times text-sm"></i>
      </button>

      <!-- Header - Plain Blue -->
      <div class="bg-blue-600 rounded-t-4xl px-6 pt-6 pb-5 text-white">
        <div class="flex items-center gap-3 mb-2">
          <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
            <i class="fas fa-receipt text-xl"></i>
          </div>
          <div>
            <h2 class="text-xl font-bold">Booking Summary</h2>
            <p class="text-blue-100 text-sm">Review your tour details</p>
          </div>
        </div>
      </div>

      <!-- Scrollable Content -->
      <div class="p-6 space-y-6">

        <!-- Booking Summary Card -->
        <div class="bg-blue-50 rounded-2xl p-5 border border-blue-100">
          <div class="flex items-center gap-2 mb-4">
            <i class="fas fa-ship text-blue-600"></i>
            <h3 class="font-semibold text-gray-800">Tour Summary</h3>
          </div>

          <div id="bookingSummary" class="space-y-3">
            <!-- Dynamic content -->
          </div>

          <!-- Price Highlight -->
          <div class="mt-4 pt-3 border-t border-blue-200 flex justify-between items-center">
            <span class="text-gray-600 font-medium">Total Amount</span>
            <span id="popupTotalPrice" class="text-2xl font-bold text-blue-700">RM 0.00</span>
          </div>
        </div>

        <!-- Your Details Form -->
        <div>
          <div class="flex items-center gap-2 mb-4">
            <i class="fas fa-user-circle text-gray-400"></i>
            <h3 class="font-semibold text-gray-800">Your Details</h3>
          </div>

          <form id="customerForm" method="post" action="<?= base_url('booking/save') ?>" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-user text-xs text-gray-400 mr-1"></i> Full Name
              </label>
              <input type="text" id="custName" name="name"
                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-blue-400 focus:ring-2 focus:ring-blue-200 transition-all outline-none text-gray-700"
                placeholder="Enter your full name" required autocomplete="name">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-envelope text-xs text-gray-400 mr-1"></i> Email Address
              </label>
              <input type="email" id="custEmail" name="email"
                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-blue-400 focus:ring-2 focus:ring-blue-200 transition-all outline-none text-gray-700"
                placeholder="your@email.com" required autocomplete="email">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-phone-alt text-xs text-gray-400 mr-1"></i> Phone Number
              </label>
              <div class="flex items-center border border-gray-300 rounded-xl focus-within:border-blue-400 focus-within:ring-2 focus-within:ring-blue-200 transition-all overflow-hidden bg-white">
                <span class="px-3 py-3 bg-gray-50 text-gray-600 border-r border-gray-300 text-sm font-medium">+60</span>
                <input type="tel" id="custPhone" name="phone"
                  class="flex-1 px-3 py-3 outline-none text-gray-700"
                  placeholder="12 345 6789" pattern="[0-9]{9,10}" required autocomplete="tel">
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-hotel text-xs text-gray-400 mr-1"></i> Place of Stay
              </label>
              <input type="text" id="custLocation" name="location"
                class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-blue-400 focus:ring-2 focus:ring-blue-200 transition-all outline-none text-gray-700">
            </div>

            <input type="hidden" id="packageInput" name="package">
            <input type="hidden" id="dateInput" name="date">
            <input type="hidden" id="timeInput" name="time">
            <input type="hidden" id="adultsInput" name="adults">
            <input type="hidden" id="childrenInput" name="children">
            <input type="hidden" id="totalInput" name="total">

            <!-- Terms Checkbox -->
            <div class="flex items-start gap-3 py-2">
              <div class="relative flex items-center">
                <input type="checkbox" id="terms" class="w-5 h-5 rounded border-2 border-gray-300 cursor-pointer transition-all">
              </div>
              <label for="terms" class="text-sm text-gray-600 cursor-pointer select-none">
                I agree to the <a href="<?php echo base_url('terms') ?>" class="text-blue-600 hover:underline font-medium">terms and conditions</a>
              </label>
            </div>

            <button type="submit" id="confirmBookingBtn"
              class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3.5 rounded-xl font-bold transition-all shadow-md flex items-center justify-center gap-2 group">
              <span>Confirm Booking</span>
              <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Loading Overlay -->
  <div id="loadingOverlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-[60]">
    <div class="bg-white rounded-2xl p-6 flex flex-col items-center gap-3">
      <div class="w-12 h-12 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin"></div>
      <p class="text-gray-700 font-medium">Processing your booking...</p>
    </div>
  </div>

  <div id="toast" class="fixed top-4 left-1/2 -translate-x-1/2 z-[100] pointer-events-none w-full max-w-[90%] sm:max-w-md md:max-w-lg">
    <div id="toastMessage" class="bg-gray-900 text-white px-5 py-3 rounded-xl shadow-lg opacity-0 transition-all duration-300 text-sm font-medium flex items-center gap-2 justify-center mx-auto"></div>
  </div>

  <!-- FOOTER -->
  <section>
    <?= $this->renderSection('content') ?>
    <?= $this->include('footer/footer') ?>
  </section>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="<?= base_url('assets/js/script.js') ?>"></script>
</body>

</html>