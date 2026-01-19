<?= $this->extend('vendor/vendor_dashboard') ?>
<?= $this->section('content') ?>

<div class="space-y-4">
  <h2 class="text-2xl font-bold">📅 Booking Calendar</h2>
  <div id="calendar" class="bg-white rounded-xl shadow p-4"></div>
</div>

<!-- Tailwind Modal -->
<div id="bookingModal"
  class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
  <div class="bg-white rounded-xl shadow-lg w-full max-w-3xl mx-4 overflow-hidden">

    <!-- Modal Header -->
    <div class="flex justify-between items-center px-6 py-4 border-b">
      <h3 class="text-lg font-semibold">Bookings</h3>
      <button id="closeModal" class="text-gray-500 hover:text-gray-800 text-xl">&times;</button>
    </div>

    <!-- Modal Body -->
    <div class="p-6 space-y-3">
      <p><strong>Package:</strong> <span id="modalPackageName"></span></p>
      <p><strong>Date:</strong> <span id="modalDate"></span></p>

      <div class="overflow-x-auto mt-4">
        <table class="min-w-full text-sm border">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-3 py-2 text-left border">Name</th>
              <th class="px-3 py-2 text-left border">Phone</th>
              <th class="px-3 py-2 text-left border">Email</th>
            </tr>
          </thead>
          <tbody id="modalBookingsBody"></tbody>
        </table>
      </div>
    </div>

    <!-- Modal Footer -->
    <div class="px-6 py-4 border-t text-right">
      <button id="closeModalBtn"
        class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
        Close
      </button>
    </div>

  </div>
</div>

<!-- FullCalendar -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const modal = document.getElementById('bookingModal');

    const openModal = () => {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    };

    const closeModal = () => {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    };

    document.getElementById('closeModal').onclick = closeModal;
    document.getElementById('closeModalBtn').onclick = closeModal;

    // Click outside (backdrop) to close
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });

    // ESC to close
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeModal();
    });

    const calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      height: 'auto',
      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,listWeek'
      },
      events: '<?= site_url('public-calendar/bookings') ?>',

      eventClick(info) {
        const p = info.event.extendedProps;

        document.getElementById('modalPackageName').textContent = p.package ?? '-';
        document.getElementById('modalDate').textContent = p.date ?? '-';

        const tbody = document.getElementById('modalBookingsBody');
        tbody.innerHTML = '';

        if (!p.bookings || p.bookings.length === 0) {
          tbody.innerHTML = `
          <tr>
            <td colspan="3" class="text-center py-4 text-gray-500">
              No bookings found
            </td>
          </tr>`;
        } else {
          p.bookings.forEach(b => {
            // safer than insertAdjacentHTML (prevents HTML injection)
            const tr = document.createElement('tr');

            const td1 = document.createElement('td');
            td1.className = 'border px-3 py-2';
            td1.textContent = b.name ?? '-';

            const td2 = document.createElement('td');
            td2.className = 'border px-3 py-2';
            td2.textContent = b.phone ?? '-';

            const td3 = document.createElement('td');
            td3.className = 'border px-3 py-2';
            td3.textContent = b.email ?? '-';

            tr.append(td1, td2, td3);
            tbody.appendChild(tr);
          });
        }

        openModal();
      }
    });

    calendar.render();

    document.getElementById('toggleSidebar')?.addEventListener('click', () => {
      setTimeout(() => calendar.updateSize(), 310);
    });
  });
</script>

<?= $this->endSection() ?>