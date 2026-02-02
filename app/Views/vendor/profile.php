<?= $this->extend('vendor/vendor_dashboard') ?>
<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto">

  <!-- Page header -->
  <div class="mb-6">
    <h1 class="text-2xl font-bold">Business Profile</h1>
    <p class="text-sm opacity-70">
      Edit your profile and preview how it will look to customers.
    </p>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success mb-6">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span><?= esc(session()->getFlashdata('success')) ?></span>
    </div>
  <?php elseif (session()->getFlashdata('failed')): ?>
    <div class="alert alert-error mb-6">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
      </svg>
      <span><?= esc(session()->getFlashdata('failed')) ?></span>
    </div>
  <?php endif; ?>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- LEFT: Editable Form -->
    <div class="card bg-base-100 border border-base-300 shadow-sm">
      <div class="card-body">

        <div class="mb-2">
          <h2 class="text-lg font-bold">Edit Profile</h2>
          <p class="text-sm opacity-70">Only business name, email, phone, description and image.</p>
        </div>

        <form
          id="profileForm"
          method="post"
          action="<?= base_url('vendor/update_profile') ?>"
          enctype="multipart/form-data"
          class="space-y-5">

          <?= csrf_field() ?>

          <!-- Business Name -->
          <div class="form-control">
            <label class="label">
              <span class="label-text font-medium">Business Name</span>
            </label>
            <input
              id="business_name"
              type="text"
              name="business_name"
              class="input input-bordered"
              value="<?= esc($vendor['business_name'] ?? '') ?>"
              placeholder="Example: Cuti Cuti Baron"
              required>
          </div>

          <!-- Email -->
          <div class="form-control">
            <label class="label">
              <span class="label-text font-medium">Email</span>
            </label>
            <input
              id="email"
              type="email"
              name="email"
              class="input input-bordered"
              value="<?= esc($vendor['email'] ?? '') ?>"
              placeholder="vendor@email.com"
              required>
          </div>

          <!-- Phone -->
          <div class="form-control">
            <label class="label">
              <span class="label-text font-medium">Phone Number</span>
            </label>
            <input
              id="phone"
              type="tel"
              name="phone"
              class="input input-bordered"
              value="<?= esc($vendor['phone'] ?? '') ?>"
              placeholder="+60 12-345 6789"
              required>
          </div>

          <!-- Description -->
          <div class="form-control">
            <label class="label">
              <span class="label-text font-medium">Description</span>
            </label>
            <textarea
              id="description"
              name="description"
              rows="6"
              class="textarea textarea-bordered"
              placeholder="Describe your business..."
              required><?= esc($vendor['description'] ?? '') ?></textarea>
            <label class="label">
              <span class="label-text-alt opacity-70">Preview updates live.</span>
            </label>
          </div>

          <!-- Image Upload -->
          <div class="form-control">
            <label class="label">
              <span class="label-text font-medium">Business Image</span>
            </label>
            <input
              id="image"
              type="file"
              name="image"
              class="file-input file-input-bordered w-full"
              accept="image/*">
            <label class="label">
              <span class="label-text-alt opacity-70">Choose an image to instantly preview on the card.</span>
            </label>
          </div>

          <!-- Actions -->
          <div class="flex justify-end gap-2 pt-2">
            <button type="reset" class="btn btn-ghost">Reset</button>
            <button type="submit" class="btn btn-primary">Save Changes</button>
          </div>

        </form>

      </div>
    </div>

    <!-- RIGHT: Preview Card (YOUR EXACT DESIGN) -->
    <div class="flex justify-center lg:justify-end">
      <div class="card w-96 bg-base-100 shadow-xl rounded-2xl">

        <figure class="px-4 pt-4">
          <img
            id="previewImage"
            src="<?= esc($vendor['image'] ?? base_url('assets/images/default-avatar.png')) ?>"
            alt="Business Preview"
            class="h-96 w-full object-cover rounded-xl" />
        </figure>

        <div class="card-body">
          <h2 id="previewBusinessName" class="card-title justify-center text-center w-full">
            <?= esc($vendor['business_name'] ?? 'Business Name') ?>
          </h2>

          <p id="previewEmail" class="text-sm text-center opacity-80">
            <?= esc($vendor['email'] ?? 'email@example.com') ?>
          </p>

          <p id="previewPhone" class="text-sm text-center opacity-80">
            <?= esc($vendor['phone'] ?? '+60 12-345 6789') ?>
          </p>

          <p id="previewDescription" class="text-sm text-center opacity-80 leading-relaxed">
            <?= esc($vendor['description'] ?? 'No description yet.') ?>
          </p>

          <div class="card-actions pt-2">
            <button type="button" class="btn w-full bg-blue-500 hover:bg-blue-600 text-base">
              Book Now
            </button>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>

<script>
  const $ = (id) => document.getElementById(id);

  const inputName = $("business_name");
  const inputEmail = $("email");
  const inputPhone = $("phone");
  const inputDesc = $("description");
  const inputImage = $("image");

  const previewName = $("previewBusinessName");
  const previewEmail = $("previewEmail");
  const previewPhone = $("previewPhone");
  const previewDesc = $("previewDescription");
  const previewImg = $("previewImage");

  const originalImage = previewImg.src;

  function updatePreview() {
    previewName.textContent = inputName.value.trim() || "Business Name";
    previewEmail.textContent = inputEmail.value.trim() || "email@example.com";
    previewPhone.textContent = inputPhone.value.trim() || "+60 12-345 6789";
    previewDesc.textContent = inputDesc.value.trim() || "No description yet.";
  }

  ["input", "keyup", "change"].forEach(evt => {
    inputName.addEventListener(evt, updatePreview);
    inputEmail.addEventListener(evt, updatePreview);
    inputPhone.addEventListener(evt, updatePreview);
    inputDesc.addEventListener(evt, updatePreview);
  });

  inputImage.addEventListener("change", (e) => {
    const file = e.target.files && e.target.files[0];
    if (!file || !file.type.startsWith("image/")) {
      previewImg.src = originalImage;
      return;
    }
    previewImg.src = URL.createObjectURL(file);
  });

  $("profileForm").addEventListener("reset", () => {
    setTimeout(() => {
      updatePreview();
      previewImg.src = originalImage;
    }, 0);
  });

  updatePreview();
</script>

<?= $this->endSection() ?>
