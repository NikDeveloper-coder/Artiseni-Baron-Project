<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?=  esc($vendor['vendor_name']) ?></title>
  <link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">


  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet" />

  <style>
    html {
      scroll-behavior: smooth;
    }
  </style>
</head>

<body class="bg-base-100 text-base-content">

  <!-- Navbar -->
  <?php
  // fallback values (if DB empty)
  $logoUrl  = !empty($header['logo_url']) ? $header['logo_url'] : base_url('assets/images/png/Logo CCB/Icon CCB White.png');
  $brand    = !empty($header['brand_title']) ? $header['brand_title'] : 'Cuti Cuti Baron';
  $videoUrl = !empty($header['video_url']) ? $header['video_url'] : base_url('assets/images/Banner.mp4');

  // only show active nav (if you later add is_active column)
  // for now show all:
  $nav = $navItems ?? [];
  ?>

  <header
    id="main-header"
    class="fixed top-0 left-0 w-full z-50 transition-all duration-500
         bg-transparent border-b border-transparent">

    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-2">

      <!-- Brand -->
      <a href="<?= base_url('/') ?>" class="flex items-center gap-3">
        <img
          src="<?= esc($logoUrl) ?>"
          alt="<?= esc($brand) ?> Logo"
          class="h-10 w-auto" />

        <h1
          id="logo-text"
          class="text-3xl font-extrabold tracking-tight transition-colors duration-500 text-white">
          <?= esc($brand) ?>
        </h1>
      </a>

      <!-- Desktop Navigation -->
      <nav id="nav-links" class="hidden md:flex space-x-8">
        <?php if (empty($nav)): ?>
          <a href="<?= base_url('/') ?>"
            class="text-xl nav-item relative font-semibold transition duration-300 group text-white">
            Home
            <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-blue-300 transition-all duration-300 group-hover:w-full"></span>
          </a>
          <a href="<?= site_url('packageBooking/' . $vendor['vendor_name']) ?>"
            class="text-xl nav-item relative font-semibold transition duration-300 group text-white">
            Book Now
            <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-blue-300 transition-all duration-300 group-hover:w-full"></span>
          </a>
        <?php else: ?>
          <?php foreach ($nav as $item): ?>
            <a href="<?= esc($item['link']) ?>"
              class="text-xl nav-item relative font-semibold transition duration-300 group text-white">
              <?= esc($item['text']) ?>
              <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-blue-300 transition-all duration-300 group-hover:w-full"></span>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </nav>

      <!-- Mobile Menu Button -->
      <button
        id="menu-btn"
        class="md:hidden focus:outline-none transition-transform duration-300 hover:scale-110 text-white"
        type="button"
        aria-label="Open menu"
        aria-expanded="false"
        aria-controls="mobile-menu">

        <svg id="menu-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>

        <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Mobile Dropdown Menu -->
    <nav
      id="mobile-menu"
      class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out md:hidden
           bg-white/90 backdrop-blur-md rounded-xl shadow-lg mx-4 mt-3 space-y-2 border border-white/40">

      <?php if (empty($nav)): ?>
        <a href="<?= base_url('/') ?>"
          class="mobile-link block px-6 py-3 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-lg transition">
          Home
        </a>
      <?php else: ?>
        <?php foreach ($nav as $item): ?>
          <a href="<?= esc($item['link']) ?>"
            class="mobile-link block px-6 py-3 text-gray-800 font-semibold hover:bg-blue-50 hover:text-blue-700 rounded-lg transition">
            <?= esc($item['text']) ?>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </nav>
  </header>

  <!-- Hero -->
  <section class="relative">
    <div class="absolute inset-0">
      <img
        src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=2400&q=80"
        alt="Mangrove Tour"
        class="w-full h-full object-cover" />
      <div class="absolute inset-0 bg-black/50"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 py-16 lg:py-24">
      <div class="max-w-3xl">
        <h1 class="mt-4 text-4xl lg:text-5xl font-bold text-white"><?= esc($vendor['vendor_name']) ?></h1>
        <p class="mt-4 text-white/90 text-lg leading-relaxed">
          Explore the wonders of Kilim Geoforest Park — breathtaking landscapes, bat & crocodile caves,
          eagle watching, and swimming at a private beach. Choose from private or shared packages,
          and enjoy meals at floating restaurants.
        </p>

        <div class="mt-8 flex flex-col sm:flex-row gap-3">
          <a href="#packages" class="btn btn-primary">View Packages</a>
          <a href="#overview" class="btn btn-outline text-white border-white/50 hover:border-white">Learn More</a>
        </div>

        <div class="mt-10 flex flex-wrap gap-3">
          <div class="stat bg-base-100/90 rounded-box shadow">
            <div class="stat-title">Trip Type</div>
            <div class="stat-value text-lg">Half Day</div>
          </div>
          <div class="stat bg-base-100/90 rounded-box shadow">
            <div class="stat-title">Minimum Age</div>
            <div class="stat-value text-lg">8 years</div>
          </div>
          <div class="stat bg-base-100/90 rounded-box shadow">
            <div class="stat-title">Availability</div>
            <div class="stat-value text-lg">Year-round</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Overview -->
  <section id="overview" class="max-w-7xl mx-auto px-4 py-14 lg:py-20">
    <div class="grid lg:grid-cols-2 gap-10 items-start">
      <div>
        <p class="uppercase tracking-widest text-sm opacity-70">The Amazing Experience</p>
        <h2 class="mt-2 text-3xl font-bold">Discover Langkawi's Hidden Gems</h2>
        <p class="mt-4 opacity-80 leading-relaxed">
          Set sail into the Kilim Geoforest Park — part of the UNESCO Network of Global Geoparks —
          and explore ancient geological heritage, rich biodiversity, and the beauty of Kilim Village.
        </p>

        <div class="mt-6 join join-vertical w-full border border-base-200 rounded-box overflow-hidden">
          <div class="collapse collapse-arrow join-item bg-base-100">
            <input type="radio" name="faq" checked />
            <div class="collapse-title text-lg font-semibold">What you’ll see</div>
            <div class="collapse-content">
              <ul class="list-disc pl-5 opacity-80 space-y-1">
                <li>River cruise through mangroves</li>
                <li>Bat cave & crocodile cave</li>
                <li>Eagle watching, fish farms & islands</li>
                <li>Optional private beach swim / floating restaurant lunch</li>
              </ul>
            </div>
          </div>

          <div class="collapse collapse-arrow join-item bg-base-100">
            <input type="radio" name="faq" />
            <div class="collapse-title text-lg font-semibold">Good to know</div>
            <div class="collapse-content">
              <ul class="list-disc pl-5 opacity-80 space-y-1">
                <li>Bring sunscreen, hat, and water</li>
                <li>Wear comfortable clothing & sandals</li>
                <li>Keep your phone in a dry bag</li>
              </ul>
            </div>
          </div>

          <div class="collapse collapse-arrow join-item bg-base-100">
            <input type="radio" name="faq" />
            <div class="collapse-title text-lg font-semibold">Safety & guides</div>
            <div class="collapse-content">
              <p class="opacity-80">
                Your trip is led by experienced local guides. Always follow instructions on the boat and at stops.
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Optional right-side card (you removed earlier) -->
      <div class="card bg-base-100 shadow-xl border border-base-200">
        <div class="card-body">
          <h3 class="card-title">Why Choose Us?</h3>
          <div class="grid sm:grid-cols-2 gap-4 mt-2">
            <div class="p-4 rounded-box bg-base-200/60">
              <div class="font-semibold">Best rates</div>
              <div class="opacity-80 text-sm mt-1">Transparent pricing with no hidden fees.</div>
            </div>
            <div class="p-4 rounded-box bg-base-200/60">
              <div class="font-semibold">Local guides</div>
              <div class="opacity-80 text-sm mt-1">Explore safely with knowledgeable guides.</div>
            </div>
            <div class="p-4 rounded-box bg-base-200/60">
              <div class="font-semibold">Fast booking</div>
              <div class="opacity-80 text-sm mt-1">Reserve your preferred time quickly.</div>
            </div>
            <div class="p-4 rounded-box bg-base-200/60">
              <div class="font-semibold">Great experience</div>
              <div class="opacity-80 text-sm mt-1">Unforgettable stops & scenic views.</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Packages -->
  <section id="packages" class="bg-base-200/40">
    <div class="max-w-7xl mx-auto px-4 py-14 lg:py-20">

      <div class="flex flex-col items-center justify-center text-center gap-2">
        <h2 class="text-3xl font-bold">Tour Packages</h2>
        <p class="opacity-80 max-w-2xl">
          Choose private or shared adventures — flexible times and unforgettable stops.
        </p>
      </div>

      <div id="packageGrid" class="mt-8 grid md:grid-cols-2 xl:grid-cols-3 gap-6">

        <?php if (empty($packages)): ?>
          <div class="md:col-span-2 xl:col-span-3">
            <p class="text-center py-10 opacity-70">No packages available.</p>
          </div>
        <?php else: ?>

          <?php foreach ($packages as $p): ?>
            <?php
            // Support either column name: itinerary OR places_visited
            $raw = $p['itinerary'] ?? ($p['places_visited'] ?? '[]');
            $places = json_decode($raw, true);

            // If decode fails, fallback to empty array
            if (!is_array($places)) $places = [];
            ?>

            <div class="card bg-base-100 shadow-xl border border-base-200">
              <div class="card-body">
                <h3 class="card-title"><?= esc($p['package_name'] ?? 'Package') ?></h3>

                <div class="mt-2 flex items-center gap-2 flex-wrap">
                  <?php if (!empty($p['price'])): ?>
                    <div class="badge badge-outline">RM<?= esc($p['price']) ?> / Boat</div>
                    <?php
                    if ((str_contains(strtolower($p['package_name']), 'private')) !== false) {
                    ?>
                      <div class="badge badge-primary">Private</div>
                    <?php
                    } else {
                    ?>
                      <div class="badge badge-secondary">Shared</div>
                    <?php
                    }
                    ?>
                  <?php endif; ?>
                </div>

                <?php if (!empty($p['description'])): ?>
                  <p class="mt-3 opacity-80"><?= esc($p['description']) ?></p>
                <?php endif; ?>

                <div class="mt-4">
                  <div class="text-sm font-semibold opacity-80">Places Visited</div>

                  <?php if (empty($places)): ?>
                    <p class="mt-2 text-sm opacity-60">No itinerary provided.</p>
                  <?php else: ?>
                    <ul class="mt-2 text-sm opacity-80 space-y-1 list-disc pl-5">
                      <?php foreach ($places as $place): ?>
                        <li><?= esc($place) ?></li>
                      <?php endforeach; ?>
                    </ul>
                  <?php endif; ?>
                </div>
              </div>
            </div>

          <?php endforeach; ?>
        <?php endif; ?>

      </div>
    </div>
  </section>

  <!-- Gallery -->
  <section id="gallery" class="max-w-7xl mx-auto px-4 py-14 lg:py-20">
    <div class="flex items-end justify-between gap-4 flex-wrap">
      <div>
        <h2 class="text-3xl font-bold">Gallery</h2>
      </div>
    </div>

    <div class="mt-8 grid md:grid-cols-3 gap-4">
      <div class="rounded-2xl overflow-hidden border border-base-200 shadow">
        <img class="w-full h-56 object-cover" src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1400&q=80" alt="Gallery 1">
      </div>
      <div class="rounded-2xl overflow-hidden border border-base-200 shadow">
        <img class="w-full h-56 object-cover" src="https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=1400&q=80" alt="Gallery 2">
      </div>
      <div class="rounded-2xl overflow-hidden border border-base-200 shadow">
        <img class="w-full h-56 object-cover" src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=80" alt="Gallery 3">
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <section>
    <?= $this->renderSection('content') ?>
    <?= $this->include('footer/footer') ?>
  </section>


</body>


<script src="<?= base_url('assets/js/navbar.js') ?>"></script>

</html>