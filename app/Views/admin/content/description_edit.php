<?= $this->extend('admin/admin_dashboard') ?>
<?= $this->section('content') ?>

<div class="flex items-end justify-between gap-3 mb-5">
  <div>
    <h1 class="text-2xl font-bold">What To Expect</h1>
  </div>
</div>

<!-- Toast -->
<div class="fixed top-5 right-5 z-999 pointer-events-none">
  <div id="toast" class="pointer-events-auto hidden rounded-lg shadow-lg px-5 py-3 text-sm font-semibold bg-base-100 border border-base-300">
    <span id="toastText"></span>
  </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success mb-6">
    <span><?= esc(session()->getFlashdata('success')) ?></span>
  </div>
<?php endif; ?>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

  <!-- LEFT: FORM -->
  <div class="card bg-base-100 border border-base-300 shadow-sm">
    <div class="card-body">
      <div class="flex items-center justify-between">
        <h2 class="card-title">Section Editor</h2>
      </div>

      <form method="post" action="<?= base_url('admin/description/save') ?>" class="mt-4 grid grid-cols-1 gap-5">
        <?= csrf_field() ?>

        <!-- Section ID (fixed) -->
        <div class="form-control">
          <label class="label"><span class="label-text font-semibold">Section ID</span></label>
          <input
            class="input input-bordered w-full opacity-70"
            name="section_id"
            value="<?= esc(old('section_id', $data['section_id'] ?? 'what_to_expect')) ?>"
            readonly
          />
          <label class="label"><span class="label-text-alt opacity-60">Fixed identifier (do not change).</span></label>
        </div>

        <!-- Title -->
        <div class="form-control">
          <label class="label"><span class="label-text font-semibold">Title</span></label>
          <input
            id="titleInput"
            class="input input-bordered w-full"
            name="title"
            value="<?= esc(old('title', $data['title'] ?? 'What To Expect')) ?>"
            placeholder="What To Expect"
          />
        </div>

        <!-- Description -->
        <div class="form-control">
          <label class="label"><span class="label-text font-semibold">Description</span></label>
          <textarea
            id="descInput"
            class="textarea textarea-bordered min-h-35 w-full"
            name="description"
            placeholder="Write the section description..."
          ><?= esc(old('description', $data['description'] ?? "Set sail into the Kilim Geoforest Park...\n\n(You can use line breaks)")) ?></textarea>
          <label class="label"><span class="label-text-alt opacity-60">Line breaks will show on the website.</span></label>
        </div>

        <!-- Title color -->
        <div class="form-control">
          <label class="label"><span class="label-text font-semibold">Title Color</span></label>

          <div class="flex items-center gap-3">
            <input
              type="color"
              id="titleColorPicker"
              class="w-14 h-10 cursor-pointer rounded border border-base-300"
              value="<?= esc(old('title_color', $data['title_color'] ?? '#ffffff')) ?>"
            />

            <div class="join w-full">
              <input
                id="titleColorHex"
                class="input input-bordered join-item w-full font-mono"
                name="title_color"
                value="<?= esc(old('title_color', $data['title_color'] ?? '#ffffff')) ?>"
                placeholder="#ffffff"
              />
              <button type="button" class="btn join-item" onclick="copyValue('titleColorHex')">Copy</button>
            </div>
          </div>

          <label class="label"><span class="label-text-alt opacity-60">Tip: Keep high contrast for readability.</span></label>
        </div>

        <!-- Text color -->
        <div class="form-control">
          <label class="label"><span class="label-text font-semibold">Text Color</span></label>

          <div class="flex items-center gap-3">
            <input
              type="color"
              id="textColorPicker"
              class="w-14 h-10 cursor-pointer rounded border border-base-300"
              value="<?= esc(old('text_color', $data['text_color'] ?? '#ffffff')) ?>"
            />

            <div class="join w-full">
              <input
                id="textColorHex"
                class="input input-bordered join-item w-full font-mono"
                name="text_color"
                value="<?= esc(old('text_color', $data['text_color'] ?? '#ffffff')) ?>"
                placeholder="#ffffff"
              />
              <button type="button" class="btn join-item" onclick="copyValue('textColorHex')">Copy</button>
            </div>
          </div>
        </div>

        <!-- Background type -->
        <div class="form-control">
          <label class="label"><span class="label-text font-semibold">Background Type</span></label>
          <?php $t = old('section_bg_type', $data['section_bg_type'] ?? 'color'); ?>
          <select id="bgType" class="select select-bordered w-full" name="section_bg_type">
            <option value="color" <?= $t === 'color' ? 'selected' : '' ?>>Color</option>
          </select>
        </div>

        <!-- Background Color -->
        <div id="bgColorWrap" class="form-control">
          <label class="label"><span class="label-text font-semibold">Background Color</span></label>

          <div class="flex items-center gap-3">
            <input
              type="color"
              id="bgColorPicker"
              class="w-14 h-10 cursor-pointer rounded border border-base-300"
              value="<?= esc(old('section_bg', $data['section_bg'] ?? '#1e1b7b')) ?>"
            />

            <div class="join w-full">
              <input
                id="bgColorHex"
                class="input input-bordered join-item w-full font-mono"
                name="section_bg"
                value="<?= esc(old('section_bg', $data['section_bg'] ?? '#1e1b7b')) ?>"
                placeholder="#1e1b7b"
              />
              <button type="button" class="btn join-item" onclick="copyValue('bgColorHex')">Copy</button>
            </div>
          </div>
        </div>

        <!-- Buttons -->
        <div class="flex flex-wrap justify-end gap-2 pt-2">
          <button type="button" class="btn btn-ghost" onclick="resetPreview()">Reset</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>

      </form>
    </div>
  </div>

  <!-- RIGHT: LIVE PREVIEW -->
  <div class="card bg-base-100 border border-base-300 shadow-sm">
    <div class="card-body">
      <div class="flex items-center justify-between">
        <h2 class="card-title">Live Preview</h2>
        <span class="badge badge-ghost">Homepage Look</span>
      </div>

      <div class="mt-4">
        <div
          class="max-w-3xl mx-auto rounded-2xl border border-base-300 shadow p-10 text-center"
          id="previewBox"
          style="background: <?= esc($data['section_bg'] ?? '#1e1b7b') ?>;"
        >
          <h3
            id="previewTitle"
            class="text-4xl font-extrabold tracking-tight"
            style="color: <?= esc($data['title_color'] ?? '#ffffff') ?>;"
          ><?= esc($data['title'] ?? 'What To Expect') ?></h3>

          <div id="previewLine" class="mx-auto w-16 h-1 rounded my-5 opacity-70"
               style="background: <?= esc($data['title_color'] ?? '#ffffff') ?>;"></div>
          <p
            id="previewDesc"
            class="text-sm md:text-base leading-relaxed font-semibold whitespace-pre-line"
            style="color: <?= esc($data['text_color'] ?? '#ffffff') ?>;"
          ><?= esc($data['description'] ?? "Set sail into the Kilim Geoforest Park...") ?></p>
        </div>

        <div class="mt-4 text-sm opacity-70">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <div><span class="font-semibold">Title:</span> <span id="previewTitleText"></span></div>
            <div><span class="font-semibold">Title Color:</span> <span class="font-mono" id="previewTitleColorText"></span></div>
            <div><span class="font-semibold">Text Color:</span> <span class="font-mono" id="previewTextColorText"></span></div>
            <div><span class="font-semibold">Background:</span> <span class="font-mono" id="previewBgText"></span></div>
          </div>
        </div>

      </div>
    </div>
  </div>

</div>

<script src="<?= base_url('assets/js/admin js/description.js') ?>"></script>

<?= $this->endSection() ?>
