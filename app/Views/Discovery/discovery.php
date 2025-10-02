<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Package Discovery</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">

    <!-- Header -->
    <header class="bg-white shadow p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">Travel Marketplace</h1>
        <input type="text" placeholder="Search packages..." class="border rounded px-3 py-1 w-1/2">
    </header>

    <!-- Filters -->
    <section class="bg-white p-4 shadow flex flex-wrap gap-2">
        <button class="px-3 py-1 bg-gray-200 rounded">Destination</button>
        <button class="px-3 py-1 bg-gray-200 rounded">Price</button>
        <button class="px-3 py-1 bg-gray-200 rounded">Vendor</button>
        <button class="px-3 py-1 bg-gray-200 rounded">Rating</button>
        <button class="px-3 py-1 bg-gray-200 rounded">Duration</button>
    </section>

    <!-- Package Grid -->
    <section class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($packages as $package): ?>
            <div class="bg-white rounded shadow p-4">
                <div class="bg-gray-300 h-32 mb-4 flex items-center justify-center rounded">
                    <?php if (!empty($package['image_url'])): ?>
                        <img src="<?= base_url('uploads/packages/' . esc($package['image_url'])) ?>"
                            alt="<?= esc($package['package_name']) ?>" class="h-full w-full object-cover rounded">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                </div>
                <h2 class="font-semibold"><?= esc($package['package_name']) ?></h2>
                <p class="text-sm text-gray-600">by <?= esc($package['vendor_name']) ?></p>
                <p class="font-bold mt-2">$<?= number_format($package['price_per_person'], 2) ?> / person</p>
                <a href="/packages/<?= $package['package_id'] ?>"
                    class="mt-3 block text-center bg-orange-500 text-white py-2 rounded">
                    View Details
                </a>
            </div>
        <?php endforeach; ?>
    </section>

</body>

</html>