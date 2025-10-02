<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Travel Marketplace - Main Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white text-black">

  <!-- Header -->
  <header class="bg-white shadow p-4 flex justify-between items-center sticky top-0 z-50">
    <h1 class="text-2xl font-bold text-black">Travel Marketplace</h1>
    <nav class="space-x-4">
      <a href="/" class="text-black hover:underline">Home</a>
      <a href="/discovery" class="text-black hover:underline">Packages</a>
      <a href="/vendors" class="text-black hover:underline">Vendors</a>
      <a href="/contact" class="text-black hover:underline">Contact</a>

      <?php if (session()->get('logged_in')): ?>
        <!-- If logged in, show name + logout -->
        <span class="text-black font-semibold">
          👋 <?= esc(session()->get('full_name')) ?>
        </span>
        <a href="/logout" class="text-red-600 font-medium hover:underline">Logout</a>
      <?php else: ?>
        <!-- If not logged in, show login button -->
        <button onclick="openModal()" class="text-black hover:underline">Login</button>
      <?php endif; ?>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="relative bg-[#99ccff] h-96 flex flex-col items-center justify-center text-center">
    <h2 class="text-4xl font-bold mb-4">Discover Your Next Adventure</h2>
    <p class="mb-6">Find tours, activities, and packages from trusted vendors worldwide</p>
  </section>

  <!-- Popular Categories -->
  <section class="p-6">
    <h3 class="text-2xl font-bold mb-4">Popular Categories</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <div
        class="bg-[#6699ff] h-32 flex items-center justify-center text-black rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Island Tours</div>
      <div
        class="bg-[#6699ff] h-32 flex items-center justify-center text-black rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Adventure</div>
      <div
        class="bg-[#6699ff] h-32 flex items-center justify-center text-black rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Family Fun</div>
      <div
        class="bg-[#6699ff] h-32 flex items-center justify-center text-black rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Cultural Trips</div>
    </div>
  </section>

  <!-- Featured Packages -->
  <section class="p-6">
    <h3 class="text-2xl font-bold mb-4">Featured Packages</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div
        class="bg-[#3366cc] h-48 flex items-center justify-center text-black font-semibold rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Package 1</div>
      <div
        class="bg-[#3366cc] h-48 flex items-center justify-center text-black font-semibold rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Package 2</div>
      <div
        class="bg-[#3366cc] h-48 flex items-center justify-center text-black font-semibold rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Package 3</div>
    </div>
  </section>

  <!-- Top Vendors -->
  <section class="p-6">
    <h3 class="text-2xl font-bold mb-4">Top Vendors</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <div
        class="bg-[#003366] h-32 flex items-center justify-center text-black rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Vendor A</div>
      <div
        class="bg-[#003366] h-32 flex items-center justify-center text-black rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Vendor B</div>
      <div
        class="bg-[#003366] h-32 flex items-center justify-center text-black rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Vendor C</div>
      <div
        class="bg-[#003366] h-32 flex items-center justify-center text-black rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Vendor D</div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="p-6">
    <h3 class="text-2xl font-bold mb-4">What Our Travelers Say</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div
        class="bg-[#99ccff] h-24 flex items-center justify-center text-black rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Review 1</div>
      <div
        class="bg-[#99ccff] h-24 flex items-center justify-center text-black rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Review 2</div>
      <div
        class="bg-[#99ccff] h-24 flex items-center justify-center text-black rounded-lg shadow hover:scale-105 hover:shadow-xl transition">
        Review 3</div>
    </div>
  </section>

  <!-- Call To Action -->
  <section class="p-6 text-center">
    <h3 class="text-2xl font-bold mb-2">Ready to Book Your Trip?</h3>
    <p class="mb-4">Explore hundreds of packages from trusted vendors</p>

    <form action="/discovery">
      <button
        class="bg-[#003366] text-black px-6 py-2 rounded font-semibold shadow hover:scale-105 hover:shadow-xl transition">
        Explore Packages
      </button>
    </form>

  </section>

  <!-- Footer -->
  <footer class="bg-[#3366cc] text-black text-center text-sm py-6">
    © <?= date('Y') ?> Travel Marketplace · All rights reserved
  </footer>

  <!-- LOGIN MODAL -->
  <?php if (!session()->get('logged_in')): ?>
    <div id="loginModal" class="fixed inset-0 hidden items-center justify-center bg-black bg-opacity-50 z-50">
      <div class="bg-white rounded-lg w-96 p-6 shadow-lg">
        <h2 class="text-xl font-bold mb-4">Login</h2>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="mb-3 text-red-600 text-sm">
            <?= session()->getFlashdata('error') ?>
          </div>
        <?php endif; ?>

        <form action="/login" method="post" class="space-y-4">
          <div>
            <label for="email" class="block text-sm font-medium">Email</label>
            <input type="email" name="email" id="email" required class="w-full border rounded-lg p-2">
          </div>
          <div>
            <label for="password" class="block text-sm font-medium">Password</label>
            <input type="password" name="password" id="password" required class="w-full border rounded-lg p-2">
          </div>
          <div class="flex justify-end">
            <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded-lg mr-2">Cancel</button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Login</button>
          </div>
        </form>
      </div>
    </div>
  <?php endif; ?>

  <!-- JS -->
  <script>
    function openModal() {
      document.getElementById('loginModal').classList.remove('hidden');
      document.getElementById('loginModal').classList.add('flex');
    }
    function closeModal() {
      document.getElementById('loginModal').classList.add('hidden');
    }
  </script>

</body>

</html>