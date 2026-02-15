<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cuti Cuti Baron • Admin</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet" />
</head>

<body class="min-h-screen bg-base-200">

<div class="drawer">
  <input id="app-drawer" type="checkbox" class="drawer-toggle" />

  <!-- MAIN CONTENT -->
  <div class="drawer-content flex flex-col">

    <!-- TOPBAR -->
    <div class="navbar bg-base-100 border-b border-base-300 sticky top-0 z-30">
      <div class="flex-none">
        <label for="app-drawer" class="btn btn-ghost btn-square">
          <svg xmlns="http://www.w3.org/2000/svg"
            class="h-6 w-6"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </label>
      </div>

      <div class="flex-1">
        <span class="text-lg">Admin Dashboard</span>
      </div>

      <div class="flex-none">
        <div class="dropdown dropdown-end">
          <div tabindex="0" role="button" class="btn btn-ghost">
            <span class="hidden md:inline font-medium">Admin</span>
          </div>
          <ul tabindex="0" class="dropdown-content menu p-2 shadow bg-base-100 rounded-box w-52 border">
            <li><a>Profile</a></li>
            <li><a>Settings</a></li>
            <li><a class="text-error" href="<?= base_url('admin/logout') ?>">Logout</a></li>
          </ul>
        </div>
      </div>
    </div>

    <main class="flex-1 overflow-y-auto p-4 md:p-6">
      <?= $this->renderSection('content') ?>
    </main>

  </div>

  <!-- SIDEBAR -->
  <div class="drawer-side z-40">
    <label for="app-drawer" class="drawer-overlay"></label>

    <aside class="w-80 min-h-full bg-base-100 border-r border-base-300">

      <div class="p-4 border-b border-base-300">
        <span class="text-lg">Admin Dashboard</span>
      </div>

      <div class="p-4">

        <!-- MAIN -->
        <div class="text-xs font-semibold opacity-70 mb-2">MAIN</div>
        <ul class="menu rounded-box">
          <li><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
          <li><a href="<?= base_url('admin/calendar') ?>">Calendar</a></li>
          <li><a href="<?= base_url('admin/manage_package') ?>">Manage Package</a></li>
        </ul>

        <div class="divider"></div>

        <!-- CONTENT MANAGEMENT -->
        <div class="text-xs font-semibold opacity-70 mb-2">CONTENT MANAGEMENT</div>

        <!-- HOME PAGE -->
        <div class="collapse collapse-arrow rounded-box">
          <input type="checkbox" />
          <div class="collapse-title">
            Home Page
          </div>
          <div class="collapse-content p-0">
            <ul class="menu rounded-box">
              <li><a href="<?= base_url('admin/home/header') ?>">Header</a></li>
              <li><a href="<?= base_url('admin/home/description') ?>">Description</a></li>
              <li><a href="<?= base_url('admin/home/card') ?>">Card</a></li>
              <li><a href="<?= base_url('admin/home/carousel') ?>">Carousel</a></li>
              <li><a href="<?= base_url('admin/home/media') ?>">Social Media</a></li>
            </ul>
          </div>
        </div>

        <!-- ABOUT PAGE -->
        <div class="collapse collapse-arrow rounded-box mb-2">
          <input type="checkbox" />
          <div class="collapse-title font-medium">
            About Page
          </div>
          <div class="collapse-content p-0">
            <ul class="menu">
              <li><a href="<?= base_url('admin/about/hero') ?>">Hero Section</a></li>
              <li><a href="<?= base_url('admin/about/story') ?>">Story</a></li>
              <li><a href="<?= base_url('admin/about/team') ?>">Team</a></li>
              <li><a href="<?= base_url('admin/about/gallery') ?>">Gallery</a></li>
            </ul>
          </div>
        </div>


        <div class="divider"></div>

        <!-- VENDOR MANAGEMENT -->
        <div class="text-xs font-semibold opacity-70 mb-2">VENDOR MANAGEMENT</div>
        <ul class="menu rounded-box">
          <li><a href="<?= base_url('admin/vendor_register') ?>">Registration Vendor</a></li>
          <li><a href="<?= base_url('admin/vendor_manage') ?>">Vendor management</a></li>
        </ul>

        <div class="divider"></div>

        <!-- SETTINGS -->
        <div class="text-xs font-semibold opacity-70 mb-2">SETTINGS</div>
        <ul class="menu rounded-box">
          <li><a class="text-error" href="<?= base_url('admin/logout') ?>">Logout</a></li>
        </ul>

      </div>
    </aside>
  </div>

</div>

</body>
</html>
