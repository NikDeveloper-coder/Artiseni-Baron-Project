<?= $this->extend('vendor/vendor_dashboard') ?>
<?= $this->section('content') ?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white shadow rounded-xl p-6 text-center">
        <h2 class="text-xl font-bold mb-2">Total Package</h2>
        <p class="text-3xl font-semibold"><?= $totalPackages ?></p>
    </div>

    <div class="bg-white shadow rounded-xl p-6 text-center">
        <h2 class="text-xl font-bold mb-2">Total Booking</h2>
        <p class="text-3xl font-semibold"><?= $totalBookings ?></p>
    </div>

    <div class="bg-white shadow rounded-xl p-6 text-center">
        <h2 class="text-xl font-bold mb-2">Total Earnings</h2>
        <p class="text-3xl font-semibold">RM<?= $totalEarnings ?></p>
    </div>
    <div class="bg-white shadow rounded-xl p-6 text-center">
        <h2 class="text-xl font-bold mb-2">Total Commission</h2>
        <p class="text-3xl font-semibold">RM<?= $totalCommission ?></p>
    </div>
</div>

<!-- Filter + Date Picker -->
<div class="bg-white p-6 rounded shadow mb-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Filter Bookings</h2>
        <!-- ✅ PDF Button -->
        <button id="printPDF"
            class="bg-red-600 text-white px-5 py-2 rounded-lg hover:bg-red-700 transition">
            🖨️ Print PDF
        </button>
    </div>

    <form method="get" class="flex flex-wrap gap-3 items-center bg-gray-50 p-3 rounded-lg border border-gray-200">
        <select name="filter" class="p-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
            <option value="all" <?= ($filter == 'all') ? 'selected' : '' ?>>All Time</option>
            <option value="month" <?= ($filter == 'month') ? 'selected' : '' ?>>This Month</option>
            <option value="custom" <?= ($filter == 'custom') ? 'selected' : '' ?>>Custom Range</option>
        </select>

        <div class="flex items-center gap-2">
            <label class="text-sm text-gray-600">Start:</label>
            <input id="startDate" name="start_date"
                value="<?= esc($start_date) ?>"
                class="p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 w-44"
                placeholder="Select start date">
        </div>

        <div class="flex items-center gap-2">
            <label class="text-sm text-gray-600">End:</label>
            <input id="endDate" name="end_date"
                value="<?= esc($end_date) ?>"
                class="p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 w-44"
                placeholder="Select end date">
        </div>

        <select name="sortDir" class="p-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
            <option value="asc" <?= ($sortDir == 'asc') ? 'selected' : '' ?>>Date ↑</option>
            <option value="desc" <?= ($sortDir == 'desc') ? 'selected' : '' ?>>Date ↓</option>
        </select>

        <select name="filter_package" class="p-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
            <option value="all">All Packages</option>
            <?php foreach ($list_package as $package): ?>
                <option value="<?= esc($package) ?>">
                    <?= esc($package) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit"
            class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
            Apply
        </button>
    </form>
</div>

<!-- Booking List -->
<div class="bg-white p-6 rounded shadow" id="bookingTableSection">

    <h2 class="text-xl font-bold mb-4">Booking List</h2>

    <?php
    $totalAmount = 0;
    if (!empty($bookings)) {
        foreach ($bookings as $b) {
            $totalAmount += (float) $b['total'];
        }
    }
    ?>

    <table class="min-w-full bg-white border border-gray-300 rounded-lg overflow-hidden" id="bookingTable">
        <thead>
            <tr class="bg-gray-200 text-gray-700">
                <th class="px-4 py-2 border">ID</th>
                <th class="px-4 py-2 border">Customer Name</th>
                <th class="px-4 py-2 border">Package</th>
                <th class="px-4 py-2 border">Amount (RM)</th>
                <th class="px-4 py-2 border">Status</th>
                <th class="px-4 py-2 border">Date</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($bookings)): ?>
                <?php foreach ($bookings as $index => $b): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border text-center">
                            <?= $index + 1 ?>
                        </td>
                        <td class="px-4 py-2 border">
                            <?= esc($b['name']) ?>
                        </td>
                        <td class="px-4 py-2 border">
                            <?= esc($b['package']) ?>
                        </td>
                        <td class="px-4 py-2 border">
                            RM <?= number_format($b['total'], 2) ?>
                        </td>
                        <td class="px-4 py-2 border">
                            <span class="px-2 py-1 rounded text-white text-sm
                                <?= match (strtolower($b['status'])) {
                                    'paid' => 'bg-green-600',
                                    'pending' => 'bg-yellow-500',
                                    'cancelled' => 'bg-red-500',
                                    default => 'bg-gray-500'
                                } ?>">
                                <?= ucfirst($b['status']) ?>
                            </span>
                        </td>
                        <td class="px-4 py-2 border">
                            <?= date('F j, Y', strtotime($b['date'])) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <!-- TOTAL ROW -->
                <tr class="bg-gray-100 font-semibold">
                    <td colspan="3" class="px-4 py-3 border text-right">
                        Total Amount
                    </td>
                    <td class="px-4 py-3 border">
                        RM <?= number_format($totalAmount, 2) ?>
                    </td>
                    <td colspan="2" class="px-4 py-3 border"></td>
                </tr>

            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center p-4 text-gray-500">
                        No bookings found
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>


<!-- Flatpickr (Calendar Picker) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<!-- ✅ jsPDF + autoTable -->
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

    // ✅ Print PDF Function
    document.getElementById("printPDF").addEventListener("click", function() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        doc.text("Booking Report", 14, 15);
        doc.autoTable({
            html: "#bookingTable",
            startY: 25,
            theme: "striped",
            headStyles: { fillColor: [66, 133, 244] },
            styles: { fontSize: 10 }
        });

        const date = new Date().toISOString().split('T')[0];
        doc.save(`booking_report_${date}.pdf`);
    });
});
</script>

<?= $this->endSection() ?>
