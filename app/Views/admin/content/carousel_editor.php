<?= $this->extend('admin/admin_dashboard') ?>
<?= $this->section('content') ?>

<div class="flex items-end justify-between gap-3 mb-5">
  <div>
    <h1 class="text-2xl font-bold">Carousel Editor</h1>
    <p class="text-sm text-gray-500">Upload images, delete, and drag to reorder.</p>
  </div>
</div>

<!-- Toast -->
<div class="fixed top-5 right-5 z-999 pointer-events-none">
  <div id="toast" class="pointer-events-auto hidden rounded-lg shadow-lg px-5 py-3 text-sm font-semibold">
    <span id="toastText"></span>
  </div>
</div>

<!-- UPLOAD CARD -->
<div class="card bg-base-100 border border-base-300 shadow-sm mb-6">
  <div class="card-body">
    <h2 class="card-title mb-3">Upload Carousel Image</h2>

    <form id="uploadForm" action="<?= base_url('admin/carousel/upload') ?>" method="post" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-4">
      <?= csrf_field() ?>

      <div class="form-control lg:col-span-2">
        <label class="label"><span class="label-text font-semibold">Image (JPG/PNG/WebP)</span></label>
        <input type="file" id="carouselInput" name="image"
               class="file-input file-input-bordered w-full"
               accept="image/png,image/jpeg,image/jpg,image/webp">

        <p class="mt-1 text-sm text-red-600 hidden" id="carouselInput-error"></p>

        <div class="mt-3 flex items-center gap-3">
          <img id="carouselPreview" src="" alt="preview"
               class="w-24 h-24 rounded-lg bg-base-200 p-2 hidden object-cover">
          <span class="text-sm text-gray-500">Choose an image to preview.</span>
        </div>
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Alt Text (optional)</span></label>
        <input class="input input-bordered w-full" id="altText" name="alt_text" placeholder="Mangrove Tour view">
        <p class="mt-1 text-sm text-red-600 hidden" id="altText-error"></p>
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Active</span></label>
        <select class="select select-bordered w-full" name="is_active" id="is_active" disabled>
          <option value="1" selected>Yes</option>
          <option value="0">No</option>
        </select>
      </div>

      <div class="lg:col-span-2 flex justify-end gap-2">
        <button type="button" class="btn btn-primary" onclick="submitUpload()">Upload</button>
      </div>
    </form>
  </div>
</div>

<!-- LIST CARD -->
<div class="card bg-base-100 border border-base-300 shadow-sm">
  <div class="card-body">
    <div class="flex items-center justify-between mb-3">
      <h2 class="card-title">Carousel Images</h2>
      <p class="text-sm text-gray-500">Drag to reorder (auto save).</p>
    </div>

    <!-- reorder form -->
    <form id="reorderForm" action="<?= base_url('admin/carousel/reorder') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="order_json" id="order_json" value="">
    </form>

    <div id="carouselList" class="mt-4 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
      <?php if (empty($items)): ?>
        <div class="text-sm text-gray-500">No carousel images yet. Upload one above.</div>
      <?php else: ?>
        <?php foreach ($items as $i => $it): ?>
          <div class="border border-base-300 rounded-xl p-3 bg-base-100"
               draggable="true"
               data-id="<?= esc($it['id']) ?>"
               data-index="<?= $i ?>">

            <div class="flex items-center justify-between gap-2 mb-3">
              <div class="flex items-center gap-2">
                <div class="cursor-move select-none text-gray-400 text-xl px-2" title="Drag to reorder">≡</div>
                <span class="text-xs text-gray-500">#<?= esc($it['sort_order'] ?? ($i+1)) ?></span>

                <?php if ((int)($it['is_active'] ?? 1) === 1): ?>
                  <span class="badge badge-success">Active</span>
                <?php else: ?>
                  <span class="badge badge-ghost">Inactive</span>
                <?php endif; ?>
              </div>

              <button type="button" class="btn btn-sm btn-error" onclick="openDelete('<?= esc($it['id']) ?>')">Delete</button>
            </div>

            <div class="rounded-xl overflow-hidden border border-base-200 bg-base-200">
              <img src="<?= esc($it['image_url'] ?? '') ?>"
                   alt="<?= esc($it['alt_text'] ?? 'carousel image') ?>"
                   class="w-full h-52 object-cover">
            </div>

            <div class="mt-3">
              <div class="text-sm font-semibold">Alt:</div>
              <div class="text-sm text-gray-600 break-all"><?= esc($it['alt_text'] ?? '-') ?></div>
            </div>

          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</div>

<!-- DELETE CONFIRM MODAL -->
<dialog id="deleteModal" class="modal">
  <div class="modal-box">
    <h3 class="font-bold text-lg">Confirm Delete</h3>
    <p class="py-3 text-sm text-gray-600">Delete this carousel image?</p>

    <form id="deleteForm" method="post">
      <?= csrf_field() ?>
      <div class="modal-action">
        <button type="button" class="btn btn-ghost" onclick="deleteModal.close()">Cancel</button>
        <button type="submit" class="btn btn-error">Yes, Delete</button>
      </div>
    </form>
  </div>
</dialog>

<script>
  const deleteModal = document.getElementById('deleteModal');

  // -------------------------
  // Toast
  // -------------------------
  function toast(msg, type = 'success') {
    const t = document.getElementById('toast');
    const tx = document.getElementById('toastText');

    t.classList.remove('hidden');

    if (type === 'success') t.className = 'pointer-events-auto rounded-lg shadow-lg px-5 py-3 text-sm font-semibold bg-green-600 text-white';
    else if (type === 'error') t.className = 'pointer-events-auto rounded-lg shadow-lg px-5 py-3 text-sm font-semibold bg-red-600 text-white';
    else t.className = 'pointer-events-auto rounded-lg shadow-lg px-5 py-3 text-sm font-semibold bg-gray-900 text-white';

    tx.textContent = msg;

    clearTimeout(window.__toastTimer);
    window.__toastTimer = setTimeout(() => t.classList.add('hidden'), 2200);
  }

  // -------------------------
  // Upload validations + preview
  // -------------------------
  document.getElementById('carouselInput').addEventListener('change', (e) => {
    hideError('carouselInput');
    const file = e.target.files && e.target.files[0];
    const p = document.getElementById('carouselPreview');
    if (!file) return;

    const allowed = ['image/jpeg','image/png','image/webp'];
    if (!allowed.includes(file.type)) {
      showError('carouselInput', 'Image must be JPG, PNG, or WebP.');
      e.target.value = '';
      p.src = '';
      p.classList.add('hidden');
      return;
    }

    if (file.size > 2 * 1024 * 1024) {
      showError('carouselInput', 'Image max size is 2MB.');
      e.target.value = '';
      p.src = '';
      p.classList.add('hidden');
      return;
    }

    p.src = URL.createObjectURL(file);
    p.classList.remove('hidden');
  });

  function submitUpload() {
    const input = document.getElementById('carouselInput');
    const file = input.files && input.files[0];

    if (!file) {
      showError('carouselInput', 'Please choose an image.');
      input.focus();
      return;
    }
    hideError('carouselInput');

    document.getElementById('uploadForm').submit();
  }

  // -------------------------
  // Delete
  // -------------------------
  function openDelete(id) {
    const f = document.getElementById('deleteForm');
    f.action = "<?= base_url('admin/carousel/delete') ?>/" + encodeURIComponent(id);
    deleteModal.showModal();
  }

  // -------------------------
  // Drag & drop reorder -> submit order_json
  // -------------------------
  let dragFromEl = null;

  document.querySelectorAll('#carouselList > div[draggable="true"]').forEach(card => {
    card.addEventListener('dragstart', (e) => {
      dragFromEl = card;
      card.classList.add('opacity-60');
      e.dataTransfer.effectAllowed = 'move';
    });

    card.addEventListener('dragover', (e) => {
      e.preventDefault();
      card.classList.add('ring', 'ring-primary', 'ring-offset-2');
    });

    card.addEventListener('dragleave', () => {
      card.classList.remove('ring', 'ring-primary', 'ring-offset-2');
    });

    card.addEventListener('drop', (e) => {
      e.preventDefault();
      card.classList.remove('ring', 'ring-primary', 'ring-offset-2');

      if (!dragFromEl || dragFromEl === card) return;

      const parent = card.parentNode;
      const all = Array.from(parent.querySelectorAll('div[draggable="true"]'));
      const fromIndex = all.indexOf(dragFromEl);
      const toIndex = all.indexOf(card);

      if (fromIndex < toIndex) parent.insertBefore(dragFromEl, card.nextSibling);
      else parent.insertBefore(dragFromEl, card);

      const order = Array.from(parent.querySelectorAll('div[draggable="true"]'))
        .map(el => el.dataset.id);

      document.getElementById('order_json').value = JSON.stringify(order);
      document.getElementById('reorderForm').submit();
    });

    card.addEventListener('dragend', () => {
      card.classList.remove('opacity-60');
      document.querySelectorAll('#carouselList > div').forEach(el => el.classList.remove('ring', 'ring-primary', 'ring-offset-2'));
      dragFromEl = null;
    });
  });

  // -------------------------
  // Errors helpers
  // -------------------------
  function showError(field, msg) {
    const el = document.getElementById(field);
    const err = document.getElementById(field + '-error');
    if (el) el.classList.add('border-red-500');
    if (err) { err.textContent = msg; err.classList.remove('hidden'); }
  }

  function hideError(field) {
    const el = document.getElementById(field);
    const err = document.getElementById(field + '-error');
    if (el) el.classList.remove('border-red-500');
    if (err) { err.textContent = ''; err.classList.add('hidden'); }
  }
</script>

<?= $this->endSection() ?>
