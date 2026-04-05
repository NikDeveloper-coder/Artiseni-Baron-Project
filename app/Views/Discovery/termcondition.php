<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Cuti Cuti Baron Mangrove Tour - Terms & Conditions">
  <title>Cuti Cuti Baron | Terms & Conditions</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/assets/css/style.css">
  <link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">
  <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
  <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet" />
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <style>
    /* Custom styles for header transitions */
    #main-header.scrolled {
      background-color: rgba(30, 58, 138, 0.95);
      backdrop-filter: blur(8px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }
    
    #main-header.scrolled #logo-text {
      color: white;
    }
    
    #main-header.scrolled .nav-item {
      color: #e2e8f0;
    }
    
    #main-header.scrolled .nav-item:hover {
      color: #93c5fd;
    }
    
    .nav-item {
      transition: color 0.2s ease;
    }
    
    /* Enhanced card styles for better readability */
    .policy-card {
      transition: all 0.3s ease;
      border-radius: 1rem;
    }
    
    .policy-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.1);
    }
    
    /* Improved text readability */
    .readable-text {
      line-height: 1.7;
      color: #334155;
      font-size: 1rem;
    }
    
    .section-title {
      font-weight: 700;
      letter-spacing: -0.01em;
      position: relative;
      padding-bottom: 0.75rem;
    }
    
    .section-title:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background-color: #3b82f6;
      border-radius: 3px;
    }
    
    /* List styling */
    .custom-list {
      list-style: none;
      padding-left: 0;
    }
    
    .custom-list li {
      position: relative;
      padding-left: 1.5rem;
      margin-bottom: 0.5rem;
    }
    
    .custom-list li:before {
      content: '✓';
      position: absolute;
      left: 0;
      color: #3b82f6;
      font-weight: 600;
    }
    
    /* Subsection styling */
    .subsection {
      background-color: #f8fafc;
      border-radius: 0.75rem;
      padding: 1.25rem;
      transition: all 0.2s ease;
    }
    
    .subsection:hover {
      background-color: #f1f5f9;
    }
    
    /* Icon styling */
    .policy-icon {
      width: 2.5rem;
      height: 2.5rem;
      background-color: #dbeafe;
      border-radius: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #2563eb;
    }
    
    /* Soft spacing */
    .content-spacing {
      letter-spacing: 0.01em;
    }
  </style>
</head>

<body class="bg-gray-50 text-gray-800 overflow-x-hidden">
  <?php
  // fallback values (if DB empty)
  $logoUrl  = !empty($header['logo_url']) ? $header['logo_url'] : base_url('assets/images/png/Logo CCB/Icon CCB White.png');
  $brand    = !empty($header['brand_title']) ? $header['brand_title'] : 'Cuti Cuti Baron';

  // Static fallback navigation in case database returns empty
  $defaultNav = [
    ['link' => base_url('/'), 'text' => 'Home'],
    ['link' => base_url('/about'), 'text' => 'About Us'],
    ['link' => base_url('/gallery'), 'text' => 'Gallery'],
    ['link' => base_url('/book'), 'text' => 'Book Now'],
  ];
  
  // Use database nav if available, otherwise use default fallback
  $nav = !empty($navItems) ? $navItems : $defaultNav;
  ?>

  <!-- Main Header with Skeleton -->
  <header id="main-header" class="fixed top-0 left-0 w-full z-50 bg-blue-900 transition-all duration-300 rounded-b-xl">
    <!-- Skeleton Header (shown during loading) -->
    <div id="header-skeleton" class="w-full">
      <div class="w-full flex justify-between items-center px-4 py-3 sm:py-4">
        <div class="flex items-center gap-3">
          <div class="h-10 w-10 bg-blue-700/50 rounded-lg animate-pulse"></div>
          <div class="h-8 w-32 bg-blue-700/50 rounded-full animate-pulse"></div>
        </div>
        <div class="hidden md:flex items-center space-x-6">
          <div class="h-5 w-16 bg-blue-700/50 rounded-full animate-pulse"></div>
          <div class="h-5 w-20 bg-blue-700/50 rounded-full animate-pulse"></div>
          <div class="h-5 w-16 bg-blue-700/50 rounded-full animate-pulse"></div>
          <div class="h-5 w-20 bg-blue-700/50 rounded-full animate-pulse"></div>
        </div>
        <div class="md:hidden">
          <div class="h-8 w-8 bg-blue-700/50 rounded-lg animate-pulse"></div>
        </div>
      </div>
    </div>

    <!-- Real Header Content (hidden initially, shown after load) -->
    <div id="real-header" class="hidden">
      <div class="w-full flex justify-between items-center px-4 py-3 sm:py-4">
        <a href="<?= base_url('/') ?>" class="flex items-center gap-3 group">
          <div class="bg-blue-700 rounded-xl p-1.5 shadow-md transition-all duration-300 group-hover:bg-blue-600">
            <img src="<?= esc($logoUrl) ?>" alt="<?= esc($brand) ?> Logo" class="h-5 w-5 sm:h-6 sm:w-6" />
          </div>
          <h1 id="logo-text" class="text-lg sm:text-xl md:text-2xl lg:text-3xl font-extrabold tracking-tight text-white">
            <?= esc($brand) ?>
          </h1>
        </a>

        <nav id="nav-links-container" class="hidden md:flex items-center space-x-6 lg:space-x-8">
          <?php foreach ($nav as $item): ?>
            <a href="<?= esc($item['link']) ?>" class="nav-item relative text-white font-semibold text-base lg:text-lg transition-colors duration-200 py-2 hover:text-blue-200">
              <?= esc($item['text']) ?>
            </a>
          <?php endforeach; ?>
        </nav>

        <div class="md:hidden flex items-center">
          <button id="menu-btn" class="text-white focus:outline-none transition-transform duration-200 hover:scale-110 active:scale-95 z-50 relative">
            <svg id="menu-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 hidden absolute top-0 left-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>

      <nav id="mobile-menu" class="md:hidden max-h-0 overflow-hidden bg-white rounded-2xl shadow-xl mx-3 sm:mx-4 transition-all duration-300 ease-in-out">
        <div class="p-3 space-y-1">
          <?php foreach ($nav as $index => $item): ?>
            <a href="<?= esc($item['link']) ?>"
              class="block px-5 py-3.5 text-gray-700 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-xl transition-all duration-200"
              style="transition-delay: <?= $index * 0.03 ?>s">
              <?= esc($item['text']) ?>
            </a>
          <?php endforeach; ?>
        </div>
      </nav>
    </div>
  </header>

  <!-- Terms & Conditions Header Section - Softer and cleaner -->
  <section class="bg-gradient-to-r from-blue-800 to-blue-700 pt-32 pb-20">
    <div class="max-w-4xl mx-auto text-center px-6">
      <!-- Skeleton -->
      <div id="terms-header-skeleton" class="animate-pulse">
        <div class="h-12 bg-blue-600 rounded-full w-64 mx-auto mb-4"></div>
        <div class="h-6 bg-blue-600 rounded-full w-3/4 mx-auto"></div>
        <div class="h-6 bg-blue-600 rounded-full w-2/3 mx-auto mt-2"></div>
      </div>
      <!-- Real Content -->
      <div id="terms-header-real" class="hidden">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-5">Terms & Conditions</h1>
        <p class="text-blue-100 text-lg max-w-2xl mx-auto leading-relaxed">
          Welcome to <?= esc($brand) ?>. Please read the following details carefully as it governs your use of our services and bookings.
        </p>
      </div>
    </div>
  </section>

  <?php
  // Enhanced content data with more details
  $termsContent = [
      'outdoor_title' => 'Outdoor Activities & Tour Policies',
      'privacy_title' => 'Privacy Policy',
      'tour_packages' => [
          'pickup_times' => 'Pick-up times are set on the website and subject to change based on weather and traffic conditions.',
          'destinations' => 'All destinations are clearly outlined for each tour package on our website.',
          'booking_cutoff' => 'Bookings made after 10:30 PM will be processed the next business day.'
      ],
      'payment' => 'Full payment is required at the time of booking to secure your reservation.',
      'refund' => 'All bookings are non-refundable. No exceptions for cancellations or no-shows.',
      'contact_email' => 'cuticutibaron@gmail.com',
      'safety' => 'Safety is our top priority. All tours include life jackets and safety briefings before departure.',
      'cancellation' => 'In case of extreme weather conditions, we reserve the right to cancel or reschedule tours for your safety.'
  ];
  ?>

  <main class="max-w-4xl mx-auto px-6 py-12 space-y-10">

    <!-- Outdoor Activities Section - Enhanced -->
    <section class="policy-card bg-white shadow-md overflow-hidden">
      <!-- Skeleton -->
      <div id="skeleton-outdoor" class="p-8">
        <div class="animate-pulse">
          <div class="h-8 bg-gray-200 rounded w-3/4 mb-6"></div>
          <div class="space-y-5">
            <div>
              <div class="h-6 bg-gray-200 rounded w-1/3 mb-3"></div>
              <div class="space-y-2">
                <div class="h-4 bg-gray-100 rounded w-full"></div>
                <div class="h-4 bg-gray-100 rounded w-5/6"></div>
                <div class="h-4 bg-gray-100 rounded w-4/6"></div>
              </div>
            </div>
            <div>
              <div class="h-6 bg-gray-200 rounded w-1/4 mb-3"></div>
              <div class="h-4 bg-gray-100 rounded w-full"></div>
            </div>
            <div>
              <div class="h-6 bg-gray-200 rounded w-1/4 mb-3"></div>
              <div class="space-y-2">
                <div class="h-4 bg-gray-100 rounded w-full"></div>
                <div class="h-4 bg-gray-100 rounded w-5/6"></div>
              </div>
            </div>
            <div>
              <div class="h-6 bg-gray-200 rounded w-1/5 mb-3"></div>
              <div class="h-4 bg-gray-100 rounded w-2/3"></div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Real Content -->
      <div id="real-outdoor" class="p-8 md:p-10 hidden">
        <div class="flex items-start gap-4 mb-7">
          <div class="policy-icon flex-shrink-0">
            <i class="fas fa-tree text-xl"></i>
          </div>
          <div class="flex-1">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 section-title"><?= $termsContent['outdoor_title'] ?></h2>
          </div>
        </div>
        
        <div class="space-y-6 readable-text content-spacing">
          <div class="subsection">
            <div class="flex items-center gap-3 mb-3">
              <i class="fas fa-ship text-blue-600 text-lg"></i>
              <h3 class="text-lg font-semibold text-gray-800">Tour Packages</h3>
            </div>
            <ul class="custom-list space-y-2">
              <li><span class="font-medium text-gray-700">Pick-Up Times:</span> <?= $termsContent['tour_packages']['pickup_times'] ?></li>
              <li><span class="font-medium text-gray-700">Destinations:</span> <?= $termsContent['tour_packages']['destinations'] ?></li>
              <li><span class="font-medium text-gray-700">Booking Cut-Off:</span> <?= $termsContent['tour_packages']['booking_cutoff'] ?></li>
            </ul>
          </div>

          <div class="subsection">
            <div class="flex items-center gap-3 mb-3">
              <i class="fas fa-credit-card text-blue-600 text-lg"></i>
              <h3 class="text-lg font-semibold text-gray-800">Online Payment</h3>
            </div>
            <p class="text-gray-600 mb-2"><?= $termsContent['payment'] ?></p>
            <p class="text-gray-600">We use secure payment providers to ensure your transaction is safe and encrypted.</p>
          </div>

          <div class="subsection">
            <div class="flex items-center gap-3 mb-3">
              <i class="fas fa-shield-alt text-blue-600 text-lg"></i>
              <h3 class="text-lg font-semibold text-gray-800">Safety First</h3>
            </div>
            <p class="text-gray-600"><?= $termsContent['safety'] ?></p>
            <p class="text-gray-600 mt-2"><?= $termsContent['cancellation'] ?></p>
          </div>

          <div class="subsection">
            <div class="flex items-center gap-3 mb-3">
              <i class="fas fa-hand-holding-usd text-blue-600 text-lg"></i>
              <h3 class="text-lg font-semibold text-gray-800">Refund Policy</h3>
            </div>
            <p class="text-gray-600"><?= $termsContent['refund'] ?></p>
          </div>

          <div class="subsection">
            <div class="flex items-center gap-3 mb-3">
              <i class="fas fa-envelope text-blue-600 text-lg"></i>
              <h3 class="text-lg font-semibold text-gray-800">Contact Us</h3>
            </div>
            <p class="text-gray-600">
              For help with your booking or questions, email us at 
              <a href="mailto:<?= $termsContent['contact_email'] ?>" class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                <?= $termsContent['contact_email'] ?>
              </a>
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Privacy Policy Section - Enhanced -->
    <section class="policy-card bg-white shadow-md overflow-hidden">
      <!-- Skeleton -->
      <div id="skeleton-privacy" class="p-8">
        <div class="animate-pulse">
          <div class="h-8 bg-gray-200 rounded w-1/2 mb-6"></div>
          <div class="space-y-5">
            <div>
              <div class="h-6 bg-gray-200 rounded w-2/5 mb-3"></div>
              <div class="h-4 bg-gray-100 rounded w-full"></div>
              <div class="h-4 bg-gray-100 rounded w-5/6 mt-1"></div>
            </div>
            <div>
              <div class="h-6 bg-gray-200 rounded w-1/3 mb-3"></div>
              <div class="h-4 bg-gray-100 rounded w-full"></div>
              <div class="space-y-1 mt-2">
                <div class="h-3 bg-gray-100 rounded w-3/4"></div>
                <div class="h-3 bg-gray-100 rounded w-2/3"></div>
                <div class="h-3 bg-gray-100 rounded w-4/5"></div>
              </div>
            </div>
            <div>
              <div class="h-6 bg-gray-200 rounded w-1/3 mb-3"></div>
              <div class="h-4 bg-gray-100 rounded w-full"></div>
              <div class="h-4 bg-gray-100 rounded w-11/12 mt-1"></div>
            </div>
            <div>
              <div class="h-6 bg-gray-200 rounded w-2/5 mb-3"></div>
              <div class="h-4 bg-gray-100 rounded w-full"></div>
            </div>
            <div>
              <div class="h-6 bg-gray-200 rounded w-1/4 mb-3"></div>
              <div class="h-4 bg-gray-100 rounded w-2/3"></div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Real Content -->
      <div id="real-privacy" class="p-8 md:p-10 hidden">
        <div class="flex items-start gap-4 mb-7">
          <div class="policy-icon flex-shrink-0">
            <i class="fas fa-lock text-xl"></i>
          </div>
          <div class="flex-1">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 section-title"><?= $termsContent['privacy_title'] ?></h2>
          </div>
        </div>
        
        <div class="space-y-6 readable-text content-spacing">
          <div class="subsection">
            <div class="flex items-center gap-3 mb-3">
              <i class="fas fa-database text-blue-600 text-lg"></i>
              <h3 class="text-lg font-semibold text-gray-800">Information Collection</h3>
            </div>
            <p class="text-gray-600">
              We collect information from you when you book a tour on our site. This includes your name, email address, phone number, and payment details. All information is collected with your consent and used solely for booking purposes.
            </p>
          </div>

          <div class="subsection">
            <div class="flex items-center gap-3 mb-3">
              <i class="fas fa-chart-line text-blue-600 text-lg"></i>
              <h3 class="text-lg font-semibold text-gray-800">Use of Information</h3>
            </div>
            <p class="text-gray-600 mb-2">The information we collect is used to:</p>
            <ul class="custom-list space-y-1">
              <li>Process your tour bookings and payments securely</li>
              <li>Send you confirmation emails and pick-up details</li>
              <li>Improve our customer service and website experience</li>
              <li>Notify you about important updates or changes to your booking</li>
            </ul>
          </div>

          <div class="subsection">
            <div class="flex items-center gap-3 mb-3">
              <i class="fas fa-shield-virus text-blue-600 text-lg"></i>
              <h3 class="text-lg font-semibold text-gray-800">Data Protection</h3>
            </div>
            <p class="text-gray-600">
              We implement a variety of security measures to maintain the safety of your personal information. All sensitive/credit information is transmitted via Secure Socket Layer (SSL) technology and then encrypted into our payment provider's (Billplz) database, accessible only by authorized personnel.
            </p>
          </div>

          <div class="subsection">
            <div class="flex items-center gap-3 mb-3">
              <i class="fas fa-users text-blue-600 text-lg"></i>
              <h3 class="text-lg font-semibold text-gray-800">Disclosure to Third Parties</h3>
            </div>
            <p class="text-gray-600">
              We do not sell, trade, or otherwise transfer your personally identifiable information to outside parties. This does not include trusted third parties who assist us in operating our website and conducting our business (such as Billplz for payment processing), so long as those parties agree to keep this information confidential.
            </p>
          </div>

          <div class="subsection">
            <div class="flex items-center gap-3 mb-3">
              <i class="fas fa-file-signature text-blue-600 text-lg"></i>
              <h3 class="text-lg font-semibold text-gray-800">Your Consent</h3>
            </div>
            <p class="text-gray-600">
              By using our site, you consent to our website's privacy policy. If we decide to change our privacy policy, we will post those changes on this page.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Help Section - Added for better user experience -->
    <div class="bg-blue-50 rounded-xl p-6 text-center border border-blue-100">
      <i class="fas fa-question-circle text-blue-600 text-3xl mb-3"></i>
      <h3 class="text-lg font-semibold text-gray-800 mb-2">Need Help?</h3>
      <p class="text-gray-600 mb-3">If you have any questions about our terms or privacy policy, please don't hesitate to contact us.</p>
      <a href="mailto:<?= $termsContent['contact_email'] ?>" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg transition-colors">
        <i class="fas fa-envelope"></i>
        Contact Support
      </a>
    </div>

  </main>

  <!-- FOOTER -->
  <?= $this->include('footer/footer') ?>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  
  <script>
    // Initialize AOS
    AOS.init({
      duration: 600,
      once: true,
      offset: 50
    });

    // Header scroll effect and skeleton loading simulation
    document.addEventListener('DOMContentLoaded', function() {
      const header = document.getElementById('main-header');
      const headerSkeleton = document.getElementById('header-skeleton');
      const realHeader = document.getElementById('real-header');
      const termsHeaderSkeleton = document.getElementById('terms-header-skeleton');
      const termsHeaderReal = document.getElementById('terms-header-real');
      const skeletonOutdoor = document.getElementById('skeleton-outdoor');
      const realOutdoor = document.getElementById('real-outdoor');
      const skeletonPrivacy = document.getElementById('skeleton-privacy');
      const realPrivacy = document.getElementById('real-privacy');
      
      // Simulate loading delay (replace with actual data loading event if needed)
      setTimeout(function() {
        // Hide skeletons, show real content
        if (headerSkeleton) headerSkeleton.classList.add('hidden');
        if (realHeader) realHeader.classList.remove('hidden');
        
        if (termsHeaderSkeleton) termsHeaderSkeleton.classList.add('hidden');
        if (termsHeaderReal) termsHeaderReal.classList.remove('hidden');
        
        if (skeletonOutdoor) skeletonOutdoor.classList.add('hidden');
        if (realOutdoor) realOutdoor.classList.remove('hidden');
        
        if (skeletonPrivacy) skeletonPrivacy.classList.add('hidden');
        if (realPrivacy) realPrivacy.classList.remove('hidden');
      }, 600);
      
      // Scroll handler for header background
      window.addEventListener('scroll', function() {
        if (window.scrollY > 20) {
          header.classList.add('scrolled');
        } else {
          header.classList.remove('scrolled');
        }
      });
      
      // Mobile menu functionality
      const menuBtn = document.getElementById('menu-btn');
      const mobileMenu = document.getElementById('mobile-menu');
      const menuIcon = document.getElementById('menu-icon');
      const closeIcon = document.getElementById('close-icon');
      
      if (menuBtn && mobileMenu && menuIcon && closeIcon) {
        menuBtn.addEventListener('click', function() {
          const isOpen = mobileMenu.style.maxHeight && mobileMenu.style.maxHeight !== '0px';
          
          if (isOpen) {
            mobileMenu.style.maxHeight = '0';
            menuIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
          } else {
            mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
            menuIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');
          }
        });
        
        // Close mobile menu when clicking a link
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
          link.addEventListener('click', function() {
            mobileMenu.style.maxHeight = '0';
            menuIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
          });
        });
      }
    });
  </script>
  
  <script src="<?= base_url('assets/js/script.js') ?>"></script>
  <script src="<?= base_url('assets/js/MobileMenu.js') ?>"></script>

</body>

</html>