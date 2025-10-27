<?= $this->extend('vendor/layout') ?>
<?= $this->section('content') ?>

<div class="flex flex-col gap-6">

  <!-- Page Header -->
  <div class="flex justify-between items-center">
    <h1 class="text-2xl font-bold text-gray-800">📊 Vendor Statistics</h1>
  </div>

  <!-- Summary Cards -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white shadow-md rounded-xl p-5 text-center">
      <h2 class="text-gray-500 font-semibold">Total Bookings</h2>
      <p class="text-3xl font-bold text-indigo-600"><?= $totalBookings ?? 0 ?></p>
    </div>
    <div class="bg-white shadow-md rounded-xl p-5 text-center">
      <h2 class="text-gray-500 font-semibold">Total Earnings</h2>
      <p class="text-3xl font-bold text-green-600">RM <?= number_format($totalEarnings ?? 0, 2) ?></p>
    </div>
    <div class="bg-white shadow-md rounded-xl p-5 text-center">
      <h2 class="text-gray-500 font-semibold">Total Commission</h2>
      <p class="text-3xl font-bold text-red-500">RM <?= number_format($totalCommission ?? 0, 2) ?></p>
    </div>
  </div>

  <!-- Charts Section -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Line Chart -->
    <div class="bg-white p-6 rounded-xl shadow-md">
      <h3 class="text-lg font-semibold mb-3 text-gray-700">Earnings Over Time</h3>
      <canvas id="earningsChart"></canvas>
    </div>

    <!-- Pie Chart -->
    <div class="bg-white p-6 rounded-xl shadow-md">
      <h3 class="text-lg font-semibold mb-3 text-gray-700">Bookings Distribution</h3>
      <canvas id="bookingsChart"></canvas>
    </div>
  </div>

  <!-- Table -->
  <div class="bg-white shadow-md rounded-xl p-6 mt-8 overflow-x-auto">
    <h3 class="text-lg font-semibold mb-3 text-gray-700">📋 Recent Bookings</h3>
    <table class="min-w-full border border-gray-200">
      <thead class="bg-indigo-600 text-white">
        <tr>
          <th class="py-2 px-4 text-left">#</th>
          <th class="py-2 px-4 text-left">Package</th>
          <th class="py-2 px-4 text-left">Customer</th>
          <th class="py-2 px-4 text-left">Date</th>
          <th class="py-2 px-4 text-left">Amount (RM)</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($bookings)): ?>
          <?php foreach ($bookings as $i => $b): ?>
            <tr class="border-b hover:bg-gray-50">
              <td class="py-2 px-4"><?= $i + 1 ?></td>
              <td class="py-2 px-4"><?= esc($b['package_name']) ?></td>
              <td class="py-2 px-4"><?= esc($b['customer_name']) ?></td>
              <td class="py-2 px-4"><?= esc($b['date']) ?></td>
              <td class="py-2 px-4"><?= number_format($b['amount'], 2) ?></td>
            </tr>
          <?php endforeach ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center py-3 text-gray-500">No bookings found</td></tr>
        <?php endif ?>
      </tbody>
    </table>
  </div>

</div>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx1 = document.getElementById('earningsChart');
const earningsChart = new Chart(ctx1, {
  type: 'line',
  data: {
    labels: <?= json_encode($labels ?? ['Jan','Feb','Mar']) ?>,
    datasets: [{
      label: 'Earnings (RM)',
      data: <?= json_encode($earningsData ?? [0,0,0]) ?>,
      borderColor: 'rgba(99, 102, 241, 1)',
      backgroundColor: 'rgba(99, 102, 241, 0.2)',
      tension: 0.4,
      fill: true,
    }]
  },
  options: { responsive: true, maintainAspectRatio: false }
});

const ctx2 = document.getElementById('bookingsChart');
const bookingsChart = new Chart(ctx2, {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($packageNames ?? ['Package A','Package B']) ?>,
    datasets: [{
      label: 'Bookings',
      data: <?= json_encode($bookingCounts ?? [5,10]) ?>,
      backgroundColor: ['#4f46e5','#22c55e','#f59e0b','#ef4444','#3b82f6'],
    }]
  },
  options: { responsive: true, maintainAspectRatio: false }
});
</script>

<?= $this->endSection() ?>
