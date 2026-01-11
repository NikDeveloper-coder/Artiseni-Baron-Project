<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cuti Cuti Baron</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">

</head>

<body class="h-screen overflow-hidden">

<!-- App Layout -->
<div class="flex h-full">

    <!-- Sidebar -->
    <aside id="sidebar"
        class="w-64 h-full bg-gray-900 text-gray-400 flex flex-col
               transition-all duration-300 overflow-hidden">

        <!-- Top / Logo -->
        <div class="p-4 text-white font-bold border-b border-gray-700">
            Vendor Portal
        </div>

        <!-- Menu -->
        <nav class="flex-1 overflow-y-auto p-2 space-y-1">
            <a href="<?= base_url('vendor/dashboard') ?>" class="block px-3 py-2 rounded hover:bg-gray-700 text-white">Dashboard</a>
            <a href="<?= base_url('vendor/calendar') ?>" class="block px-3 py-2 rounded hover:bg-gray-700 text-white">Calendar</a>
            <a href="<?= base_url('vendor/add_product') ?>" class="block px-3 py-2 rounded hover:bg-gray-700 text-white">Add Product</a>
            <a href="<?= base_url('vendor/manage_products') ?>" class="block px-3 py-2 rounded hover:bg-gray-700 text-white">Manage Products</a>
            <a href="<?= base_url('vendor/logout') ?>" class="block px-3 py-2 rounded hover:bg-gray-700 text-white">Logout</a>

        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">

        <!-- Top Bar -->
        <header class="h-12 bg-white border-b flex items-center px-4">
            <button onclick="toggleSidebar()"
                class="px-3 py-1 bg-gray-800 text-white rounded hover:bg-gray-700">
                ☰
            </button>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-3 bg-gray-100">
            <?= $this->renderSection('content') ?>
        </main>
    </div>

</div>

  <script src="<?= base_url('assets/js/admin js/script.js') ?>"></script>


</body>
</html>
