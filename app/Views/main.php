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
      <!--HELPHELPHELP-->
      <img src="./MANGROOVE/public/assets/images/Banner Mangrove.MOV" alt="Hero Background"
        class="w-full h-full object-cover animate-zoom-in-hero">
    </div>

    <!-- Dark Overlay -->
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>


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
      <div class="md:flex md:justify-between">
        <div class="mc-ft__cnt">
          <div class="mc-ft__links">
            <div class="mc-ft__block">
              <h3 class="mc-ft__block-title">Contact Us</h3>
              <ul class="mc-ft__link-list">
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="/pages/support/?locale=en-MY&amp;curr=USD">Customer Support</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="/pages/customer-service/?locale=en-MY&amp;curr=USD">Service Guarantee</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="/pages/service/?locale=en-MY&amp;curr=USD">More Service Info</a></li>
              </ul>
              <ul class="mc-ft__social">
                <li class="mc-ft__social-item social-icon-facebook"><a target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/tripcom.my?locale=en-MY&amp;curr=USD"><img src="https://dimg04.tripcdn.com/images/05E2n12000huugghdC2CF.png" alt="facebook"></a></li>
                <li class="mc-ft__social-item social-icon-x"><a target="_blank" rel="noopener noreferrer" href="https://twitter.com/Trip?locale=en-MY&amp;curr=USD"><img src="https://dimg04.tripcdn.com/images/05E3512000huufeaoDEDA.png" alt="x"></a></li>
                <li class="mc-ft__social-item social-icon-youtube"><a target="_blank" rel="noopener noreferrer" href="https://www.youtube.com/channel/UCzIZG2sqaI3UHV2xrvHXtZg?locale=en-MY&amp;curr=USD"><img src="https://dimg04.tripcdn.com/images/05E1212000huufq8u4108.png" alt="youtube"></a></li>
              </ul>
            </div>
            <div class="mc-ft__block">
              <h3 class="mc-ft__block-title">About</h3>
              <ul class="mc-ft__link-list">
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="/pages/about-us/?locale=en-MY&amp;curr=USD">About Trip.com</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="https://www.trip.com/newsroom/?locale=en-xx&amp;curr=USD">News</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="https://careers.trip.com/?locale=en-MY&amp;curr=USD">Careers</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="/contents/service-guideline/terms.html?locale=en-MY&amp;curr=USD">Terms &amp; Conditions</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="/contents/service-guideline/privacy-policy.html?locale=en-MY&amp;curr=USD">Privacy Statement</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="/contents/eaa-accessibility-statement.html?locale=en-MY&amp;curr=USD">Accessibility Statement</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="https://group.trip.com/?locale=en-US&amp;curr=USD">About Trip.com Group</a></li>
              </ul>
            </div>
            <div class="mc-ft__block">
              <h3 class="mc-ft__block-title">Other Services</h3>
              <ul class="mc-ft__link-list">
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="https://investors.trip.com?locale=en-MY&amp;curr=USD">Investor Relations</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="/customer/loyalty/?locale=en-my&amp;curr=USD">Trip.com Rewards</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="https://www.trip.com/partners/index?locale=en-MY&amp;curr=USD">Affiliate Programme</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="/list-your-property?channel=2&amp;locale=en-MY&amp;curr=USD">List Your Property</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="/m/vbooking/home?locale=en-MY&amp;curr=USD">Become a Supplier</a></li>
                <li class="mc-ft__list-item"><a target="_blank" rel="nofollow noopener noreferrer" href="https://src.trip.com/?locale=en-MY&amp;curr=USD#/Home">Security</a></li>
              </ul>
            </div>
          </div>
          <div class="mc-ft__others">
            <div class="mc-ft__payment">
              <div class="mc-ft__payment-title" role="heading" aria-level="3">Payment Methods</div>
              <div class="mc-ft__payment-body"><img class="mc-ft__payment-icon" src="https://static.tripcdn.com/packages/h5paymentsdk/payment_ares/*/ibuBankIcon/UNIONPAY-76x52.png" alt="UNIONPAY"><img class="mc-ft__payment-icon" src="https://static.tripcdn.com/packages/h5paymentsdk/payment_ares/*/ibuBankIcon/MC-76x52.png" alt="MC"><img class="mc-ft__payment-icon" src="https://static.tripcdn.com/packages/h5paymentsdk/payment_ares/*/ibuBankIcon/VISA-76x52.png" alt="VISA"><img class="mc-ft__payment-icon" src="https://static.tripcdn.com/packages/h5paymentsdk/payment_ares/*/ibuBankIcon/AMEX-76x52.png" alt="AMEX"><img class="mc-ft__payment-icon" src="https://static.tripcdn.com/packages/h5paymentsdk/payment_ares/*/ibuBankIcon/JCB-76x52.png" alt="JCB"><img class="mc-ft__payment-icon" src="https://static.tripcdn.com/packages/h5paymentsdk/payment_ares/*/ibuBankIcon/DINERS-76x52.png" alt="DINERS"><img class="mc-ft__payment-icon" src="https://static.tripcdn.com/packages/h5paymentsdk/payment_ares/*/ibuBankIcon/DISCOVER-76x52.png" alt="DISCOVER"><img class="mc-ft__payment-icon" src="https://static.tripcdn.com/packages/h5paymentsdk/payment_ares/*/ibuThirdpay/APPLE-76x52.png" alt="APPLE"><img class="mc-ft__payment-icon" src="https://static.tripcdn.com/packages/h5paymentsdk/payment_ares/*/ibuThirdpay/TNG-76x52.png" alt="TNG"><img class="mc-ft__payment-icon" src="https://static.tripcdn.com/packages/h5paymentsdk/payment_ares/*/ibuThirdpay/GOOGLE-76x52.png" alt="GOOGLE"></div>
            </div>
            <div class="mc-ft__partner">
              <div class="mc-ft__partner-title" role="heading" aria-level="3">Our Partners</div>
              <div class="mc-ft__partner-body">
                <div class="mc-ft__partner-item"><img class="mc-ft__partner-logo" alt="GOOGLE" src="https://ak-d.tripcdn.com/images/05E6e12000cjso3ro7BEE.png"></div>
                <div class="mc-ft__partner-item"><img class="mc-ft__partner-logo" alt="TRIPADVISOR" src="https://ak-d.tripcdn.com/images/05E4f12000cjsls8g082A.png"></div>
              </div>
            </div>
          </div>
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