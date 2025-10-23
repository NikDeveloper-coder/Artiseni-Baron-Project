<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mangrove Tour</title>
    <script src="https://cdn.tailwindcss.com"></script>


    <link rel="stylesheet" href="/assets/css/style.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">



</head>

<body class="bg-gray-100 text-gray-800">

    <header class="bg-white/40 backdrop-blur-md border-b border-white/30 shadow p-4 sticky top-0 z-50">
    <div class="flex justify-between items-center">
      <!-- Logo -->
      <h1 class="text-2xl font-semibold hover:font-bold transition">
        <a href="<?= base_url('/') ?>">Mangrove Tour</a>
      </h1>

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
    <section class="py-10"  data-aos="fade-up" style="box-shadow: 10px 10px 5px lightblue;">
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
                    <div id="packageOptions" class="grid sm:grid-cols-2 gap-3" >
                        <button class="package border rounded-lg p-3 hover:border-blue-500 font-bold" data-price="1"
                            data-package="sharing-6hr" >
                            6 Hour Sharing Boat Basis for Mangrove Tour <br>
                        </button>
                        <button class="package relative border rounded-lg p-3 hover:border-blue-500 font-bold"data-price="1" 
                            data-package="sharing-night">
                            5 Hour Sharing Boat Basis for Langkawi Mangrove Night Safari <br>
                        </button>
                        <button class="package border rounded-lg p-3 hover:border-blue-500 font-bold" data-price="1"
                            data-package="private-swim">
                            4 Hour Private Chartered Boat for Mangrove Tour + Swim <br>
                            <span class="text-sm text-gray-500">(Self Meet Up at Jetty)</span>
                        </button>
                        <button class="package border rounded-lg p-3 hover:border-blue-500 font-bold" data-price="1"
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
                            class="bg-blue-600 text-white px-4 py-2 font-bold rounded-md hover:bg-blue-900 hover:text-white"
                            >Book now</button>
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
                            <input type="tel" id="custLocation" name="location" class="border rounded p-2 w-full" required>
                        </div>
                        

                        <!-- Hidden fields for booking details -->
                        <input type="hidden" id="packageInput" name="package">
                        <input type="hidden" id="dateInput" name="date">
                        <input type="hidden" id="timeInput" name="time">
                        <input type="hidden" id="adultsInput" name="adults">
                        <input type="hidden" id="childrenInput" name="children">
                        <input type="hidden" id="totalInput" name="total">
                        
                        <h6 class="text-sm font-bold">Reminder: please make sure all details are correct before booking confirmation.</h6>
                        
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
    <footer id="footer" class=" text-white text-center text-sm py-6" data-aos="fade-down" style="background: #023e8a">
        <div class="mx-auto w-full max-w-screen-xl p-4 py-6 lg:py-8">
            <div class="md:flex md:justify-between">
                <div class="mb-6 md:mb-0">
                    <a href="<?= base_url('/') ?>" class="flex items-center">
                        <img src="" class="h-8 me-3" alt="Logo" />
                        <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">Mangrove
                            Tour</span>
                    </a>
                </div>
                <div class="grid grid-cols-2 gap-8 sm:gap-6 sm:grid-cols-3">
                    <div>
                        <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Links</h2>
                        <ul class="text-gray-300 dark:text-gray-400 font-medium">
                            <li class="mb-4">
                                <a href="<?= base_url('/') ?>" class="hover:underline hover:text-white">Home</a>
                            </li>
                            <li>
                                <a href="<?= site_url('packageBooking') ?>" class="hover:underline hover:text-white">Book Now</a>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Follow us</h2>
                        <ul class="text-gray-300 dark:text-gray-400 font-medium">
                            <li class="mb-4">
                                <a href="#" class="hover:underline hover:text-white">Facebook</a>
                            </li>
                            <li>
                                <a href="#" class="hover:underline hover:text-white">Instagram</a>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Contact</h2>
                        <ul class="text-gray-300 dark:text-gray-400 font-medium">
                            <li class="mb-4">
                                <a href="#" class="hover:underline hover:text-white">Whatsapp</a>
                            </li>
                            <li>
                                <a href="#" class="hover:underline hover:text-white">Gmail</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <hr class="my-6 border-gray-200 sm:mx-auto dark:border-white lg:my-8" />
            <div class="sm:flex sm:items-center sm:justify-between">
                <span class="text-sm text-gray-300 sm:text-center dark:text-gray-400">© 2025 Politeknik Kuala
                    Terengganu</span>
                <div class="flex mt-4 sm:justify-center sm:mt-0">
                    <a href="#" class="text-gray-300 hover:text-gray-900 dark:hover:text-white">
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            viewBox="0 0 8 19">
                            <path fill-rule="evenodd"
                                d="M6.135 3H8V0H6.135a4.147 4.147 0 0 0-4.142 4.142V6H0v3h2v9.938h3V9h2.021l.592-3H5V3.591A.6.6 0 0 1 5.592 3h.543Z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="sr-only">Facebook page</span>
                    </a>

                    <a href="#" class="text-gray-300 hover:text-gray-900 dark:hover:text-white ms-5">
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            viewBox="0 0 20 17">
                            <path fill-rule="evenodd"
                                d="M20 1.892a8.178 8.178 0 0 1-2.355.635 4.074 4.074 0 0 0 1.8-2.235 8.344 8.344 0 0 1-2.605.98A4.13 4.13 0 0 0 13.85 0a4.068 4.068 0 0 0-4.1 4.038 4 4 0 0 0 .105.919A11.705 11.705 0 0 1 1.4.734a4.006 4.006 0 0 0 1.268 5.392 4.165 4.165 0 0 1-1.859-.5v.05A4.057 4.057 0 0 0 4.1 9.635a4.19 4.19 0 0 1-1.856.07 4.108 4.108 0 0 0 3.831 2.807A8.36 8.36 0 0 1 0 14.184 11.732 11.732 0 0 0 6.291 16 11.502 11.502 0 0 0 17.964 4.5c0-.177 0-.35-.012-.523A8.143 8.143 0 0 0 20 1.892Z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="sr-only">Twitter page</span>
                    </a>

                </div>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="<?= base_url('assets/js/script.js') ?>"></script>

</body>

</html>