<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex"> <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white min-h-screen p-4 space-y-4">
        <h2 class="text-2xl font-bold mb-6">Admin Panel</h2>
        <nav class="space-y-2"> <a href="<?= site_url('/admin/dashboard') ?>"
                class="block p-2 rounded hover:bg-gray-700">Dashboard</a> <a href="<?= site_url('/admin/vendors') ?>"
                class="block p-2 rounded hover:bg-gray-700">Manage Vendors</a> <a
                href="<?= site_url('/admin/packages') ?>" class="block p-2 rounded hover:bg-gray-700">Manage
                Packages</a> </nav>
    </aside> <!-- Main Content -->
    <main class="flex-1 p-6">
        <h1 class="text-3xl font-bold mb-6"><?= $title ?? 'Dashboard' ?></h1> <!-- Flash message -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4"> <?= session()->getFlashdata('success') ?> </div>
        <?php endif; ?> <!-- Main Section --> <?= $this->renderSection('content') ?>
    </main>
</body>

</html>