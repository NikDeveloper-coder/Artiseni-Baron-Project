<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vendor Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex min-h-screen">

<!-- Sidebar -->
<aside class="w-64 bg-blue-900 text-white h-screen p-6 space-y-4">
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
        <div class="bg-white shadow rounded p-4 text-center">
            Active Packages<br>
            <span class="text-xl font-bold"><?= count($packages ?? []) ?></span>
        </div>
        <div class="bg-white shadow rounded p-4 text-center">
            Total Bookings<br>
            <span class="text-xl font-bold"><?= count($bookings ?? []) ?></span>
        </div>
        <div class="bg-white shadow rounded p-4 text-center">
            Earnings<br>
            <span class="text-xl font-bold">RM <?= number_format(array_sum(array_column($bookings ?? [], 'total_price') ?? [0]), 2) ?></span>
        </div>
    </div>

    <!-- Add Package Form Toggle -->
    <section class="bg-white shadow rounded p-4 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">My Packages</h2>
            <button id="toggleForm" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">+ Add New Package</button>
        </div>

        <!-- Add Package Form (hidden by default) -->
        <div id="addPackageForm" class="hidden bg-gray-50 border p-4 rounded mb-6">
            <h3 class="text-lg font-bold mb-3">Add New Package</h3>
            <form action="<?= base_url('vendor/store') ?>" method="post" enctype="multipart/form-data" class="space-y-3">
                <input type="text" name="package_name" placeholder="Package Name" class="w-full border p-2 rounded" required>
                <textarea name="package_description" placeholder="Package Description" class="w-full border p-2 rounded" required></textarea>
                <input type="number" name="price_per_person" placeholder="Price Per Person (RM)" class="w-full border p-2 rounded" step="0.01" required>
                <input type="file" name="image_url" accept="image/*" class="w-full border p-2 rounded" required>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Submit Package</button>
            </form>
        </div>

        <!-- Packages Table -->
        <div class="overflow-x-auto">
            <table class="w-full table-auto border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border px-4 py-2">Package Name</th>
                        <th class="border px-4 py-2">Price</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($packages)): ?>
                        <?php foreach($packages as $package): ?>
                        <tr>
                            <td class="border px-4 py-2"><?= $package['package_name'] ?></td>
                            <td class="border px-4 py-2">RM <?= number_format($package['price_per_person'], 2) ?></td>
                            <td class="border px-4 py-2"><?= $package['status'] ?></td>
                            <td class="border px-4 py-2">
                                <a href="#" class="text-blue-600 hover:underline">Edit</a> |
                                <a href="#" class="text-red-600 hover:underline">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="border px-4 py-2 text-center">No packages yet</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Recent Bookings -->
    <section class="bg-white shadow rounded p-4">
        <h2 class="text-xl font-bold mb-4">Recent Bookings</h2>
        <div class="overflow-x-auto">
            <table class="w-full table-auto border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border px-4 py-2">Booking ID</th>
                        <th class="border px-4 py-2">Customer</th>
                        <th class="border px-4 py-2">Package</th>
                        <th class="border px-4 py-2">Total Price</th>
                        <th class="border px-4 py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($bookings)): ?>
                        <?php foreach($bookings as $booking): ?>
                        <tr>
                            <td class="border px-4 py-2"><?= $booking['booking_id'] ?></td>
                            <td class="border px-4 py-2"><?= $booking['customer_name'] ?></td>
                            <td class="border px-4 py-2"><?= $booking['package_name'] ?></td>
                            <td class="border px-4 py-2">RM <?= number_format($booking['total_price'],2) ?></td>
                            <td class="border px-4 py-2"><?= $booking['status'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="border px-4 py-2 text-center">No bookings yet</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<script>
    // Toggle Add Package Form
    const toggleBtn = document.getElementById('toggleForm');
    const addForm = document.getElementById('addPackageForm');

    toggleBtn.addEventListener('click', () => {
        addForm.classList.toggle('hidden');
        addForm.scrollIntoView({ behavior: 'smooth' });
    });
</script>

</body>
</html>
