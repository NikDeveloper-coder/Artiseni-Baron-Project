<?= $this->extend('admin/admin_dashboard') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2 class="mb-3 text-2xl font-bold">📅 Booking Calendar</h2>
    <div id="calendar"></div>
</div>

<!-- ✅ Bootstrap Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content rounded-lg shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="eventModalLabel">Booking Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>📦 Package:</strong> <span id="eventTitle"></span></p>
        <p><strong>🗓️ Date:</strong> <span id="eventDate"></span></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Include FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">

<!-- ✅ Include FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<!-- ✅ Include Bootstrap (for modal) -->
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
        events: '<?= site_url('admin/calendarData') ?>',
        eventClick: function(info) {
            const event = info.event;
            
            // Fill modal content
            document.getElementById('eventTitle').textContent = event.title;
            document.getElementById('eventDate').textContent = event.start.toLocaleString();

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('eventModal'));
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

<?= $this->endSection() ?>
