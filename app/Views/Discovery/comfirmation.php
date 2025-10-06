<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking Confirmation</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

  <!-- Header -->
  <header class="bg-white shadow p-4 text-center">
    <h1 class="text-2xl font-bold text-green-600">✅ Booking Confirmed</h1>
    <p class="text-gray-600">Thank you for your booking!</p>
  </header>

  <!-- Confirmation Content -->
  <main class="max-w-2xl mx-auto bg-white shadow p-6 mt-6 rounded space-y-4">
    <h2 class="text-xl font-semibold border-b pb-2">Booking Receipt</h2>

    <div class="space-y-2 text-sm">
      <p><strong>📦 Package:</strong> <?= esc($package['package_name']) ?></p>
      <p><strong>👤 Customer Name:</strong> <?= esc($booking['full_name']) ?></p>
      <p><strong>📧 Email:</strong> <?= esc($booking['customer_email']) ?></p>
      <p><strong>📅 Date:</strong> <?= esc($booking['booking_date']) ?></p>
      <p><strong>💵 Price per person:</strong> RM<?= esc($package['price_per_person']) ?></p>
      <p><strong>💰 Total Price:</strong> 
        <span class="font-bold text-lg text-green-600">
          RM<?= esc($package['price_per_person'] * $booking['number_of_people']) ?>
        </span>
      </p>
    </div>

    <!-- Action Buttons -->
    <div class="pt-6 flex justify-between gap-3">
      <a href="/discovery" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
        ← Back to Packages
      </a>
      <button onclick="window.print()" 
              class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        🖨 Print Receipt
      </button>
      <a href="/payment/checkout/<?= esc($booking['booking_id']) ?>" 
         class="px-4 py-2 bg-orange-500 text-white rounded hover:bg-orange-600">
        💳 Pay Now
      </a>
    </div>
  </main>

  <!-- Footer -->
  <footer class="text-center text-sm text-gray-500 py-4 mt-6">
    © <?= date('Y') ?> Travel Marketplace · All rights reserved
  </footer>

</body>
</html>
