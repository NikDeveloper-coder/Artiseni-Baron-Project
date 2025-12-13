<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vendor Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    a {
      text-decoration: none !important; /* Remove underline from all links */
    }

    a:visited {
      text-decoration: none !important;
    }

    /* Add transition for collapsing */
    #sidebar {
      transition: width 0.3s ease-in-out;
    }
  </style>
</head>

<body class="bg-gray-100 flex">

  <!-- Sidebar -->
  <aside id="sidebar" class="w-64 bg-indigo-700 text-white h-screen flex flex-col fixed transition-all duration-300 overflow-hidden">

    <!-- Header -->
    <div class="p-4 flex justify-between items-center border-b border-indigo-500">
      <h1 id="sidebar-title" class="text-xl font-bold transition-all duration-300 overflow-hidden whitespace-nowrap">
        MangroveVendor
      </h1>
      <button id="toggleSidebar" class="text-white text-2xl hover:text-gray-300 focus:outline-none">
        ☰
      </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 space-y-3">

      <a href="<?= base_url('admin/dashboard') ?>"
         class="flex items-center space-x-2 p-2 rounded-lg transition-all duration-200
                hover:bg-indigo-600 hover:scale-[1.02]
                <?= (current_url() == base_url('admin/dashboard')) ? 'bg-indigo-800' : '' ?>">
        <span>🏠</span><span class="sidebar-text">Dashboard</span>
      </a>

      <a href="<?= base_url('admin/calendar') ?>"
         class="flex items-center space-x-2 p-2 rounded-lg transition-all duration-200
                hover:bg-indigo-600 hover:scale-[1.02]
                <?= (current_url() == base_url('admin/calendar')) ? 'bg-indigo-800' : '' ?>">
        <span>📅</span><span class="sidebar-text">Calendar</span>
      </a>

      <a href="<?= base_url('admin/statistic') ?>"
         class="flex items-center space-x-2 p-2 rounded-lg transition-all duration-200
                hover:bg-indigo-600 hover:scale-[1.02]
                <?= (current_url() == base_url('admin/statistic')) ? 'bg-indigo-800' : '' ?>">
        <span>📈</span><span class="sidebar-text">Statistic</span>
      </a>

      <a href="<?= base_url('logout') ?>"
         class="flex items-center space-x-2 mt-4 p-2 rounded-lg transition-all duration-200
                hover:bg-red-600 hover:scale-[1.02]">
        <span>🚪</span><span class="sidebar-text">Logout</span>
      </a>
    </nav>
  </aside>

  <!-- Main Content -->
  <main id="main-content" class="flex-1 ml-64 p-8 transition-all duration-300">
    <?= $this->renderSection('content') ?>
  </main>

  <script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const sidebarTitle = document.getElementById('sidebar-title');
    const sidebarTexts = document.querySelectorAll('.sidebar-text');
    const mainContent = document.getElementById('main-content');

    let collapsed = false;

    toggleBtn.addEventListener('click', () => {
      collapsed = !collapsed;

      if (collapsed) {
        sidebar.classList.remove('w-64');
        sidebar.classList.add('w-20');
        sidebarTitle.classList.add('hidden');
        sidebarTexts.forEach(el => el.classList.add('hidden'));
        mainContent.classList.remove('ml-64');
        mainContent.classList.add('ml-20');
      } else {
        sidebar.classList.add('w-64');
        sidebar.classList.remove('w-20');
        sidebarTitle.classList.remove('hidden');
        sidebarTexts.forEach(el => el.classList.remove('hidden'));
        mainContent.classList.add('ml-64');
        mainContent.classList.remove('ml-20');
      }
    });
  </script>

</body>
</html>
