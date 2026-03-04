<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cuti Cuti Baron</title>
  <script src="https://cdn.tailwindcss.com"></script>


  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">
  <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet" />



  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">



</head>

<body class="bg-white text-gray-800">

  <header id="main-header" class="fixed top-0 left-0 w-full z-50 bg-transparent transition-all duration-500 rounded-b-xl">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-2">
      <a href="<?= base_url('/') ?>" class="flex items-center gap-3">
        <img
          src="<?= base_url('assets/images/png/Logo CCB/Icon CCB White.png') ?>"
          alt="Cuti Cuti Baron Logo"
          class="h-10 w-auto" />

        <h1
          id="logo-text"
          class="text-3xl font-extrabold tracking-tight text-white transition-colors duration-500">
          Cuti Cuti Baron
        </h1>
      </a>


      <!-- Desktop Navigation -->
      <nav id="nav-links" class="hidden md:flex space-x-8">
        <a href="<?= base_url('/') ?>" class="text-xl nav-item relative text-white font-semibold transition duration-300 group">Home
          <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-blue-300 transition-all duration-300 group-hover:w-full"></span>
        </a>
        <a href="#about" class="text-xl nav-item relative text-white font-semibold transition duration-300 group">About Us
          <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-blue-300 transition-all duration-300 group-hover:w-full"></span>
        </a>
        <?php if (session()->get('booking_channel') !== 'physical'): ?>
          <a href="<?= site_url('packageBooking') ?>" class="text-xl nav-item relative text-white font-semibold transition duration-300 group">
            Book Now
          </a>
          <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-blue-300 transition-all duration-300 group-hover:w-full"></span>

        <?php else: ?>
          <a href="<?= site_url('physical-booking') ?>" class="text-xl nav-item relative text-white font-semibold transition duration-300 group">
            Book Now
          </a>
        <?php endif; ?>
        <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-blue-300 transition-all duration-300 group-hover:w-full"></span>
        </a>
        <a href="#gallery" class="text-xl nav-item relative text-white font-semibold transition duration-300 group">Gallery
          <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-blue-300 transition-all duration-300 group-hover:w-full"></span>
        </a>
      </nav>

      <!-- Mobile Menu Button -->
      <button id="menu-btn" class="md:hidden text-white focus:outline-none transition-transform duration-300 hover:scale-110">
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
      <a href="<?= base_url('/') ?>" class="block px-6 py-3 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-lg transition">Home</a>
      <a href="#about" class="block px-6 py-3 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-lg transition">About Us</a>
      <?php if (session()->get('booking_channel') !== 'physical'): ?>
        <a href="<?= site_url('packageBooking') ?>" class="block px-6 py-3 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-lg transition">Book Now</a>
      <?php else: ?>
        <a href="<?= site_url('physical-booking') ?>" class="block px-6 py-3 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-lg transition">Book Now</a>
      <?php endif; ?>



      <a href="#gallery" class="block px-6 py-3 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-lg transition">Gallery</a>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="relative h-screen flex items-center justify-center text-center overflow-hidden">
    <!-- Background Image with Zoom Animation -->
    <div class="absolute inset-0">
      <video
        autoplay
        loop
        muted
        playsinline
        disablepictureinpicture
        class="w-full h-full object-cover aspect-square">
        <source src="<?= base_url('assets/images//Banner.mp4') ?>" type="video/mp4" alt="Mangrove Tour">
      </video>
    </div>
  </section>

  <!-- Description -->
  <section class="p-6 bg-cover flex items-center justify-center text-center overflow-hidden">
    <!-- Content Box -->
    <div class="relative max-w-2xl border border-blue-300 p-10 bg-[#023e8a] backdrop-blur-md" data-aos="fade-down">

      <h3 class="text-4xl font-bold mb-6 text-white" data-aos="fade-up">What To Expect
      </h3>
      <!-- Small Line -->
      <div class="w-12 h-0.5 bg-blue-400 mx-auto mb-4"></div>

      <!-- Title -->


      <!-- Description -->
      <p class="text-white mb-6 font-semibold">
        Set sail into the Kilim Geoforest Park, a UNESCO Network of Global Geoparks and the first of its kind in Southeast Asia.
        This is your gateway to ancient geological heritage, an abundance of natural wonders, and a vibrant community in Kilim Village.
        With 100 square kilometers of nature reserve and breathtaking landscapes, our Mangrove Tour promises an unforgettable journey.
      </p>
    </div>

  </section>

  <!-- About Us -->
  <section class="p-6 bg-cover text-center" id="about">
    <h3 class="text-4xl font-bold mb-6 text-gray-800" data-aos="fade-up">Why Choose Us
    </h3>

    <div class="flex flex-wrap justify-center gap-6 p-4">
      <div class="w-64 sm:w-60 md:w-64 h-auto min-h-72 flex flex-col items-center justify-center 
                  text-center text-white hover:bg-blue-300 hover:text-gray-300 rounded-lg shadow-md transition p-4"
        data-aos="zoom-in" style="background: #023e8a">
        <img src="/assets/images/Boat yellow-01.png" class="w-12 h-12 mb-3">
        <h3 class="font-bold text-lg mb-1">Secure Booking</h3>
        <p class="text-sm">Book with confidence – book directly with the hotel</p>
      </div>

      <div class=" w-64 sm:w-60 md:w-64 h-auto min-h-72 flex flex-col items-center justify-center 
                  text-center text-white hover:bg-blue-300 hover:text-gray-300 rounded-lg shadow-md transition p-4"
        data-aos="zoom-in" data-aos-delay="150" style="background: #023e8a">
        <img src="/assets/images/people-01.png" class="w-12 h-12 mb-3">
        <h3 class="font-bold text-lg mb-1">Book with Confidence</h3>
        <p class="text-sm">Customer support counter available at the hotel.</p>
      </div>

      <div class=" w-64 sm:w-60 md:w-64 h-auto min-h-72 flex flex-col items-center justify-center 
                  text-center text-white hover:bg-blue-300 hover:text-gray-300 rounded-lg shadow-md transition p-4"
        data-aos="zoom-in" data-aos-delay="300" style="background:#023e8a">
        <img src="/assets/images/leaf-01.png" class="w-12 h-12 mb-3">
        <h3 class="font-bold text-lg mb-1">Booking Convenience & Flexibility</h3>
        <p class="text-sm">Plan ahead and save time - Choose between private boat with family & friends or shared tours</p>
      </div>

      <div class=" w-64 sm:w-60 md:w-64 h-auto min-h-72 flex flex-col items-center justify-center 
                  text-center text-white hover:bg-blue-300 hover:text-gray-300 rounded-lg shadow-md transition p-4"
        data-aos="zoom-in" data-aos-delay="450" style="background: #023e8a">
        <img src="/assets/images/booking-01.png" class="w-12 h-12 mb-3">
        <h3 class="font-bold text-lg mb-1">Safe, Reliable & Trustworthy Operations</h3>
        <p class="text-sm">Proven track record delivering customer satisfaction for Mangrove Tours in Langkawi.</p>
      </div>
    </div>
  </section>

  <!-- Book Now Section -->
  <section id="book"
    class="text-black text-center py-14 my-12 rounded-xl mx-6"
    data-aos="fade-down"
    data-aos-delay="150">

    <h2 class="text-4xl font-bold mb-3">
      Ready to Experience Mangrove Tour?
    </h2>

    <p class="mb-6 text-xl">
      Book your mangrove adventure today and experience nature like never before.
    </p>
    <?php if (session()->get('booking_channel') !== 'physical'): ?>
      <a href="<?= site_url('packageBooking') ?>"
        class="block w-full max-w-xs mx-auto
          bg-blue-400 text-black font-bold
          px-6 py-4 text-base
          sm:px-54 sm:py-5 sm:text-lg
          rounded-lg
          hover:bg-blue-900 hover:text-white
          transition duration-300
          text-center">
        Book Now
      </a>
    <?php else: ?>
      <a href="<?= site_url('physical-booking') ?>"
        class="block w-full max-w-xs mx-auto
          bg-blue-400 text-black font-bold
          px-6 py-4 text-base
          sm:px-54 sm:py-5 sm:text-lg
          rounded-lg
          hover:bg-blue-900 hover:text-white
          transition duration-300
          text-center">
        Book Now
      </a>
    <?php endif; ?>

  </section>


  <!-- Carousel -->
  <section id="gallery" class="py-12">
    <div class="w-full relative">
      <div class="swiper multiple-slide-carousel swiper-container relative">
        <div class="swiper-wrapper mb-16">
          <div class="swiper-slide">
            <div class="rounded-2xl h-96 flex justify-center items-center">
              <img src="assets/images/Mangrove (1).png" alt="" class="rounded-2xl h-96 object-cover" />
            </div>
          </div>
          <div class="swiper-slide">
            <div class="rounded-2xl h-96 flex justify-center items-center">
              <img src="assets/images/Mangrove (2).png" alt="" class="rounded-2xl h-96 object-cover" />
            </div>
          </div>
          <div class="swiper-slide">
            <div class="rounded-2xl h-96 flex justify-center items-center">
              <img src="assets/images/Mangrove (3).png" alt="" class="rounded-2xl h-96 object-cover" />
            </div>
          </div>
          <div class="swiper-slide">
            <div class="rounded-2xl h-96 flex justify-center items-center">
              <img src="assets/images/Mangrove (4).png" alt="" class="rounded-2xl h-96 object-cover" />
            </div>
          </div>
        </div>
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


  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


  <script src="<?= base_url('assets/js/script.js') ?>"></script>
  <script src="<?= base_url('assets/js/carousel.js') ?>"></script>
  <script src="<?= base_url('assets/js/MobileMenu.js') ?>"></script>

</body>

</html>