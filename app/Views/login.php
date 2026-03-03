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
      <a href="/packages" class="text-black hover:underline">Packages</a>
      <a href="/vendors" class="text-black hover:underline">Vendors</a>
      <a href="/contact" class="text-black hover:underline">Contact</a>
      <?php if (session()->get('logged_in')): ?>
        <span class="text-black font-semibold">
          <?= esc(session()->get('full_name')) ?>
        </span>
        <a href="/logout" class="ml-2 text-red-600 hover:underline">Logout</a>
      <?php else: ?>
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
      <div class="bg-[#6699ff] h-32 flex items-center justify-center text-black rounded-lg shadow">Island Tours</div>
      <div class="bg-[#6699ff] h-32 flex items-center justify-center text-black rounded-lg shadow">Adventure</div>
      <div class="bg-[#6699ff] h-32 flex items-center justify-center text-black rounded-lg shadow">Family Fun</div>
      <div class="bg-[#6699ff] h-32 flex items-center justify-center text-black rounded-lg shadow">Cultural Trips</div>
    </div>
  </section>

  <!-- Featured Packages -->
  <section class="p-6">
    <h3 class="text-2xl font-bold mb-4">Featured Packages</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-[#3366cc] h-48 flex items-center justify-center text-black font-semibold rounded-lg shadow">Package 1</div>
      <div class="bg-[#3366cc] h-48 flex items-center justify-center text-black font-semibold rounded-lg shadow">Package 2</div>
      <div class="bg-[#3366cc] h-48 flex items-center justify-center text-black font-semibold rounded-lg shadow">Package 3</div>
    </div>
  </section>

  <!-- Top Vendors -->
  <section class="p-6">
    <h3 class="text-2xl font-bold mb-4">Top Vendors</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <div class="bg-[#003366] h-32 flex items-center justify-center text-black rounded-lg shadow">Vendor A</div>
      <div class="bg-[#003366] h-32 flex items-center justify-center text-black rounded-lg shadow">Vendor B</div>
      <div class="bg-[#003366] h-32 flex items-center justify-center text-black rounded-lg shadow">Vendor C</div>
      <div class="bg-[#003366] h-32 flex items-center justify-center text-black rounded-lg shadow">Vendor D</div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="p-6">
    <h3 class="text-2xl font-bold mb-4">What Our Travelers Say</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-[#99ccff] h-24 flex items-center justify-center text-black rounded-lg shadow">Review 1</div>
      <div class="bg-[#99ccff] h-24 flex items-center justify-center text-black rounded-lg shadow">Review 2</div>
      <div class="bg-[#99ccff] h-24 flex items-center justify-center text-black rounded-lg shadow">Review 3</div>
    </div>
  </section>

  <!-- Call To Action -->
  <section class="p-6 text-center">
    <h3 class="text-2xl font-bold mb-2">Ready to Book Your Trip?</h3>
    <p class="mb-4">Explore hundreds of packages from trusted vendors</p>
    <button class="bg-[#003366] text-black px-6 py-2 rounded font-semibold shadow">Explore Packages</button>
  </section>

  <!-- Footer -->
  <footer class="bg-[#3366cc] text-black text-center text-sm py-6">
    © 2025 Travel Marketplace · All rights reserved
  </footer>

  <!-- Login Modal -->
  <div id="loginModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 .hidden">
    <div class="bg-white p-6 rounded-lg w-96 relative">
      <button onclick="closeModal()" class="absolute top-2 right-2 text-gray-600 hover:text-black">✖</button>
      <h2 class="text-xl font-bold mb-4">Login</h2>

      <!-- Error Message -->
      <?php if(session()->getFlashdata('error')): ?>
        <div class="p-2 mb-3 text-sm text-red-600 bg-red-100 rounded">
          <?= session()->getFlashdata('error') ?>
        </div>
      <?php endif; ?>

      <form action="/login" method="post" class="space-y-4">
        <div>
          <label for="email" class="block text-sm">Email</label>
          <input type="email" id="email" name="email" required class="w-full border rounded px-3 py-2">
        </div>
        <div>
          <label for="password" class="block text-sm">Password</label>
          <input type="password" id="password" name="password" required class="w-full border rounded px-3 py-2">
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
          Login
        </button>
      </form>
    </div>
  </div>

  <script>
    function openModal() {
      document.getElementById('loginModal').classList.remove('hidden');
    }
    function closeModal() {
      document.getElementById('loginModal').classList.add('hidden');
    }

    // Auto-open modal if error exists
    <?php if(session()->getFlashdata('error')): ?>
      document.addEventListener("DOMContentLoaded", function() {
        openModal();
      });
    <?php endif; ?>
  </script>

</body>
</html>
