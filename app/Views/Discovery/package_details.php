<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($package['package_name']) ?> - Package Detail</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">

  <!-- Header -->
  <header class="bg-white shadow p-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">Travel Marketplace</h1>
    <a href="/discovery" class="px-3 py-1 bg-gray-200 rounded">← Back to Packages</a>
  </header>

  <!-- Hero Image -->
  <section class="h-64">
    <img src="<?= base_url('uploads/packages/' . esc($package['image_url'])) ?>"
      alt="<?= esc($package['package_name']) ?>" class="w-full h-full object-cover">
  </section>

  <!-- Main Content -->
  <section class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
    <!-- Left Content -->
    <div class="md:col-span-2 space-y-6">

      <!-- Package Title -->
      <div>
        <h2 class="text-2xl font-bold"><?= esc($package['package_name']) ?></h2>
        <p class="text-sm text-gray-600">by <?= esc($package['vendor_name']) ?></p>
      </div>

      <!-- Description -->
      <div>
        <h3 class="text-xl font-semibold mb-2">Description</h3>
        <p class="bg-gray-200 p-3 rounded"><?= esc($package['description']) ?></p>
      </div>

      <!-- What to Expect -->
      <div>
        <h3 class="text-xl font-semibold mb-2">What to Expect</h3>
        <div class="bg-gray-200 p-3 rounded">
          <?= esc($package['description']) ?>
        </div>
      </div>

      <!-- Reviews Placeholder -->
      <div>
        <h3 class="text-xl font-semibold mb-2">Customer Reviews</h3>
        <div class="space-y-2">
          <div class="bg-gray-200 p-3 rounded">⭐ Review 1</div>
          <div class="bg-gray-200 p-3 rounded">⭐ Review 2</div>
          <div class="bg-gray-200 p-3 rounded">⭐ Review 3</div>
        </div>
      </div>
    </div>

    <!-- Booking Sidebar -->
    <aside class="bg-white shadow p-4 rounded space-y-4">
      <h3 class="text-lg font-semibold">Book This Package</h3>

      <!-- Booking Form -->
      <form action="/booking/store/<?= esc($package['package_id']) ?>" method="post" class="space-y-3">
        <label class="block">
          Date:
          <input type="date" name="booking_date" required class="w-full border p-2 rounded">
        </label>

        <label class="block">
          Time Slot:
          <select name="time_slot" required class="w-full border p-2 rounded">
            <option value="morning">Morning</option>
            <option value="afternoon">Afternoon</option>
            <option value="evening">Evening</option>
          </select>
        </label>

        <label class="block">
          Guests:
          <input type="number" name="number_of_people" min="1" value="1" required class="w-full border p-2 rounded">
        </label>

        <button type="submit" class="w-full bg-orange-500 text-white py-2 rounded">
          Confirm Booking
        </button>
      </form>


      <!-- Vendor Info -->
      <div class="mt-6">
        <h4 class="font-semibold">Vendor Information</h4>
        <button class="mt-2 w-full bg-gray-200 py-2 rounded">
          View Vendor’s Other Packages
        </button>
      </div>
    </aside>
  </section>

  <!-- Footer -->
  <footer class="bg-white text-center text-sm text-gray-500 py-4 mt-6">
    © <?= date('Y') ?> Travel Marketplace · All rights reserved
  </footer>

</body>

</html>