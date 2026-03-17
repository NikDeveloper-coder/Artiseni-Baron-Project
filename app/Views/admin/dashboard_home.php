<?= $this->extend('admin/admin_dashboard') ?>
<?= $this->section('content') ?>

<!-- Page header -->
<div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3 mb-6">
  <div>
    <h1 class="text-2xl md:text-3xl font-bold">Dashboard</h1>
    <p class="opacity-70">Overview of packages, bookings, earnings, and commission.</p>
  </div>

  <div class="flex gap-2 flex-wrap">
    <button id="printPDF" class="btn btn-error">
      🖨️ Print PDF
    </button>
  </div>
</div>

<!-- KPI cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
  <div class="card bg-base-100 border border-base-300 shadow-sm">
    <div class="card-body">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm opacity-70">Total Package</div>
          <div class="text-3xl font-bold"><?= $totalPackages ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="card bg-base-100 border border-base-300 shadow-sm">
    <div class="card-body">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm opacity-70">Total Booking</div>
          <div class="text-3xl font-bold"><?= $totalBookings ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="card bg-base-100 border border-base-300 shadow-sm">
    <div class="card-body">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm opacity-70">Total Earnings</div>
          <div class="text-3xl font-bold">RM<?= $totalEarnings ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="card bg-base-100 border border-base-300 shadow-sm">
    <div class="card-body">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm opacity-70">Total Commission</div>
          <div class="text-3xl font-bold">RM<?= $totalCommission ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Filter Card -->
<div class="card bg-base-100 border border-base-300 shadow-sm mb-6">
  <div class="card-body">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
      <div>
        <h2 class="card-title">Filter Bookings</h2>
        <p class="text-sm opacity-70">Filter by time, custom date range, sorting, and package.</p>
      </div>

      <div class="flex gap-2">
        <button id="printPDF_2" class="btn btn-outline btn-error">🖨️ PDF</button>
      </div>
    </div>

    <form method="get" class="mt-4">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-3">

        <div class="md:col-span-2">
          <label class="label"><span class="label-text">Filter</span></label>
          <select name="filter" class="select select-bordered w-full">
            <option value="all" <?= ($filter == 'all') ? 'selected' : '' ?>>All Time</option>
            <option value="month" <?= ($filter == 'month') ? 'selected' : '' ?>>This Month</option>
            <option value="custom" <?= ($filter == 'custom') ? 'selected' : '' ?>>Custom Range</option>
          </select>
        </div>

        <div class="md:col-span-3">
          <label class="label"><span class="label-text">Start Date</span></label>
          <input id="startDate" name="start_date"
                 value="<?= esc($start_date) ?>"
                 class="input input-bordered w-full"
                 placeholder="Select start date">
        </div>

        <div class="md:col-span-3">
          <label class="label"><span class="label-text">End Date</span></label>
          <input id="endDate" name="end_date"
                 value="<?= esc($end_date) ?>"
                 class="input input-bordered w-full"
                 placeholder="Select end date">
        </div>

        <div class="md:col-span-2">
          <label class="label"><span class="label-text">Sort</span></label>
          <select name="sortDir" class="select select-bordered w-full">
            <option value="asc" <?= ($sortDir == 'asc') ? 'selected' : '' ?>>Date ↑</option>
            <option value="desc" <?= ($sortDir == 'desc') ? 'selected' : '' ?>>Date ↓</option>
          </select>
        </div>

        <div class="md:col-span-2">
          <label class="label"><span class="label-text">Package</span></label>
          <select name="filter_package" class="select select-bordered w-full">
            <option value="all">All Packages</option>
            <?php foreach ($list_package as $package): ?>
              <option value="<?= esc($package) ?>">
                <?= esc($package) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="md:col-span-12 flex justify-end">
          <button type="submit" class="btn btn-primary">
            Apply Filters
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Booking List -->
<div class="card bg-base-100 border border-base-300 shadow-sm" id="bookingTableSection">
  <div class="card-body">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
      <div>
        <h2 class="card-title">Booking List</h2>
        <p class="text-sm opacity-70">All booking records based on your filters.</p>
      </div>
    </div>

    <?php
      $totalAmount = 0;
      if (!empty($bookings)) {
        foreach ($bookings as $b) {
          $totalAmount += (float) $b['total'];
        }
      }
    ?>

    <div class="overflow-x-auto border border-base-300 rounded-xl">
      <table class="table table-zebra w-full" id="bookingTable">
        <thead>
          <tr>
            <th class="w-16">ID</th>
            <th>Customer Name</th>
            <th>Package</th>
            <th>Amount (RM)</th>
            <th>Status</th>
            <th>Date</th>
          </tr>
        </thead>

        <tbody>
          <?php if (!empty($bookings)): ?>
            <?php foreach ($bookings as $index => $b): ?>
              <tr>
                <td class="text-center font-medium"><?= $index + 1 ?></td>
                <td><?= esc($b['name']) ?></td>
                <td><?= esc($b['package']) ?></td>
                <td class="font-medium">RM <?= number_format($b['total'], 2) ?></td>
                <td>
                  <?php
                    $status = strtolower($b['status']);
                    $badge = match ($status) {
                      'paid' => 'badge-success',
                      'pending' => 'badge-warning',
                      'cancelled' => 'badge-error',
                      default => 'badge-ghost',
                    };
                  ?>
                  <span class="badge <?= $badge ?>"><?= ucfirst($b['status']) ?></span>
                </td>
                <td><?= date('F j, Y', strtotime($b['date'])) ?></td>
              </tr>
            <?php endforeach; ?>

            <!-- TOTAL ROW -->
            <tr class="font-semibold">
              <td colspan="3" class="text-right">Total Amount</td>
              <td>RM <?= number_format($totalAmount, 2) ?></td>
              <td colspan="2"></td>
            </tr>
          <?php else: ?>
            <tr>
              <td colspan="6">
                <div class="alert">
                  <span>No bookings found.</span>
                </div>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
      <div class="flex justify-center mt-4">
          <?= $pager->links('default','tailwind_full') ?>
      </div>
    </div>

  </div>
</div>


<!-- Flatpickr (Calendar Picker) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<!-- jsPDF + autoTable -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.1/jspdf.plugin.autotable.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
  // Flatpickr
  flatpickr("#startDate", {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "F j, Y",
    allowInput: true
  });

  flatpickr("#endDate", {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "F j, Y",
    allowInput: true
  });

  // Reuse same PDF handler for both buttons
  function printPdf() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    doc.text("Booking Report", 14, 15);
    doc.autoTable({
      html: "#bookingTable",
      startY: 25,
      theme: "striped",
      styles: { fontSize: 10 }
    });

    const date = new Date().toISOString().split('T')[0];
    doc.save(`booking_report_${date}.pdf`);
  }

  const btn1 = document.getElementById("printPDF");
  const btn2 = document.getElementById("printPDF_2");
  if (btn1) btn1.addEventListener("click", printPdf);
  if (btn2) btn2.addEventListener("click", printPdf);
});
</script>

<?= $this->endSection() ?>
