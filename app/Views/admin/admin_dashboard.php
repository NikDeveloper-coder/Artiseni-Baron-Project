<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cuti Cuti Baron • Admin</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">

  <!-- daisyUI -->
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet" type="text/css" />
</head>

<body class="min-h-screen bg-base-200">

  <!-- Drawer wrapper -->
  <div class="drawer">
    <!-- Drawer toggle (mobile) -->
    <input id="app-drawer" type="checkbox" class="drawer-toggle" />

    <!-- Main content -->
    <div class="drawer-content flex flex-col">

      <!-- Topbar -->
      <!-- Topbar -->
      <div class="navbar bg-base-100 border-b border-base-300 sticky top-0 z-30">

        <!-- Sidebar toggle -->
        <div class="flex-none">
          <label for="app-drawer" class="btn btn-ghost btn-square">
            <!-- Hamburger / close icon -->
            <svg xmlns="http://www.w3.org/2000/svg"
              class="h-6 w-6"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor">
              <path stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </label>
        </div>

        <div class="flex-1 gap-3">
          <div class="hidden sm:flex items-center gap-2">
            <div>
              <span class="text-lg -mt-0.5">Admin Dashboard</span>
            </div>
          </div>
        </div>

        <div class="flex-none gap-2">

          <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost">
              <div class="avatar placeholder">
              </div>
              <span class="hidden md:inline font-medium">Admin</span>
            </div>
            <ul tabindex="0" class="dropdown-content menu p-2 shadow bg-base-100 rounded-box w-52 border border-base-300">
              <li><a>Profile</a></li>
              <li><a>Settings</a></li>
              <li><a class="text-error">Logout</a></li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Page content area -->
      <main class="flex-1 overflow-y-auto p-4 md:p-6">
        <?= $this->renderSection('content') ?>
      </main>
    </div>

    <!-- Sidebar -->
    <div class="drawer-side z-40">
      <label for="app-drawer" class="drawer-overlay"></label>

      <aside class="w-80 min-h-full bg-base-100 border-r border-base-300">
        <div class="p-4 border-b border-base-300">
          <div class="flex items-center gap-3">
            <div>
              <span class="text-lg">Admin Dashboard</span>
            </div>
          </div>
        </div>

        <div class="p-4">
          <div class="text-xs font-semibold opacity-70 mb-2">MAIN</div>
          <ul class="menu bg-base-100 rounded-box">
            <li><a href="<?= base_url('admin/dashboard') ?>">Dashboard</span></a></li>
            <li><a href="<?= base_url('admin/calendar') ?>">Calendar</a></li>
            <li><a href="<?= base_url('admin/manage_package') ?>">Manage Package</a></li>
          </ul>


          <div class="divider"></div>
          <div class="text-xs font-semibold opacity-70 mb-2">CONTENT MANAGEMENT</div>
          <ul class="menu bg-base-100 rounded-box">
            <li><a href="<?= base_url('admin/navbar') ?>">Header</a></li>
            <li><a href="<?= base_url('admin/description') ?>">Description</a></li>
            <li><a href="<?= base_url('admin/card') ?>">Card</a></li>
            <li><a href="<?= base_url('admin/carousel') ?>">Carousel</a></li>
            <li><a href="<?= base_url('admin/media') ?>">Social Media</a></li>


          </ul>

          <div class="divider"></div>

          <div class="text-xs font-semibold opacity-70 mb-2"> VENDOR MANAGEMENT</div"></div>
          <ul class="menu bg-base-100 rounded-box">
            <li><a href="<?= base_url('admin/vendor_register') ?>">Registration Vendor</a></li>
          </ul>
          <div class="divider"></div>


          <div class="text-xs font-semibold opacity-70 mb-2">SETTINGS</div>
          <ul class="menu bg-base-100 rounded-box">
            <li><a class="text-error" href="<?= base_url('admin/logout') ?>">Logout</a></li>
          </ul>
        </div>
      </aside>
    </div>
  </div>

  <script src="<?= base_url('assets/js/admin js/script.js') ?>"></script>
</body>

</html>