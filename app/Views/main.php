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

<body class="bg-white text-gray-800">

  <header id="main-header" class="fixed top-0 left-0 w-full z-50 bg-transparent transition-all duration-500">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-2">

      <h1 id="logo-text" class="text-3xl font-extrabold tracking-tight text-white transition-colors duration-500">
        <a href="<?= base_url('/') ?>">BARON GROUP.com</a>
      </h1>

      <!-- Desktop Navigation -->
      <nav id="nav-links" class="hidden md:flex space-x-8">
        <a href="<?= base_url('/') ?>" class="text-xl nav-item relative text-white font-semibold transition duration-300 group">Home
          <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-blue-300 transition-all duration-300 group-hover:w-full"></span>
        </a>
        <a href="#about" class="text-xl nav-item relative text-white font-semibold transition duration-300 group">About Us
          <span class="absolute left-0 bottom-0 w-0 h-[2px] bg-blue-300 transition-all duration-300 group-hover:w-full"></span>
        </a>
        <a href="<?= site_url('packageBooking') ?>" class="text-xl nav-item relative text-white font-semibold transition duration-300 group">Book Now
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
      <a href="<?= site_url('packageBooking') ?>" class="block px-6 py-3 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-lg transition">Book Now</a>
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

      <!-- Small Line -->
      <div class="w-12 h-0.5 bg-blue-400 mx-auto mb-4"></div>

      <!-- Title -->
      <h1 class="text-5xl font-bold text-white mb-4">
        The <span class="" style="color: #B2BEB5">Mangrove</span> Tour
      </h1>

      <!-- Description -->
      <p class="text-white mb-6 font-semibold">
        Set sail into the Kilim Geoforest Park, a UNESCO Network of Global Geoparks and the first of its kind in Southeast Asia.
        This is your gateway to ancient geological heritage, an abundance of natural wonders, and a vibrant community in Kilim Village.
        With 100 square kilometers of nature reserve and breathtaking landscapes, our Mangrove Tour promises an unforgettable journey.
      </p>
    </div>

  </section>

  <!-- About Us -->
  <section class="p-6 bg-cover text-center" style="" id="about">
    <h3 class="text-4xl font-bold mb-6 text-gray-800" data-aos="fade-up">Why Choose Us
    </h3>

    <div class="flex flex-wrap justify-center gap-6 p-4">
      <div class="w-64 sm:w-60 md:w-64 h-auto min-h-72 flex flex-col items-center justify-start 
                  text-center text-white hover:bg-blue-300 hover:text-gray-300 rounded-lg shadow-md transition p-4"
        data-aos="zoom-in" style="background: #023e8a">
        <img src="/assets/images/Boat yellow-01.png" class="w-12 h-12 mb-3">
        <h3 class="font-bold text-lg mb-1">Secure Booking</h3>
        <p class="text-sm">Book with confidence – book directly with the hotel</p>
      </div>

      <div class=" w-64 sm:w-60 md:w-64 h-auto min-h-72 flex flex-col items-center justify-start 
                  text-center text-white hover:bg-blue-300 hover:text-gray-300 rounded-lg shadow-md transition p-4"
        data-aos="zoom-in" data-aos-delay="150" style="background: #023e8a">
        <img src="/assets/images/people-01.png" class="w-12 h-12 mb-3">
        <h3 class="font-bold text-lg mb-1">Book with Confidence</h3>
        <p class="text-sm">Customer support counter available at the hotel.</p>
      </div>

      <div class=" w-64 sm:w-60 md:w-64 h-auto min-h-72 flex flex-col items-center justify-start 
                  text-center text-white hover:bg-blue-300 hover:text-gray-300 rounded-lg shadow-md transition p-4"
        data-aos="zoom-in" data-aos-delay="300" style="background:#023e8a">
        <img src="/assets/images/leaf-01.png" class="w-12 h-12 mb-3">
        <h3 class="font-bold text-lg mb-1">Booking Convenience & Flexibility</h3>
        <p class="text-sm">Plan ahead and save time - Choose between private boat with family & friends or shared tours</p>
      </div>

      <div class=" w-64 sm:w-60 md:w-64 h-auto min-h-72 flex flex-col items-center justify-start 
                  text-center text-white hover:bg-blue-300 hover:text-gray-300 rounded-lg shadow-md transition p-4"
        data-aos="zoom-in" data-aos-delay="450" style="background: #023e8a">
        <img src="/assets/images/booking-01.png" class="w-12 h-12 mb-3">
        <h3 class="font-bold text-lg mb-1">Safe, Reliable & Trustworthy Operations</h3>
        <p class="text-sm">Proven track record delivering customer satisfaction for Mangrove Tours in Langkawi.</p>
      </div>
    </div>
  </section>

  <!-- Book Now Section -->
  <section id="book" class=" text-black text-center py-10 my-10 rounded-xl mx-6" data-aos="fade-down" data-aos-delay="150">
    <h2 class="text-3xl font-bold mb-2">Ready to Experience Mangrove Tour?</h2>
    <p class="mb-4 text-lg">Book your mangrove adventure today and experience nature like never before.</p>
    <a href="<?= site_url('packageBooking') ?>" class="bg-blue-400 text-black font-bold px-6 py-3 rounded-lg hover:bg-blue-900 hover:text-white transition ">
      Book Now
    </a>
  </section>



  <section class="p-6 flex flex-col sm:flex-row justify-center items-center bg-white gap-6 sm:gap-10 mt-6">
    <div class="relative rounded-lg overflow-hidden shadow-lg w-full sm:max-w-sm animate-zoom-in" data-aos="fade-down" data-aos-delay="150">
      <img src="<?= base_url('assets/images/1.jpg') ?>" alt="Mangrove Tour" class="w-full h-full object-cover aspect-square">

      <!-- Gradient Overlay -->
      <div class="absolute inset-0 bg-linear-to-t from-black/60 to-transparent"></div>

      <!-- Text + Button -->
      <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
        <h2 class="font-bold text-lg">Mangrove Tour</h2>
        <p class="text-sm">by Vendor A</p>
        <a href="<?= site_url('packageBooking') ?>"
          class="inline-block mt-2 px-3 py-1 bg-blue-400 hover:bg-blue-900 hover:text-white text-black text-ms rounded font-bold">
          Book Now
        </a>
      </div>
    </div>
  </section>



  <!-- Carousel -->
  <section id="gallery" class="py-10 bg-white" data-aos="fade-up">
    <div class="container mx-auto px-4">
      <div class="relative w-full max-w-4xl mx-auto overflow-hidden rounded-lg shadow-lg">

        <!-- Slides -->
        <div id="carousel" class="flex transition-transform duration-700 ease-in-out">
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (1).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 1">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (2).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 2">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (3).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 3">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (4).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 4">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (5).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 5">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (6).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 6">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (7).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 7">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (8).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 8">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (9).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 9">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (10).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 10">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (11).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 11">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (12).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 12">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (13).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 13">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (14).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 13">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (15).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 13">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (16).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 13">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (17).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 13">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (18).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 13">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (19).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 13">
          </div>
          <div class="w-full shrink-0">
            <img src="/assets/images/Mangrove (20).png" class="w-full h-64 sm:h-80 md:h-[500px] lg:h-[650px] object-cover" alt="Slide 13">
          </div>
        </div>

        <!-- Indicators -->
        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-3">
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(0)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(1)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(2)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(3)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(4)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(5)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(6)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(7)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(8)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(9)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(10)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(11)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(12)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(13)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(14)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(15)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(16)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(17)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(18)"></button>
          <button class="indicator w-3 h-3 rounded-full bg-white opacity-70" onclick="goToSlide(19)"></button>
        </div>
      </div>


    </div>
  </section>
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
    <div class="mx-auto w-full max-w-7xl p-4 py-6 lg:py-8">
      <div class="md:flex md:justify-between md:items-start gap-10">
        <!-- LOGO-->
        <div class="mb-6 md:mb-0">
          <a href="<?= base_url('/') ?>" class="flex items-center">
            <img src="" class="h-8 me-3" alt="Logo" />
            <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">PayauTrip.com</span>
          </a>
        </div>
        <!--hyperlink-->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-10 flex-1">
          <!-- LINK-->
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
          <!-- FOLLOW US-->
          <div>
            <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Follow us</h2>
            <ul class="grid grid-cols-2 gap-4 place-items-center">
              <li>
                <a href="https://www.facebook.com/malibestresort/">
                  <img src="<?= base_url('assets/images/png/link/fb.png') ?>" alt="Facebook" class="w-10 h-10">
                </a>
              </li>
              <li>
                <a href="https://www.tiktok.com/@malibestresort">
                  <img src="<?= base_url('assets/images/png/link/tt.png') ?>" alt="TikTok" class="w-10 h-10">
                </a>
              <li>
                <a href="https://www.instagram.com/malibestresort/">
                  <img src="<?= base_url('assets/images/png/link/ig.png') ?>" alt="Instagram" class="w-10 h-10">
                </a>
              </li>
              <li>
                <a href="https://www.youtube.com/@malibestresort3930">
                  <img src="<?= base_url('assets/images/png/link/yt.png') ?>" alt="YouTube" class="w-10 h-10">
                </a>
            </ul>
          </div>
          <!-- CONTACT-->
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

        <!-- PAYMENT METHOD-->
        <div class="mt-10 md:mt-0 md:w-1/4">
          <h2 class="mb-6 text-sm font-semibold uppercase">Payment Methods</h2>

          <div class="grid grid-cols-3 gap-3">
            <div class="flex justify-center">
              <img src="<?= base_url('assets/images/png/LogoPaymentMethod/FPX.png') ?>" class="w-15 h-12 rounded-lg" alt="FPX">
            </div>
            <div class="flex justify-center">
              <img src="<?= base_url('assets/images/png/LogoPaymentMethod/MAYBANKQRPAY.png') ?>" class="w-15 h-12 rounded-lg" alt="MAYBANKQRPAY">
            </div>
            <div class="flex justify-center">
              <img src="<?= base_url('assets/images/png/LogoPaymentMethod/TNG.png') ?>" class="w-15 h-12 rounded-lg" alt="TNG">
            </div>
            <div class="flex justify-center">
              <img src="<?= base_url('assets/images/png/LogoPaymentMethod/BOOST.png') ?>" class="w-15 h-12 rounded-lg" alt="BOOST">
            </div>
            <div class="flex justify-center">
              <img src="<?= base_url('assets/images/png/LogoPaymentMethod/GRABPAY.png') ?>" class="w-15 h-12 rounded-lg" alt="GRABPAY">
            </div>
            <div class="flex justify-center">
              <img src="<?= base_url('assets/images/png/LogoPaymentMethod/PAYLATERGRAB.png') ?>" class="w-15 h-12 rounded-lg" alt="PAYLATER GRAB">
            </div>
            <div class="flex justify-center">
              <img src="<?= base_url('assets/images/png/LogoPaymentMethod/SHOPEEPAY.png') ?>" class="w-15 h-12 rounded-lg" alt="SHOPEEPAY">
            </div>
            <div class="flex justify-center">
              <img src="<?= base_url('assets/images/png/LogoPaymentMethod/MASTERCARD.png') ?>" class="w-15 h-12 rounded-lg" alt="MASTERCARD">
            </div>
            <div class="flex justify-center">
              <img src="<?= base_url('assets/images/png/LogoPaymentMethod/VISA.png') ?>" class="w-15 h-12 rounded-lg" alt="VISA">
            </div>
          </div>
        </div>
      </div>
    </div>
    <hr class="my-6 border-gray-200 sm:mx-auto dark:border-white lg:my-8" />
    <div class="sm:flex sm:items-center sm:justify-between">
      <span class="text-sm text-gray-300 sm:text-center dark:text-gray-400">Operated by:
        DE BARON HOLIDAYS SDN BHD
        855648-A (KPL/LN 6195)
        No. 2, Jalan Lencongan Putra 3,
        Mukim Kuah 07000,
        Langkawi, Kedah Darul Aman,
        Malaysia.
      </span>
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

  <script>
    const menuBtn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    const closeIcon = document.getElementById('close-icon');
    const header = document.getElementById('main-header');
    const logoText = document.getElementById('logo-text');
    const navLinks = document.querySelectorAll('.nav-item');
    const menuBtnIcon = document.getElementById('menu-btn');

    // Toggle mobile menu
    menuBtn.addEventListener('click', () => {
      menu.classList.toggle('max-h-0');
      menu.classList.toggle('max-h-[300px]');
      menuIcon.classList.toggle('hidden');
      closeIcon.classList.toggle('hidden');
    });

    // Transparent → Glassy + color switch
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        header.classList.add('bg-white/60', 'backdrop-blur-xl', 'shadow-lg', 'border-b', 'border-white/30');
        logoText.classList.replace('text-white', 'text-blue-700');
        navLinks.forEach(link => {
          link.classList.replace('text-white', 'text-gray-800');
        });
        menuBtnIcon.classList.replace('text-white', 'text-gray-800');
      } else {
        header.classList.remove('bg-white/60', 'backdrop-blur-xl', 'shadow-lg', 'border-b', 'border-white/30');
        logoText.classList.replace('text-blue-700', 'text-white');
        navLinks.forEach(link => {
          link.classList.replace('text-gray-800', 'text-white');
        });
        menuBtnIcon.classList.replace('text-gray-800', 'text-white');
      }
    });
  </script>

</body>

</html>