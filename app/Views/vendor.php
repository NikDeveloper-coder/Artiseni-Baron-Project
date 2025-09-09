<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
  body { font-family: 'Inter', sans-serif; }
  canvas { max-width: 100% !important; height: auto !important; }
</style>
</head>
<body class="bg-yellow-400 min-h-screen flex">

<!-- Sidebar -->
<aside class="w-64 bg-white shadow-md p-6 hidden md:flex flex-col">
  <h1 class="text-2xl font-bold mb-8">AdminHub</h1>
  <nav class="flex flex-col space-y-3">
    <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Dashboard</a>
    <a href="#" class="px-4 py-2 rounded hover:bg-gray-200">Settings</a>
    <a href="#" class="px-4 py-2 rounded hover:bg-gray-200">Logout</a>
  </nav>
</aside>

<!-- Main Content -->
<main class="flex-1 p-8">

  <!-- Header -->
  <div class="mb-8">
    <h1 class="text-3xl font-bold mb-2">Admin Dashboard</h1>
    <p class="text-gray-700">Manage package approvals and track revenue performance</p>
  </div>

  <!-- Stats Cards -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-4 rounded shadow">
      <p class="text-sm text-gray-500">Total Revenue</p>
      <h3 class="text-2xl font-bold">$328,000</h3>
      <p class="text-xs text-green-500 mt-1">+12% from last month</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
      <p class="text-sm text-gray-500">Total Packages</p>
      <h3 class="text-2xl font-bold">906</h3>
      <p class="text-xs text-green-500 mt-1">+8% from last month</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
      <p class="text-sm text-gray-500">Pending Approvals</p>
      <h3 class="text-2xl font-bold">4</h3>
      <p class="text-xs text-yellow-500 mt-1">Requires attention</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
      <p class="text-sm text-gray-500">Active Vendors</p>
      <h3 class="text-2xl font-bold">24</h3>
      <p class="text-xs text-green-500 mt-1">+3 new this month</p>
    </div>
  </div>

  <!-- Charts -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white p-4 rounded shadow">
      <h4 class="font-bold mb-2">Revenue Trend</h4>
      <p class="text-gray-500 text-sm mb-4">Monthly revenue over the last 6 months</p>
      <div class="h-64">
        <canvas id="revenueChart"></canvas>
      </div>
    </div>
    <div class="bg-white p-4 rounded shadow">
      <h4 class="font-bold mb-2">Package Volume</h4>
      <p class="text-gray-500 text-sm mb-4">Number of packages processed monthly</p>
      <div class="h-64">
        <canvas id="packageChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Pending Package Approvals -->
  <div class="bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-2">Pending Package Approvals</h2>
    <p class="text-gray-500 mb-4">Review and approve packages submitted by vendors</p>

    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200" id="packageTable">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Package ID</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Vendor</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Value</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
          </tr>
        </thead>
        <tbody id="packageBody" class="divide-y divide-gray-200"></tbody>
      </table>
      <div id="emptyMessage" class="text-center py-8 text-gray-400 hidden">
        No pending packages to review
      </div>
    </div>
  </div>

</main>

<script>
// Sample package data
const packages = [
  {id: 'PKG001', vendor: 'TechCorp Solutions', description: 'Premium Software Package', category: 'Software', value: 12500, requestDate: '2024-01-15'},
  {id: 'PKG002', vendor: 'Global Logistics Inc', description: 'Shipping & Handling Services', category: 'Logistics', value: 8900, requestDate: '2024-01-14'},
  {id: 'PKG003', vendor: 'DataFlow Systems', description: 'Analytics Dashboard License', category: 'Analytics', value: 15600, requestDate: '2024-01-13'},
  {id: 'PKG004', vendor: 'CloudSync Technologies', description: 'Cloud Storage Solution', category: 'Infrastructure', value: 9800, requestDate: '2024-01-12'}
];

const packageBody = document.getElementById('packageBody');
const emptyMessage = document.getElementById('emptyMessage');

function renderTable() {
  packageBody.innerHTML = '';
  if(packages.length === 0){
    emptyMessage.classList.remove('hidden');
  } else {
    emptyMessage.classList.add('hidden');
    packages.forEach((pkg, index) => {
      const row = document.createElement('tr');
      row.classList.add('hover:bg-gray-50');
      row.innerHTML = `
        <td class="px-4 py-2 font-medium">${pkg.id}</td>
        <td class="px-4 py-2">${pkg.vendor}</td>
        <td class="px-4 py-2">${pkg.description}</td>
        <td class="px-4 py-2"><span class="px-2 py-1 rounded-full bg-gray-200 text-gray-700 text-xs">${pkg.category}</span></td>
        <td class="px-4 py-2 font-semibold">$${pkg.value.toLocaleString()}</td>
        <td class="px-4 py-2">${pkg.requestDate}</td>
        <td class="px-4 py-2 space-x-2">
          <button class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600" onclick="approvePackage(${index})">Approve</button>
          <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600" onclick="rejectPackage(${index})">Reject</button>
        </td>
      `;
      packageBody.appendChild(row);
    });
  }
}

function approvePackage(index) {
  alert(`Approved ${packages[index].id}`);
  packages.splice(index, 1);
  renderTable();
}

function rejectPackage(index) {
  alert(`Rejected ${packages[index].id}`);
  packages.splice(index, 1);
  renderTable();
}

// Initial render
renderTable();

// Charts
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
  type: 'line',
  data: {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
    datasets: [{
      label: 'Revenue ($)',
      data: [32000, 45000, 38000, 50000, 48000, 52000],
      borderColor: 'rgba(37, 99, 235, 1)',
      backgroundColor: 'rgba(37, 99, 235, 0.2)',
      fill: true,
      tension: 0.4,
      pointRadius: 4,
      pointBackgroundColor: 'rgba(37, 99, 235, 1)'
    }]
  },
  options: { responsive:true, maintainAspectRatio:false }
});

const packageCtx = document.getElementById('packageChart').getContext('2d');
new Chart(packageCtx, {
  type: 'bar',
  data: {
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
    datasets: [{
      label: 'Packages',
      data: [80, 95, 70, 100, 90, 110],
      backgroundColor: 'rgba(37, 99, 235, 0.6)',
      borderColor: 'rgba(37, 99, 235, 1)',
      borderWidth: 1
    }]
  },
  options: { responsive:true, maintainAspectRatio:false }
});
</script>

</body>
</html>
