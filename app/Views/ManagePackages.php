<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vendor Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

  <!-- Sidebar -->
  <aside class="w-64 bg-blue-900 text-white h-screen p-4 space-y-4">
    <h2 class="text-2xl font-bold mb-6">Vendor Panel</h2>
    <nav class="space-y-2">
      <a href="#" class="block p-2 rounded hover:bg-blue-700">Dashboard</a>
      <a href="#" class="block p-2 rounded hover:bg-blue-700">My Packages</a>
      <a href="#" class="block p-2 rounded hover:bg-blue-700">Bookings</a>
      <a href="#" class="block p-2 rounded hover:bg-blue-700">Earnings</a>
      <a href="#" class="block p-2 rounded hover:bg-blue-700">Profile</a>
    </nav>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-6">
    <h1 class="text-3xl font-bold mb-6">Vendor Dashboard</h1>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
      <div class="bg-white shadow rounded p-4 text-center">Active Packages</div>
      <div class="bg-white shadow rounded p-4 text-center">Total Bookings</div>
      <div class="bg-white shadow rounded p-4 text-center">Earnings</div>
    </div>

    <!-- My Packages -->
    <section class="bg-white shadow rounded p-4 mb-6">
      <h2 class="text-xl font-bold mb-4">My Packages</h2>
      <button class="mb-4 px-4 py-2 bg-blue-600 text-white rounded">+ Add New Package</button>
      <div class="bg-gray-200 h-24 flex items-center justify-center">Packages Table</div>
    </section>

    <!-- Recent Bookings -->
    <section class="bg-white shadow rounded p-4">
      <h2 class="text-xl font-bold mb-4">Recent Bookings</h2>
      <div class="bg-gray-200 h-24 flex items-center justify-center">Bookings Table</div>
    </section>
  </main>
</body>
</html>
