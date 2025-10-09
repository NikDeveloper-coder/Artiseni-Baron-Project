<?= $this->extend('admin/admin_dashboard') ?>
<?= $this->section('content') ?>

<?php
// Calculate totals
$totalBookings = 0;
$totalEarnings = 0;
$totalCommission = 0;

if (!empty($packages)) {
    foreach ($packages as $p) {
        $commission = $p['earnings'] * 0.1;
        $totalBookings += $p['total_bookings'];
        $totalEarnings += $p['earnings'];
        $totalCommission += $commission;
    }
}
?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white shadow rounded p-6 text-center">
        <h2 class="text-xl font-bold mb-2">Total Vendors</h2>
        <p class="text-3xl font-semibold"><?= $totalVendors ?></p>
    </div>

    <div class="bg-white shadow rounded p-6 text-center">
        <h2 class="text-xl font-bold mb-2">Total Packages</h2>
        <p class="text-3xl font-semibold"><?= $totalPackages ?></p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white shadow rounded p-6 text-center">
        <h2 class="text-xl font-bold mb-2">Total Earnings</h2>
        <p class="text-3xl font-semibold">RM <?= number_format($totalEarnings, 2) ?></p>
    </div>

    <div class="bg-white shadow rounded p-6 text-center">
        <h2 class="text-xl font-bold mb-2">Total Commission</h2>
        <p class="text-3xl font-semibold">RM <?= number_format($totalCommission, 2) ?></p>
    </div>
</div>

<!-- Earnings Table -->
<div class="bg-white p-4 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Package Earnings</h2>

    <!-- Filter -->
    <form method="get" class="mb-4 flex flex-wrap gap-2 items-center">
        <select name="filter" class="p-2 border rounded">
            <option value="all" <?= (service('request')->getGet('filter') == 'all') ? 'selected' : '' ?>>All Time</option>
            <option value="month" <?= (service('request')->getGet('filter') == 'month') ? 'selected' : '' ?>>This Month</option>
            <option value="custom" <?= (service('request')->getGet('filter') == 'custom') ? 'selected' : '' ?>>Custom Range</option>
        </select>

        Start Date<input type="date" name="start_date" value="<?= esc(service('request')->getGet('start_date')) ?>" class="p-2 border rounded">
        End Date<input type="date" name="end_date" value="<?= esc(service('request')->getGet('end_date')) ?>" class="p-2 border rounded">

        <select name="sort" class="p-2 border rounded">
            <option value="asc" <?= (service('request')->getGet('sort') == 'asc') ? 'selected' : '' ?>>Earnings ↑</option>
            <option value="desc" <?= (service('request')->getGet('sort') == 'desc') ? 'selected' : '' ?>>Earnings ↓</option>
        </select>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Apply</button>
    </form>

    <table class="min-w-full bg-white border border-gray-300 rounded">
        <thead>
            <tr class="bg-gray-200">
                <th class="px-4 py-2 border">Package Name</th>
                <th class="px-4 py-2 border">Bookings</th>
                <th class="px-4 py-2 border">Earnings (RM)</th>
                <th class="px-4 py-2 border">Commission (10%)</th>
                <th class="px-4 py-2 border">Date Range</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($packages)): ?>
                <?php foreach ($packages as $package): ?>
                    <?php $commission = $package['earnings'] * 0.1; ?>
                    <tr class="hover:bg-gray-100">
                        <td class="px-4 py-2 border"><?= esc($package['package']) ?></td>
                        <td class="px-4 py-2 border"><?= $package['total_bookings'] ?></td>
                        <td class="px-4 py-2 border"><?= number_format($package['earnings'], 2) ?></td>
                        <td class="px-4 py-2 border"><?= number_format($commission, 2) ?></td>
                        <td class="px-4 py-2 border"><?= $package['start_date'] ?> → <?= $package['end_date'] ?></td>
                    </tr>
                <?php endforeach; ?>

                <!-- Total Row -->
                <tr class="bg-gray-100 font-bold">
                    <td class="px-4 py-2 border text-right">TOTAL</td>
                    <td class="px-4 py-2 border"><?= $totalBookings ?></td>
                    <td class="px-4 py-2 border"><?= number_format($totalEarnings, 2) ?></td>
                    <td class="px-4 py-2 border"><?= number_format($totalCommission, 2) ?></td>
                    <td class="px-4 py-2 border">—</td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center p-4 text-gray-500">No records found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="<?= site_url('admin/report') ?>" target="_blank" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        Print PDF Report
    </a>
</div>

<?= $this->endSection() ?>
