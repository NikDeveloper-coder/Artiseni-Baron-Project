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



  <!--Package section-->
  <section class="py-10" data-aos="fade-up" style="box-shadow: 10px 10px 5px lightblue;">
    <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-3 gap-8">

      <!-- Left Section: Options -->
      <div class="lg:col-span-2  rounded-xl shadow p-6 bg-gray-100" style="box-shadow: 0 0 0 2px rgba(255,255,255,0.2),0 10px 25px rgba(110, 96, 96, 0.4),0 6px 15px rgba(107, 94, 94, 0.3);">
        <h2 class="text-xl font-bold mb-4">Package options</h2>

        <!-- Button check -->
        <button id="checkAvailability"
          class="mt-2 bg-blue-600 hover:bg-blue-900 hover:text-white text-white px-4 py-2 rounded font-bold"
          data-aos="zoom-in">
          Check Tour Date
        </button>

        <div id="datePickerWrapper" class="hidden">
          <label for="tourDate" class="font-medium">Choose the Date: </label>
          <input type="date" id="tourDate" class="border rounded p-2 mt-4">
        </div>


        <h6>Note: Package can only be booked at the very least 2 days prior to tour date of your choice and maximum 90 days from booking.</h6>

        <!-- Package Type -->
        <div class="mt-6" data-aos="zoom-in">
          <h3 class="font-semibold mb-2">Package type</h3>
          <div id="packageOptions" class="grid sm:grid-cols-2 gap-3">
            <button class="package border rounded-lg p-3 hover:border-blue-500 font-bold" data-price="120"
              data-package="sharing-6hr">
              6 Hour Sharing Boat Basis for Mangrove Tour <br>
            </button>
            <button class="package relative border rounded-lg p-3 hover:border-blue-500 font-bold" data-price="190"
              data-package="sharing-night">
              5 Hour Sharing Boat Basis for Langkawi Mangrove Night Safari <br>
            </button>
            <button class="package border rounded-lg p-3 hover:border-blue-500 font-bold" data-price="420"
              data-package="private-swim">
              4 Hour Private Chartered Boat for Mangrove Tour + Swim <br>
              <span class="text-sm text-gray-500">(Self Meet Up at Jetty)</span>
            </button>
            <button class="package border rounded-lg p-3 hover:border-blue-500 font-bold" data-price="490"
              data-package="private-snorkel">
              4 Hour Private Chartered Boat for Mangrove Tour + Snorkeling <br>
              <span class="text-sm text-gray-500">(Self Meet Up at Jetty)</span>
            </button>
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
                <button class="px-3 py-1 bg-gray-200 rounded quantity-btn" data-type="adult"
                  data-action="decrease">-</button>
                <span id="adultQty">0</span>
                <button class="px-3 py-1 bg-gray-200 rounded quantity-btn" data-type="adult"
                  data-action="increase">+</button>
              </div>
            </div>

            <!-- Children -->
            <div class="flex items-center justify-between border rounded p-2">
              <span>Children</span>
              <div class="flex items-center gap-2">
                <button class="px-3 py-1 bg-gray-200 rounded quantity-btn" data-type="children"
                  data-action="decrease">-</button>
                <span id="childrenQty">0</span>
                <button class="px-3 py-1 bg-gray-200 rounded quantity-btn" data-type="children"
                  data-action="increase">+</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Price + Actions -->
        <div class="mt-6 flex items-center justify-between">
          <p class="text-lg font-bold">RM <span id="totalPrice">0.00</span></p>
          <div class="flex gap-3">
            <button id="openBookingPopup"
              class="bg-blue-600 text-white px-4 py-2 font-bold rounded-md hover:bg-blue-900 hover:text-white">Book now</button>
          </div>
        </div>
      </div>

      <!-- Popup Overlay -->
      <div id="bookingPopup" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
          <!-- Close Button -->
          <button id="closePopup"
            class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">&times;</button>

          <h2 class="text-xl font-bold mb-4">Booking Summary</h2>

          <!-- Summary Section -->
          <div id="bookingSummary" class="mb-4 text-sm space-y-1">
            <!-- Filled dynamically -->
          </div>

          <!-- Customer Details -->
          <h3 class="font-semibold mb-2">Your Details</h3>
          <form id="customerForm" class="space-y-3" method="post" action="<?= base_url('booking/save') ?>">
            <div>
              <label class="block text-sm font-medium">Full Name</label>
              <input type="text" id="custName" name="name" class="border rounded p-2 w-full" required autocomplete="name">
            </div>
            <div>
              <label class="block text-sm font-medium">Email</label>
              <input type="email" id="custEmail" name="email" class="border rounded p-2 w-full" required autocomplete="email">
            </div>
            <div>
              <label class="block text-sm font-medium">Phone Number</label>
              <input type="tel" id="custPhone" name="phone" class="border rounded p-2 w-full" required autocomplete="tel">
            </div>

            <div>
              <label class="block text-sm font-medium">Place of Stay</label>
              <input type="text" inputmode="text" id="custLocation" name="location" class="border rounded p-2 w-full" required>
            </div>


            <!-- Hidden fields for booking details -->
            <input type="hidden" id="packageInput" name="package">
            <input type="hidden" id="dateInput" name="date">
            <input type="hidden" id="timeInput" name="time">
            <input type="hidden" id="adultsInput" name="adults">
            <input type="hidden" id="childrenInput" name="children">
            <input type="hidden" id="totalInput" name="total">

            <h6 class="text-sm font-bold">Reminder: please make sure all details are correct before booking confirmation.</h6>

            <input type="checkbox" checked="checked" class="checkbox checkbox-primary" />


            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded w-full"
              style="background: #002DFF">
              Confirm Booking
            </button>
          </form>

        </div>
      </div>

      <!-- Right Section: Details -->
      <div class="bg-gray-100 rounded-xl shadow p-6" data-aos="zoom-in" style="box-shadow: 0 0 0 2px rgba(255,255,255,0.2),0 10px 25px rgba(110, 96, 96, 0.4),0 6px 15px rgba(107, 94, 94, 0.3);">
        <details id="itineraryDetails" class="mb-3">
          <summary class="cursor-pointer text-lg font-semibold">Itinerary</summary>
          <ul id="itineraryList" class="text-base  mt-2"></ul>
        </details>

        <details id="includedDetails" class="mb-3">
          <summary class="cursor-pointer text-lg font-semibold">What's included</summary>
          <ul id="includedList" class="text-base  mt-2 space-y-1"></ul>
        </details>
        <details id="jettyDetails" class="mb-3">
          <summary class="cursor-pointer text-lg font-semibold">Jetty Locations</summary>
          <ul id="jettyList" class="text-base  mt-2 space-y-1 "></ul>
        </details>

      </div>
    </div>
  </section>

  <div id="toast" class="fixed inset-0 flex items-center justify-center pointer-events-none">
    <div id="toastMessage" class="bg-red-500 text-white px-6 py-3 rounded shadow opacity-0 transform transition-all duration-300"></div>
  </div>

  <!-- Testimonials 
  <section class="p-6 bg-white text-center" data-aos="fade-up">
    <h3 class="text-2xl font-bold mb-4">What Our Travelers Say</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-gray-200 h-24 flex items-center justify-center">Review 1</div>
      <div class="bg-gray-200 h-24 flex items-center justify-center">Review 2</div>
      <div class="bg-gray-200 h-24 flex items-center justify-center">Review 3</div>
    </div>
    
  </section>
  -->

  <!-- Call To Action 
  <section class="p-6 text-center bg-blue-400 text-white" data-aos="fade-up">
    <h3 class="text-2xl font-bold mb-2 text-black">Ready to Book Your Trip?</h3>
    <p class="mb-4 text-black">Explore hundreds of packages from trusted vendors</p>
    <button class="bg-white text-black px-6 py-2 rounded hover:bg-blue-900 hover:text-white">Explore Packages</button>
  </section>
  -->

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
         gap-6 md:gap-2
         text-center md:pl-10">

          <!-- LOGO -->
          <div class="flex items-left justify-left">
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
        <?php if (session()->get('booking_channel') !== 'physical'): ?>
          <a href="<?= site_url('packageBooking') ?>" class="hover:underline hover:text-white">
            Book Now
          </a>
          <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-blue-300 transition-all duration-300 group-hover:w-full"></span>

        <?php else: ?>
          <a href="<?= site_url('physical-booking') ?>" class="hover:underline hover:text-white">
            Book Now
          </a>
        <?php endif; ?>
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
            <div class>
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

            <!-- TERMS & CONDITIONS -->
            <div class>
              <h2
                class="mb-6 text-sm font-semibold uppercase
                 inline-block border-b border-white pb-1 w-48">
                Terms & Conditions
              </h2>
              <ul class="text-gray-300 font-medium">
                <li class="mb-4">
                  <a href="<?= site_url('terms') ?>" class="hover:underline hover:text-white">Terms & Conditions</a>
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