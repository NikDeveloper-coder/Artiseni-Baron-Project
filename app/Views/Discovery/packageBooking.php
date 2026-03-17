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
  <section class="py-10" data-aos="fade-up">
    <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-3 gap-8">

      <!-- Left Section: Options -->
      <div class="lg:col-span-2 rounded-xl shadow p-6 bg-gray-100"
        style="box-shadow: 0 0 0 2px rgba(255,255,255,0.2),0 10px 25px rgba(110, 96, 96, 0.4),0 6px 15px rgba(107, 94, 94, 0.3);">
        
        <!-- Package Options Skeleton (Hidden) -->
        <div class="skeleton-package-options hidden">
          <div class="h-6 bg-gray-300 rounded-full w-48 mb-4 animate-pulse"></div>
          
          <div class="h-10 bg-gray-300 rounded w-40 mb-4 animate-pulse"></div>
          
          <div class="h-4 bg-gray-200 rounded-full w-3/4 mb-6 animate-pulse"></div>
          
          <div class="h-5 bg-gray-300 rounded-full w-32 mb-3 animate-pulse"></div>
          
          <div class="grid sm:grid-cols-2 gap-3">
            <div class="border rounded-lg p-3">
              <div class="h-4 bg-gray-300 rounded-full w-3/4 mb-2 animate-pulse"></div>
              <div class="h-3 bg-gray-200 rounded-full w-full mb-1 animate-pulse"></div>
              <div class="h-3 bg-gray-200 rounded-full w-2/3 mb-2 animate-pulse"></div>
              <div class="h-4 bg-gray-300 rounded-full w-1/2 animate-pulse"></div>
            </div>
            <div class="border rounded-lg p-3">
              <div class="h-4 bg-gray-300 rounded-full w-3/4 mb-2 animate-pulse"></div>
              <div class="h-3 bg-gray-200 rounded-full w-full mb-1 animate-pulse"></div>
              <div class="h-3 bg-gray-200 rounded-full w-2/3 mb-2 animate-pulse"></div>
              <div class="h-4 bg-gray-300 rounded-full w-1/2 animate-pulse"></div>
            </div>
          </div>

          <!-- Quantity Skeleton -->
          <div class="mt-6">
            <div class="h-5 bg-gray-300 rounded-full w-32 mb-3 animate-pulse"></div>
            <div class="space-y-3">
              <div class="flex items-center justify-between border rounded p-2">
                <div class="h-4 bg-gray-300 rounded-full w-16 animate-pulse"></div>
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 bg-gray-300 rounded animate-pulse"></div>
                  <div class="w-8 h-4 bg-gray-300 rounded animate-pulse"></div>
                  <div class="w-8 h-8 bg-gray-300 rounded animate-pulse"></div>
                </div>
              </div>
              <div class="flex items-center justify-between border rounded p-2">
                <div class="h-4 bg-gray-300 rounded-full w-20 animate-pulse"></div>
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 bg-gray-300 rounded animate-pulse"></div>
                  <div class="w-8 h-4 bg-gray-300 rounded animate-pulse"></div>
                  <div class="w-8 h-8 bg-gray-300 rounded animate-pulse"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Price + Actions Skeleton -->
          <div class="mt-6 flex items-center justify-between">
            <div class="h-6 bg-gray-300 rounded-full w-24 animate-pulse"></div>
            <div class="h-10 bg-gray-300 rounded w-24 animate-pulse"></div>
          </div>
        </div>

        <!-- Real Content (Visible) -->
        <div class="real-content">
          <h2 class="text-xl font-bold mb-4">Package options</h2>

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

          <div class="mt-6" data-aos="zoom-in">
            <h3 class="font-semibold mb-2">Package type</h3>

            <div id="packageOptions" class="grid sm:grid-cols-2 gap-3">
              <?php
              if (!empty($packages)): ?>
                <?php foreach ($packages as $p): ?>
                  <?php
                  $itinerary = json_decode($p['itinerary'], true) ?: [];
                  $what_included = json_decode($p['what_included'], true) ?: [];
                  $locations = json_decode($p['locations'], true) ?: [];
                  $is_private = stripos($p['package_name'], 'Private') !== false;
                  $time = $p['time'] ? json_decode($p['time'], true) : [];
                  ?>

                  <button
                    type="button"
                    class="package border rounded-lg p-3 hover:border-blue-500 font-bold text-center transition relative"
                    data-name="<?= esc($p['package_name']) ?>"
                    data-description="<?= esc($p['package_description']) ?>"
                    data-price="<?= esc($p['price']) ?>"
                    data-itinerary='<?= esc(json_encode($itinerary)) ?>'
                    data-included='<?= esc(json_encode($what_included)) ?>'
                    data-time='<?= esc(json_encode($time)) ?>'
                    data-type_price='<?= esc($p['type_price']) ?>'
                    data-locations='<?= esc(json_encode($locations)) ?>'>
                    

                    <?= esc($p['package_name']) ?><br>
                    <div id="timeContainer" data-times='<?= json_encode($time) ?>'></div>


                    <span class="text-gray-500 font-normal text-sm">
                      <?= esc($p['package_description']) ?>
                    </span>

                    <span class="block mt-2 text-blue-600 font-bold">
                      RM <?= esc(number_format($p['price'], 2)) ?>
                    </span>
                  </button>

                <?php endforeach; ?>
              <?php else: ?>
                <div class="text-gray-500 italic">No packages available.</div>
              <?php endif; ?>
            </div>
          </div>

          <?php if (!empty($packages)): ?>
            <?php foreach ($packages as $p): ?><?php
                $times = $p['time'] ? json_decode($p['time'], true) : [];
            ?>
          <div id="timeContainer" data-times='<?= json_encode($times) ?>'></div>
          <div id="timePickerContainer" class="mt-4 hidden"></div>
            <?php endforeach; ?>
          <?php endif; ?>

          <div class="mt-6" data-aos="zoom-in">
            <h3 class="font-semibold mb-2">Number of Pax:</h3>
            <div class="space-y-3">
              <div class="flex items-center justify-between border rounded p-2">
                <span>Adult</span>
                <div class="flex items-center gap-2">
                  <button class="px-3 py-1 bg-gray-200 rounded quantity-btn" data-type="adult" data-action="decrease">-</button>
                  <span id="adultQty">0</span>
                  <button class="px-3 py-1 bg-gray-200 rounded quantity-btn" data-type="adult" data-action="increase">+</button>
                </div>
              </div>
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

          <div class="mt-6 flex items-center justify-between">
            <p class="text-lg font-bold">RM <span id="totalPrice">0.00</span></p>
            <div class="flex gap-3">
              <button id="openBookingPopup"
<<<<<<< HEAD
                class="bg-blue-600 text-white px-4 py-2 font-bold rounded-md hover:bg-blue-900 hover:text-white"
                onclick="scrollToTop()">
=======
                class="bg-blue-600 text-white px-4 py-2 font-bold rounded-md hover:bg-blue-900 hover:text-white">
>>>>>>> c0506413fc5dd0bb4f9a34fd11ca43156b482a53
                Book now
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Popup Overlay -->
      <div id="bookingPopup" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 transition-opacity duration-300 ease-in-out">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
          <button id="closePopup"
            class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">&times;</button>

          <h2 class="text-xl font-bold mb-4">Booking Summary</h2>

          <div id="bookingSummary" class="mb-4 text-sm space-y-1"></div>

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
<<<<<<< HEAD
              
              <label class="flex items-center border rounded p-2 w-full mt-3">
                <span class="text-gray-500 mr-1">+60</span>
                <input
                  type="tel"
                  id="custPhone"
                  name="phone"
                  class="tabular-nums flex-1 outline-none"
                  required
                  autocomplete="name"
                  pattern="[0-9]*"
                  minLength="9"
                  maxLength="9"/>
              </label>
=======
              <input type="tel" id="custPhone" name="phone" class="border rounded p-2 w-full" required autocomplete="tel">
>>>>>>> c0506413fc5dd0bb4f9a34fd11ca43156b482a53
            </div>

            <div>
              <label class="block text-sm font-medium">Place of Stay</label>
              <input type="text" inputmode="text" id="custLocation" name="location" class="border rounded p-2 w-full" required>
            </div>

            <input type="hidden" id="packageInput" name="package">
            <input type="hidden" id="dateInput" name="date">
            <input type="hidden" id="timeInput" name="time">
            <input type="hidden" id="adultsInput" name="adults">
            <input type="hidden" id="childrenInput" name="children">
            <input type="hidden" id="totalInput" name="total">

            <h6 class="text-sm font-bold">Reminder: please make sure all details are correct before booking confirmation.</h6>
            <input type="checkbox" class="checkbox checkbox-primary" id="terms" />
            <label class="label">
              <span class="label-text">I agree to the <a href="<?php echo base_url('terms') ?>" class="link link-hover text-blue-600">terms and conditions</a></span>
            </label>

            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded w-full"
              style="background: #002DFF">
              Confirm Booking
            </button>
          </form>

        </div>
      </div>

      <!-- Right Section: Details -->
      <div class="bg-gray-100 rounded-xl shadow p-6" data-aos="zoom-in"
        style="box-shadow: 0 0 0 2px rgba(255,255,255,0.2),0 10px 25px rgba(110, 96, 96, 0.4),0 6px 15px rgba(107, 94, 94, 0.3);">

        <!-- Right Section Skeletons (Hidden) -->
        <div class="skeleton-right-section hidden">
          <div class="mb-3">
            <div class="h-5 bg-gray-300 rounded-full w-32 mb-2 animate-pulse"></div>
            <div class="space-y-2">
              <div class="h-3 bg-gray-200 rounded-full w-full animate-pulse"></div>
              <div class="h-3 bg-gray-200 rounded-full w-5/6 animate-pulse"></div>
              <div class="h-3 bg-gray-200 rounded-full w-4/6 animate-pulse"></div>
            </div>
          </div>

          <div class="mb-3">
            <div class="h-5 bg-gray-300 rounded-full w-40 mb-2 animate-pulse"></div>
            <div class="space-y-2">
              <div class="h-3 bg-gray-200 rounded-full w-full animate-pulse"></div>
              <div class="h-3 bg-gray-200 rounded-full w-5/6 animate-pulse"></div>
              <div class="h-3 bg-gray-200 rounded-full w-4/6 animate-pulse"></div>
            </div>
          </div>

          <div class="mb-3">
            <div class="h-5 bg-gray-300 rounded-full w-36 mb-2 animate-pulse"></div>
            <div class="w-10 h-10 bg-gray-300 rounded animate-pulse"></div>
          </div>
        </div>

        <!-- Real Right Section Content (Visible) -->
        <div class="real-right-content">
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
    </div>
  </section>
  <div class="spacer" style="height: 50px;"></div>

  <div id="toast" class="fixed inset-0 flex items-center justify-center pointer-events-none">
    <div id="toastMessage" class="bg-red-500 text-white px-6 py-3 rounded shadow opacity-0 transform transition-all duration-300"></div>
  </div>

  <!-- FOOTER -->
  <section>
    <?= $this->renderSection('content') ?>
    <?= $this->include('footer/footer') ?>
  </section>

  <script>
    function scrollToTop() {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    }
  </script>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="<?= base_url('assets/js/script.js') ?>"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>

</html>