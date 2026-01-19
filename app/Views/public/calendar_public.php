<head>
  <title>Calendar Booking</title>
  <link rel="icon" href="<?= base_url('assets/images/png/Logo CCB/CCB Color.png') ?>">

</head>


<div class="container mt-4">
    <h2 class="mb-3 text-2xl font-bold">📅 Booking Calendar</h2>
    <div id="calendar"></div>
</div>

<!-- Bootstrap Modal -->
<div class="modal fade" id="groupModal" tabindex="-1" aria-labelledby="groupModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content rounded-lg shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="groupModalLabel">Bookings</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>Package:</strong> <span id="modalPackageName"></span></p>
        <p><strong>Date:</strong> <span id="modalDate"></span></p>
        <table class="table table-striped mt-3">
          <thead>
            <tr>
              <th>Name</th>
              <th>Phone</th>
              <th>Email</th>
            </tr>
          </thead>
          <tbody id="modalBookingsBody">
            <!-- Rows injected here -->
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<!-- Bootstrap CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        events: '<?= site_url('public-calendar-view/bookings') ?>',
        eventClick: function(info) {
            const props = info.event.extendedProps;

            document.getElementById('modalPackageName').textContent = props.package;
            document.getElementById('modalDate').textContent = props.date;

            const tbody = document.getElementById('modalBookingsBody');
            tbody.innerHTML = '';

            if (props.bookings.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">No bookings found.</td></tr>';
            } else {
                props.bookings.forEach(b => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${b.name}</td>
                        <td>${b.phone || '-'}</td>
                        <td>${b.email || '-'}</td>
                    `;
                    tbody.appendChild(row);
                });
            }

            const modal = new bootstrap.Modal(document.getElementById('groupModal'));
            modal.show();
        }
    });

    calendar.render();
});
</script>

<style>
#calendar {
    max-width: 100%;
    margin: 0 auto;
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}
.fc .fc-toolbar-title {
    font-weight: 600;
    color: #1e293b;
}
</style>

