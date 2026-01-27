<?= $this->extend('admin/admin_dashboard') ?>
<?= $this->section('content') ?>


<div class="flex items-end justify-between gap-3 mb-5">
  <div>
    <h1 class="text-2xl font-bold">Navbar Editor</h1>
    <p class="text-sm text-gray-500">Logo + title + nav links (add, edit, delete, reorder).</p>
  </div>
</div>

<!-- Toast -->
<div class="fixed top-5 right-5 z-999 pointer-events-none">
  <div id="toast" class="pointer-events-auto hidden rounded-lg shadow-lg px-5 py-3 text-sm font-semibold">
    <span id="toastText"></span>
  </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success mb-6">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <span><?= esc(session()->getFlashdata('success')) ?></span>
  </div>
<?php elseif (session()->getFlashdata('error')): ?>
  <div class="alert alert-error mb-6">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
    </svg>
    <span><?= esc(session()->getFlashdata('error')) ?></span>
  </div>
<?php endif; ?>

<!-- HEADER FORM -->
<form id="headerForm" action="<?= base_url('admin/navbar/saveHeader') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>


  <div class="card bg-base-100 border border-base-300 shadow-sm mb-6">
    <div class="card-body">
      <h2 class="card-title mb-3">Header</h2>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <!-- Logo -->
        <div class="form-control lg:col-span-2">
          <label class="label"><span class="label-text font-semibold">Logo (Upload Image)</span></label>
          <input type="file" id="logoInput"
            name="logo"
            class="file-input file-input-bordered w-full"
            accept="image/png,image/jpeg,image/jpg,image/webp">

          <div class="mt-2 flex items-center gap-3">
            <img id="logoPreview" src="<?= esc($header['logo_url'] ?? '') ?>" alt="logo"
              class="w-14 h-14 rounded bg-base-200 p-2 <?= empty($header['logo_url']) ? 'hidden' : '' ?>">
            <span class="text-sm text-gray-500">Upload to preview.</span>
          </div>
          <p class="mt-1 text-sm text-red-600 hidden" id="logo-error"></p>
        </div>

        <!-- Title -->
        <div class="form-control lg:col-span-2">
          <label class="label"><span class="label-text font-semibold">Brand Title</span></label>
          <input class="input input-bordered w-full" id="brandTitle" name="brand_title"
            value="<?= esc($header['brand_title'] ?? '') ?>"
            placeholder="Cuti Cuti Baron">
          <p class="mt-1 text-sm text-red-600 hidden" id="brandTitle-error"></p>
        </div>



      </div>
    </div>
    <div class="flex items-end gap-3 mb-5 lg:justify-end">
      <button class="btn btn-primary btn-md ml-auto mr-8" type="button" onclick="openSaveConfirm()">Save</button>
    </div>
  </div>
</form>

<!-- VIDEO HEADER FORM -->
<form id="videoForm" action="<?= base_url('admin/navbar/saveVideo') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div class="card bg-base-100 border border-base-300 shadow-sm mb-6">
    <div class="card-body">
      <h2 class="card-title mb-3">Video Header</h2>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <div class="form-control lg:col-span-2">
          <label class="label"><span class="label-text font-semibold">Video Header (MP4)</span></label>
          <input type="file" id="videoInput"
            name="video"
            class="file-input file-input-bordered w-full"
            accept="video/mp4">
          <p class="mt-1 text-sm text-red-600 hidden" id="video-error"></p>

          <?php if (!empty($header['video_url'])): ?>
            <div class="mt-3">
              <video class="w-full max-w-md rounded-lg border" controls>
                <source src="<?= esc($header['video_url']) ?>" type="video/mp4">
              </video>
              <p class="text-xs text-gray-500 mt-1">Current video preview</p>
            </div>
          <?php endif; ?>

          <div class="mt-3 flex justify-end">
            <button class="btn btn-secondary" type="submit">Upload Video</button>
          </div>

        </div>

      </div>
    </div>
  </div>
</form>

<!-- NAV ITEMS -->
<div class="card bg-base-100 border border-base-300 shadow-sm">
  <div class="card-body">
    <div class="flex items-center justify-between mb-3">
      <h2 class="card-title">Navigation Links</h2>
      <button class="btn btn-primary btn-sm" type="button" onclick="openNavModal()">+ Add Link</button>
    </div>

    <p class="text-sm text-gray-500">Drag to reorder. Edit/Delete per item.</p>

    <!-- reorder form -->
    <form id="reorderForm" action="<?= base_url('admin/navbar/nav/reorder') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="order_json" id="order_json" value="">
    </form>

    <div id="navList" class="mt-4 space-y-3">
      <?php if (empty($navItems)): ?>
        <div class="text-sm text-gray-500">No links yet. Click “Add Link”.</div>
      <?php else: ?>
        <?php foreach ($navItems as $i => $item): ?>
          <div class="border border-base-300 rounded-lg p-3 bg-base-100 flex items-center gap-3"
            draggable="true"
            data-id="<?= esc($item['id']) ?>"
            data-index="<?= $i ?>">
            <div class="cursor-move select-none text-gray-400 text-xl px-2" title="Drag to reorder">≡</div>

            <div class="flex-1">
              <div class="font-semibold"><?= esc($item['text']) ?></div>
              <div class="text-sm text-gray-500 break-all"><?= esc($item['link']) ?></div>
            </div>

            <div class="flex gap-2">
              <button type="button" class="btn btn-sm"
                onclick="openEdit('<?= esc($item['id']) ?>','<?= esc($item['text']) ?>','<?= esc($item['link']) ?>')">
                Edit
              </button>

              <button type="button" class="btn btn-sm btn-error"
                onclick="openDelete('<?= esc($item['id']) ?>')">
                Delete
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</div>

<!-- ADD / EDIT MODAL -->
<dialog id="navModal" class="modal">
  <div class="modal-box max-w-xl">
    <h3 class="font-bold text-lg" id="navModalTitle">Add Link</h3>

    <!-- this form will switch action between create/update -->
    <form id="navForm" class="grid grid-cols-1 gap-4 mt-4" method="post">
      <?= csrf_field() ?>

      <input type="hidden" id="nav_id" name="id" value="">

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Nav Text</span></label>
        <input class="input input-bordered w-full" id="nav_text" name="text" placeholder="Home">
        <p class="mt-1 text-sm text-red-600 hidden" id="nav_text-error"></p>
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Nav Link</span></label>
        <input class="input input-bordered w-full" id="nav_link" name="link" placeholder="#home OR /packages OR https://...">
        <p class="mt-1 text-sm text-red-600 hidden" id="nav_link-error"></p>
      </div>

      <div class="flex justify-end gap-2">
        <button type="button" class="btn btn-ghost" onclick="closeNavModal()">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="submitNavForm()">Save</button>
      </div>
    </form>
  </div>
</dialog>

<!-- DELETE CONFIRM MODAL -->
<dialog id="deleteModal" class="modal">
  <div class="modal-box">
    <h3 class="font-bold text-lg">Confirm Delete</h3>
    <p class="py-3 text-sm text-gray-600">Delete this navigation link?</p>

    <form id="deleteForm" method="post">
      <?= csrf_field() ?>
      <div class="modal-action">
        <button type="button" class="btn btn-ghost" onclick="deleteModal.close()">Cancel</button>
        <button type="submit" class="btn btn-error">Yes, Delete</button>
      </div>
    </form>
  </div>
</dialog>

<!-- SAVE CONFIRM MODAL -->
<dialog id="saveModal" class="modal">
  <div class="modal-box">
    <h3 class="font-bold text-lg">Confirm Save</h3>
    <p class="py-3 text-sm text-gray-600">This will submit Header settings.</p>
    <div class="modal-action">
      <button type="button" class="btn btn-ghost" onclick="saveModal.close()">Cancel</button>
      <button type="button" class="btn btn-primary" onclick="submitHeader()">Yes, Save</button>
    </div>
  </div>
</dialog>

<script>
  const navModal = document.getElementById('navModal');
  const deleteModal = document.getElementById('deleteModal');
  const saveModal = document.getElementById('saveModal');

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
  // Header validations (only)
  // -------------------------
  function openSaveConfirm() {
    const title = document.getElementById('brandTitle').value.trim();
    if (!title) {
      showError('brandTitle', 'Brand title is required.');
      document.getElementById('brandTitle').focus();
      return;
    }
    hideError('brandTitle');
    saveModal.showModal();
  }

  function submitHeader() {
    saveModal.close();
    document.getElementById('headerForm').submit();
  }

  // -------------------------
  // Logo preview (optional UI)
  // -------------------------
  document.getElementById('logoInput').addEventListener('change', (e) => {
    hideError('logo');
    const file = e.target.files && e.target.files[0];
    const p = document.getElementById('logoPreview');
    if (!file) return;

    const allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!allowed.includes(file.type)) {
      showError('logo', 'Logo must be JPG, PNG, or WebP.');
      e.target.value = '';
      p.src = '';
      p.classList.add('hidden');
      return;
    }
    if (file.size > 2 * 1024 * 1024) {
      showError('logo', 'Logo max size is 2MB.');
      e.target.value = '';
      p.src = '';
      p.classList.add('hidden');
      return;
    }

    p.src = URL.createObjectURL(file);
    p.classList.remove('hidden');
  });

  // -------------------------
  // Video validation (only)
  // -------------------------
  document.getElementById('videoInput').addEventListener('change', (e) => {
    const file = e.target.files && e.target.files[0];
    const err = document.getElementById('video-error');
    err.classList.add('hidden');
    err.textContent = '';

    if (!file) return;

    if (file.type !== 'video/mp4') {
      err.textContent = 'Video must be MP4.';
      err.classList.remove('hidden');
      e.target.value = '';
      return;
    }

    if (file.size > 50 * 1024 * 1024) {
      err.textContent = 'Video max size is 50MB.';
      err.classList.remove('hidden');
      e.target.value = '';
      return;
    }
  });

  // -------------------------
  // Nav modal (add/edit) -> real submit
  // -------------------------
  function openNavModal() {
    document.getElementById('navModalTitle').textContent = 'Add Link';
    document.getElementById('nav_id').value = '';
    document.getElementById('nav_text').value = '';
    document.getElementById('nav_link').value = '';
    hideError('nav_text');
    hideError('nav_link');

    const form = document.getElementById('navForm');
    form.action = "<?= base_url('admin/navbar/nav/create') ?>";
    navModal.showModal();
  }

  function openEdit(id, text, link) {
    document.getElementById('navModalTitle').textContent = 'Edit Link';
    document.getElementById('nav_id').value = id;
    document.getElementById('nav_text').value = text || '';
    document.getElementById('nav_link').value = link || '';
    hideError('nav_text');
    hideError('nav_link');

    const form = document.getElementById('navForm');
    form.action = "<?= base_url('admin/navbar/nav/update') ?>/" + encodeURIComponent(id);
    navModal.showModal();
  }

  function closeNavModal() {
    navModal.close();
  }

  function submitNavForm() {
    const text = document.getElementById('nav_text').value.trim();
    const link = document.getElementById('nav_link').value.trim();

    let ok = true;
    if (!text) {
      showError('nav_text', 'Nav text is required.');
      ok = false;
    } else hideError('nav_text');
    if (!link) {
      showError('nav_link', 'Nav link is required.');
      ok = false;
    } else hideError('nav_link');
    if (!ok) return;

    document.getElementById('navForm').submit();
  }

  // -------------------------
  // Delete -> real submit
  // -------------------------
  function openDelete(id) {
    const f = document.getElementById('deleteForm');
    f.action = "<?= base_url('admin/navbar/nav/delete') ?>/" + encodeURIComponent(id);
    deleteModal.showModal();
  }

  // -------------------------
  // Drag & drop reorder -> submit order_json
  // -------------------------
  let dragFromEl = null;

  document.querySelectorAll('#navList > div[draggable="true"]').forEach(row => {
    row.addEventListener('dragstart', (e) => {
      dragFromEl = row;
      row.classList.add('opacity-60');
      e.dataTransfer.effectAllowed = 'move';
    });

    row.addEventListener('dragover', (e) => {
      e.preventDefault();
      row.classList.add('ring', 'ring-primary', 'ring-offset-2');
    });

    row.addEventListener('dragleave', () => {
      row.classList.remove('ring', 'ring-primary', 'ring-offset-2');
    });

    row.addEventListener('drop', (e) => {
      e.preventDefault();
      row.classList.remove('ring', 'ring-primary', 'ring-offset-2');

      if (!dragFromEl || dragFromEl === row) return;

      // reorder in DOM
      const parent = row.parentNode;
      const all = Array.from(parent.querySelectorAll('div[draggable="true"]'));
      const fromIndex = all.indexOf(dragFromEl);
      const toIndex = all.indexOf(row);

      if (fromIndex < toIndex) parent.insertBefore(dragFromEl, row.nextSibling);
      else parent.insertBefore(dragFromEl, row);

      // build id order array
      const order = Array.from(parent.querySelectorAll('div[draggable="true"]'))
        .map(el => el.dataset.id);

      document.getElementById('order_json').value = JSON.stringify(order);

      // submit to backend
      document.getElementById('reorderForm').submit();
    });

    row.addEventListener('dragend', () => {
      row.classList.remove('opacity-60');
      document.querySelectorAll('#navList > div').forEach(el => el.classList.remove('ring', 'ring-primary', 'ring-offset-2'));
      dragFromEl = null;
    });
  });

  // -------------------------
  // Errors
  // -------------------------
  function showError(field, msg) {
    const el = document.getElementById(field);
    const err = document.getElementById(field + '-error');
    if (el) el.classList.add('border-red-500');
    if (err) {
      err.textContent = msg;
      err.classList.remove('hidden');
    }
  }

  function hideError(field) {
    const el = document.getElementById(field);
    const err = document.getElementById(field + '-error');
    if (el) el.classList.remove('border-red-500');
    if (err) {
      err.textContent = '';
      err.classList.add('hidden');
    }
  }
</script>

<?= $this->endSection() ?>