<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cuti Cuti Baron</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet" />
</head>

<body class="bg-gray-100 text-gray-800">

  <header class="bg-white/40 backdrop-blur-md border-b border-white/30 shadow p-2 sticky top-0 z-50 rounded-b-xl">
    <div class="flex justify-between items-center">
      <!-- Logo -->
      <a href="<?= base_url('/') ?>" class="flex items-center gap-3">
        <img
          src="<?= base_url('assets/images/png/Logo CCB/Icon CCB White.png') ?>"
          alt="Cuti Cuti Baron Logo"
          class="h-10 w-auto" />

        <h1
          id="logo-text"
          class="text-3xl font-extrabold tracking-tight text-blue transition-colors duration-500">
          Cuti Cuti Baron
        </h1>
      </a>

      <!-- Desktop Navigation -->
      <nav class="hidden md:flex absolute left-1/2 transform -translate-x-1/2 space-x-6">
        <a href="<?= base_url('/') ?>" class="text-black font-semibold hover:underline hover:font-bold transition">Home</a>
      </nav>

      <!-- Mobile Menu Button -->
      <button id="menu-btn" class="md:hidden text-black focus:outline-none">
        <!-- Hamburger Icon -->
        <svg id="menu-icon" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <!-- Close Icon -->
        <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Mobile Dropdown Menu -->
    <nav id="mobile-menu" class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out md:hidden flex-col space-y-3 bg-white rounded-lg p-0 mt-3 shadow-lg">
      <a href="<?= base_url('/') ?>" class="block px-4 py-2 text-black hover:underline hover:font-bold">Home</a>
    </nav>
  </header>

  <!-- Package section -->
  <section class="py-10" data-aos="fade-up" style="box-shadow: 10px 10px 5px lightblue;">
    <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-3 gap-8">

      <!-- Left Section: Options -->
      <div class="lg:col-span-2 rounded-xl shadow p-6 bg-gray-100"
        style="box-shadow: 0 0 0 2px rgba(255,255,255,0.2),0 10px 25px rgba(110, 96, 96, 0.4),0 6px 15px rgba(107, 94, 94, 0.3);">

        <h2 class="text-xl font-bold mb-4">Package options</h2>

        <!-- Button check -->
        <button id="checkAvailability"
          class="mt-2 bg-blue-600 hover:bg-blue-900 hover:text-white text-white px-4 py-2 rounded font-bold"
          data-aos="zoom-in">
          Check Tour Date
        </button>

        <div id="datePickerWrapper" class="hidden mt-4">
          <label for="tourDate" class="font-medium">Choose the Date: </label>
          <input type="date" id="tourDate" class="border rounded p-2 mt-2 w-full sm:w-auto">
        </div>

        <h6 class="">
          Note: Package can only be booked at the very least 2 days prior to tour date of your choice and maximum 90 days from booking.
        </h6>

        <!-- Package Type (DB DRIVEN) -->
        <div class="mt-6" data-aos="zoom-in">
          <h3 class="font-semibold mb-2">Package type</h3>

          <div id="packageOptions" class="grid sm:grid-cols-2 gap-3">
            <?php if (!empty($packages)): ?>
              <?php foreach ($packages as $p): ?>
                <?php
                $itinerary = json_decode($p['itinerary'], true) ?: [];
                $what_included = json_decode($p['what_included'], true) ?: [];
                $locations = json_decode($p['locations'], true) ?: [];
                ?>

                <button
                  type="button"
                  class="package border rounded-lg p-3 hover:border-blue-500 font-bold text-center transition"
                  data-name="<?= esc($p['package_name']) ?>"
                  data-description="<?= esc($p['package_description']) ?>"
                  data-price="<?= esc($p['price']) ?>"
                  data-itinerary='<?= esc(json_encode($itinerary)) ?>'
                  data-included='<?= esc(json_encode($what_included)) ?>'
                  data-locations='<?= esc(json_encode($locations)) ?>'>
                  <?= esc($p['package_name']) ?><br>

                  <span class="text-gray-500 font-normal">
                    <?= esc($p['package_description']) ?>
                  </span>
                </button>

              <?php endforeach; ?>
            <?php else: ?>
              <div class="text-gray-500 italic">No packages available.</div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Container where time picker will appear -->
        <div id="timePickerContainer" class="mt-4 hidden"></div>

        <!-- Quantity -->
        <div class="mt-6" data-aos="zoom-in">
          <h3 class="font-semibold mb-2">Number of Pax:</h3>
          <div class="space-y-3">

            <!-- Adult -->
            <div class="flex items-center justify-between border rounded p-2">
              <span>Adult</span>
              <div class="flex items-center gap-2">
                <button class="px-3 py-1 bg-gray-200 rounded quantity-btn" data-type="adult" data-action="decrease">-</button>
                <span id="adultQty">0</span>
                <button class="px-3 py-1 bg-gray-200 rounded quantity-btn" data-type="adult" data-action="increase">+</button>
              </div>
            </div>

            <!-- Children -->
            <div class="flex items-center justify-between border rounded p-2">
              <span>Children</span>
              <div class="flex items-center gap-2">
                <button class="px-3 py-1 bg-gray-200 rounded quantity-btn" data-type="children" data-action="decrease">-</button>
                <span id="childrenQty">0</span>
                <button class="px-3 py-1 bg-gray-200 rounded quantity-btn" data-type="children" data-action="increase">+</button>
              </div>
            </div>

          </div>
        </div>

        <!-- Price + Actions -->
        <div class="mt-6 flex items-center justify-between">
          <p class="text-lg font-bold">RM <span id="totalPrice">0.00</span></p>
          <div class="flex gap-3">
            <button id="openBookingPopup"
              class="bg-blue-600 text-white px-4 py-2 font-bold rounded-md hover:bg-blue-900 hover:text-white">
              Book now
            </button>
          </div>
        </div>

      </div>

      <!-- Popup Overlay -->
      <div id="bookingPopup" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
          <!-- Close Button -->
          <button id="closePopup" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">&times;</button>

          <h2 class="text-xl font-bold mb-4">Booking Summary</h2>

          <!-- Summary Section -->
          <div id="bookingSummary" class="mb-4 text-sm space-y-1"></div>

          <!-- Customer Details -->
          <h3 class="font-semibold mb-2">Your Details</h3>
          <form id="customerForm" method="post" action="<?= base_url('booking/save') ?>" class="space-y-3">
            <?= csrf_field() ?>

            <div>
              <label class="block text-sm font-medium">Full Name</label>
              <input type="text" id="custName" name="name" class="border rounded p-2 w-full" required>
            </div>

            <div>
              <label class="block text-sm font-medium">Email</label>
              <input type="email" id="custEmail" name="email" class="border rounded p-2 w-full" required>
            </div>

            <div>
              <label class="block text-sm font-medium">Phone Number</label>
              <input type="tel" id="custPhone" name="phone" class="border rounded p-2 w-full" required>
            </div>

            <div>
              <label class="block text-sm font-medium">Place of Stay</label>
              <input type="text" id="custLocation" name="location" class="border rounded p-2 w-full" required>
            </div>

            <!-- Hidden booking values filled by JS -->
            <input type="hidden" id="packageInput" name="package">
            <input type="hidden" id="dateInput" name="date">
            <input type="hidden" id="timeInput" name="time">
            <input type="hidden" id="adultsInput" name="adults">
            <input type="hidden" id="childrenInput" name="children">
            <input type="hidden" id="totalInput" name="total">

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full font-bold">
              Confirm Booking
            </button>
          </form>

        </div>
      </div>

      <!-- Right Section: Details -->
      <div class="bg-gray-100 rounded-xl shadow p-6" data-aos="zoom-in"
        style="box-shadow: 0 0 0 2px rgba(255,255,255,0.2),0 10px 25px rgba(110, 96, 96, 0.4),0 6px 15px rgba(107, 94, 94, 0.3);">

        <details id="itineraryDetails" class="mb-3" open>
          <summary class="cursor-pointer text-lg font-semibold">Itinerary</summary>
          <ul id="itineraryList" class="text-base mt-2 space-y-1"></ul>
        </details>

        <details id="includedDetails" class="mb-3" open>
          <summary class="cursor-pointer text-lg font-semibold">What's included</summary>
          <ul id="includedList" class="text-base mt-2 space-y-1"></ul>
        </details>

        <details id="jettyDetails" class="mb-3" open>
          <summary class="cursor-pointer text-lg font-semibold flex items-center gap-2">
            📍 Jetty Locations
          </summary>

          <a
            id="jettyList"
            href="#"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center w-10 h-10 hover:bg-blue-200 text-blue-600 mt-2"
            title="Open Jetty Location">
            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 48 48">
              <path fill="#1c9957" d="M42,39V9c0-1.657-1.343-3-3-3H9C7.343,6,6,7.343,6,9v30c0,1.657,1.343,3,3,3h30C40.657,42,42,40.657,42,39z"></path>
              <path fill="#3e7bf1" d="M9,42h30c1.657,0-15-16-15-16S7.343,42,9,42z"></path>
              <path fill="#cbccc9" d="M42,39V9c0-1.657-16,15-16,15S42,40.657,42,39z"></path>
              <path fill="#efefef" d="M39,42c1.657,0,3-1.343,3-3v-0.245L26.245,23L23,26.245L38.755,42H39z"></path>
              <path fill="#ffd73d" d="M42,9c0-1.657-1.343-3-3-3h-0.245L6,38.755V39c0,1.657,1.343,3,3,3h0.245L42,9.245V9z"></path>
              <path fill="#d73f35" d="M36,2c-5.523,0-10,4.477-10,10c0,6.813,7.666,9.295,9.333,19.851C35.44,32.531,35.448,33,36,33s0.56-0.469,0.667-1.149C38.334,21.295,46,18.813,46,12C46,6.477,41.523,2,36,2z"></path>
              <path fill="#752622" d="M36 8.5A3.5 3.5 0 1 0 36 15.5A3.5 3.5 0 1 0 36 8.5Z"></path>
              <path fill="#fff" d="M14.493,12.531v2.101h2.994c-0.392,1.274-1.455,2.185-2.994,2.185c-1.833,0-3.318-1.485-3.318-3.318s1.486-3.318,3.318-3.318c0.824,0,1.576,0.302,2.156,0.799l1.548-1.547C17.22,8.543,15.92,8,14.493,8c-3.038,0-5.501,2.463-5.501,5.5s2.463,5.5,5.501,5.5c4.81,0,5.637-4.317,5.184-6.461L14.493,12.531z"></path>
            </svg>
          </a>
        </details>
      </div>
    </div>
  </section>

  <div id="toast" class="fixed inset-0 flex items-center justify-center pointer-events-none">
    <div id="toastMessage" class="bg-red-500 text-white px-6 py-3 rounded shadow opacity-0 transform transition-all duration-300"></div>
  </div>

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
  <script src="<?= base_url('assets/js/script.js') ?>"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>

</html>