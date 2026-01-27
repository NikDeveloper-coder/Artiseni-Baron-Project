<?= $this->extend('admin/admin_dashboard') ?>
<?= $this->section('content') ?>

<div class="flex items-end justify-between gap-3 mb-5">
  <div>
    <h1 class="text-2xl font-bold">Why Choose Us</h1>
    <p class="text-sm text-gray-500">Edit section + cards.</p>
  </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success mb-6">
    <span><?= esc(session()->getFlashdata('success')) ?></span>
  </div>
<?php elseif (session()->getFlashdata('reject')): ?>
  <div class="alert alert-error mb-6">
    <span><?= esc(session()->getFlashdata('reject')) ?></span>
  </div>
<?php elseif (session()->getFlashdata('delete')): ?>
  <div class="alert alert-error mb-6">
    <span><?= esc(session()->getFlashdata('delete')) ?></span>
  </div>
<?php endif; ?>

<!-- SECTION SETTINGS -->
<div class="card bg-base-100 border border-base-300 shadow-sm mb-6">
  <div class="card-body">
    <div class="flex items-center justify-between mb-3">
      <h2 class="card-title">Section Settings</h2>
    </div>

    <form method="post" action="<?= base_url('admin/card/settings') ?>" class="grid grid-cols-1 lg:grid-cols-2 gap-4">
      <?= csrf_field() ?>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Section ID</span></label>
        <input class="input input-bordered w-full" name="section_id"
          value="<?= esc(old('section_id', $settings['section_id'] ?? 'about')) ?>" placeholder="about" disabled>
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Title</span></label>
        <input class="input input-bordered w-full" name="title"
          value="<?= esc(old('title', $settings['title'] ?? 'Why Choose Us')) ?>">
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Title Color</span></label>
        <input class="input input-bordered w-full" name="title_color"
          value="<?= esc(old('title_color', $settings['title_color'] ?? '#1f2937')) ?>" placeholder="#1f2937">
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Background Type</span></label>
        <select class="select select-bordered w-full" name="section_bg_type">
          <?php $t = old('section_bg_type', $settings['section_bg_type'] ?? 'color'); ?>
          <option value="color" <?= $t === 'color' ? 'selected' : '' ?>>Color</option>
        </select>
      </div>

      <div class="form-control lg:col-span-2">
        <label class="label"><span class="label-text font-semibold">Background Value</span></label>
        <input class="input input-bordered w-full" name="section_bg"
          value="<?= esc(old('section_bg', $settings['section_bg'] ?? '#ffffff')) ?>"
          placeholder="#ffffff OR /uploads/bg.jpg OR https://...">
      </div>

      <div class="flex justify-end lg:col-span-2">
        <button class="btn btn-primary" type="submit">Save Section</button>
      </div>
    </form>
  </div>
</div>

<!-- CARDS -->
<div class="card bg-base-100 border border-base-300 shadow-sm">
  <div class="card-body">

    <div class="flex items-center justify-between mb-4">
      <h2 class="card-title">Cards</h2>
      <button class="btn btn-primary" type="button"
        onclick="openCardModal()">+ Add Card</button>
    </div>

    <div class="overflow-x-auto">
      <table class="table table-zebra w-full">
        <thead>
          <tr>
            <th>ID</th>
            <th>Icon</th>
            <th>Title</th>
            <th>Active</th>
            <th>Order</th>
            <th class="text-right">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($cards)): ?>
            <?php foreach ($cards as $c): ?>
              <tr>
                <td><?= esc($c['id']) ?></td>
                <td>
                  <?php if (!empty($c['icon'])): ?>
                    <img src="<?= esc($c['icon']) ?>" class="w-10 h-10 rounded" alt="icon">
                  <?php else: ?>
                    <span class="text-gray-400 text-sm">No icon</span>
                  <?php endif; ?>
                </td>
                <td><?= esc($c['heading'] ?? '') ?></td>
                <td>
                  <span class="badge <?= ((int)($c['is_active'] ?? 1) === 1) ? 'badge-success' : 'badge-ghost' ?>">
                    <?= ((int)($c['is_active'] ?? 1) === 1) ? 'Yes' : 'No' ?>
                  </span>
                </td>
                <td><?= esc($c['sort_order'] ?? 0) ?></td>
                <td class="text-right space-x-2">
                  <button class="btn btn-sm" type="button"
                    onclick='editCard(<?= json_encode($c, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'>
                    Edit
                  </button>
                  <!---- DELETE BUTTON & MODAL -->
                  <a class="btn btn-sm btn-error"
                    href="#"
                    onclick="deleteModals()">
                    Delete
                  </a>
                  <dialog id="deleteModal" class="modal">
                    <div class="modal-box">
                      <h3 class="font-bold text-lg text-error text-left">Confirm Delete</h3>

                      <p class="py-4 text-left">
                        Are you sure you want to delete this package?
                        <br>
                        <span class="font-semibold text-error text-left">This action cannot be undone and all Earning and Booking will not be show.</span>
                      </p>

                      <div class="modal-action">
                        <form method="dialog">
                          <button class="btn btn-outline">Cancel</button>
                        </form>

                        <a id="confirmDeleteBtn" href="<?= base_url('admin/card/card/delete/' . (int)$c['id']) ?>" class="btn btn-error">
                          Yes, Delete
                        </a>
                      </div>
                    </div>
                  </dialog>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center text-gray-500">No cards yet.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

<!-- ADD/EDIT CARD MODAL -->
<dialog id="cardModal" class="modal">
  <div class="modal-box max-w-3xl">
    <h3 class="font-bold text-lg" id="cardModalTitle">Add Card</h3>

    <form id="cardForm" method="post" action="<?= base_url('admin/card/card/save') ?>" enctype="multipart/form-data"
      class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-4" novalidate>
      <?= csrf_field() ?>

      <input type="hidden" name="id" id="card_id" value="">

      <div class="form-control lg:col-span-2">
        <label class="label"><span class="label-text font-semibold">Icon (Upload Image)</span></label>
        <input type="file" name="icon" id="icon" class="file-input file-input-bordered w-full"
          accept="image/png,image/jpeg,image/jpg,image/webp">
        <div class="mt-2 flex items-center gap-3">
          <img id="iconPreview" src="" alt="" class="w-12 h-12 rounded hidden">
          <span class="text-sm text-gray-500" id="iconNote">Leave empty to keep existing icon (when editing).</span>
        </div>
        <p class="mt-1 text-sm text-red-600 hidden" id="icon-error"></p>
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Title</span></label>
        <input class="input input-bordered w-full" name="heading" id="heading" placeholder="Secure Booking">
        <p class="mt-1 text-sm text-red-600 hidden" id="heading-error"></p>
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Sort Order</span></label>
        <input class="input input-bordered w-full" type="number" name="sort_order" id="sort_order" value="0">
      </div>

      <div class="form-control lg:col-span-2">
        <label class="label"><span class="label-text font-semibold">Description</span></label>
        <textarea class="textarea textarea-bordered w-full" rows="3" name="description" id="description"
          placeholder="Book with confidence – book directly with the hotel"></textarea>
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Card Background</span></label>
        <input class="input input-bordered w-full" name="card_bg" id="card_bg" placeholder="#023e8a" value="#023e8a">
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Text Color</span></label>
        <input class="input input-bordered w-full" name="text_color" id="text_color" placeholder="#ffffff" value="#ffffff">
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Hover Background</span></label>
        <input class="input input-bordered w-full" name="hover_bg" id="hover_bg" placeholder="#93c5fd" value="#93c5fd">
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">Hover Text</span></label>
        <input class="input input-bordered w-full" name="hover_text" id="hover_text" placeholder="#d1d5db" value="#d1d5db">
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">AOS Animation</span></label>
        <input class="input input-bordered w-full" name="aos" id="aos" placeholder="zoom-in" value="zoom-in" disabled>
      </div>

      <div class="form-control">
        <label class="label"><span class="label-text font-semibold">AOS Delay (ms)</span></label>
        <input class="input input-bordered w-full" type="number" name="aos_delay" id="aos_delay" value="0">
      </div>

      <div class="form-control lg:col-span-2">
        <label class="label cursor-pointer justify-start gap-3">
          <input type="checkbox" class="checkbox" name="is_active" id="is_active" value="1" checked>
          <span class="label-text font-semibold">Active</span>
        </label>
      </div>

      <!-- Right aligned buttons -->
      <div class="flex justify-end gap-2 lg:col-span-2">
        <button type="button" class="btn btn-ghost" onclick="closeCardModal()">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="openCardSaveConfirm()">Save Card</button>
      </div>
    </form>

    <!-- confirm save modal inside -->
    <dialog id="cardSaveModal" class="modal">
      <div class="modal-box">
        <h3 class="font-bold text-lg">Confirm Save</h3>
        <p class="py-3 text-sm text-gray-600">Save this card (including uploaded icon if selected)?</p>
        <div class="modal-action">
          <button type="button" class="btn btn-ghost" onclick="document.getElementById('cardSaveModal').close()">Cancel</button>
          <button type="submit" class="btn btn-primary" form="cardForm">Yes, Save</button>
        </div>
      </div>
    </dialog>

  </div>
</dialog>


<script src="/assets/js/admin js/card_edit.js"></script>

<?= $this->endSection() ?>