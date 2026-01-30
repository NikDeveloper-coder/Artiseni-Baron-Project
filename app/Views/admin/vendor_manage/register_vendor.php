<?= $this->extend('admin/admin_dashboard') ?>
<?= $this->section('content') ?>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.14/dist/full.min.css" rel="stylesheet" type="text/css" />

<body class="min-h-screen bg-base-200">

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success">
    <span><?= esc(session()->getFlashdata('success')) ?></span>
  </div>
<?php elseif (session()->getFlashdata('error')): ?>
  <div class="alert alert-warning">
    <span><?= esc(session()->getFlashdata('error')) ?></span>
  </div>
<?php endif; ?>


    <div class="max-w-5xl mx-auto p-6">
        <!-- Header -->
        <div class="flex items-end justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-bold">Register Vendor</h1>
                <p class="text-sm opacity-70">Create a new vendor account.</p>
            </div>
        </div>

        <!-- Card -->
        <div class="card bg-base-100 shadow">
            <div class="card-body">
                <form id="vendorForm" class="grid grid-cols-1 md:grid-cols-2 gap-5" method="post" action="<?= base_url('admin/vendor_save')?>" novalidate>

                    <!-- Vendor Name -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Vendor Name</span>
                        </label>
                        <input id="name" name="name" type="text" class="input input-bordered w-full"
                            placeholder="e.g. Cuti Cuti Baron" />
                        <p class="mt-2 text-xs text-error hidden" data-error-for="name"></p>
                    </div>

                    <!-- Phone -->
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Phone Number</span>
                        </label>
                        <input id="phone" name="phone" type="tel" class="input input-bordered w-full"
                            placeholder="e.g. 01X-XXXXXXX" />
                        <p class="mt-2 text-xs text-error hidden" data-error-for="phone"></p>
                    </div>

                    <!-- Email -->
                    <div class="form-control md:col-span-2">
                        <label class="label">
                            <span class="label-text font-medium">Email</span>
                        </label>
                        <input id="email" name="email" type="email" class="input input-bordered w-full"
                            placeholder="e.g. vendor@email.com" />
                        <p class="mt-2 text-xs text-error hidden" data-error-for="email"></p>
                    </div>

                    <!-- Password -->
                    <div class="form-control md:col-span-2">
                        <label class="label">
                            <span class="label-text font-medium">Password</span>
                        </label>

                        <label class="input input-bordered flex items-center gap-2 w-full">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="grow min-w-0"
                                placeholder="Minimum 6 characters" />

                            <button
                                id="togglePwd"
                                type="button"
                                class="btn btn-ghost btn-sm shrink-0">
                                Show
                            </button>
                        </label>


                        <div class="mt-2 flex items-center justify-between gap-3">
                            <p class="text-xs opacity-70">
                                Tip: Use a strong password (letters + numbers).
                            </p>
                            <p class="text-xs text-error hidden" data-error-for="password"></p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="md:col-span-2 flex flex-col sm:flex-row gap-3 justify-end pt-2">
                        <button type="reset" class="btn btn-ghost">Reset</button>
                        <button id="openConfirm" type="button" class="btn btn-primary">
                            Register Vendor
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- Confirm Modal -->
    <dialog id="confirmModal" class="modal">
        <div class="modal-box">
            <h3 class="font-bold text-lg">Confirm Registration</h3>
            <p class="py-3 text-sm opacity-80">
                This will create a new vendor account. Continue?
            </p>

            <div class="bg-base-200 rounded-xl p-4 text-sm">
                <div class="grid grid-cols-1 gap-2">
                    <div><span class="opacity-60">Vendor:</span> <span id="cName" class="font-semibold"></span></div>
                    <div><span class="opacity-60">Phone:</span> <span id="cPhone" class="font-semibold"></span></div>
                    <div><span class="opacity-60">Email:</span> <span id="cEmail" class="font-semibold"></span></div>
                </div>
            </div>

            <div class="modal-action">
                <form method="dialog" class="flex gap-2">
                    <button class="btn btn-ghost">Cancel</button>
                    <button id="confirmRegister" class="btn btn-primary" type="button">Yes, Register</button>
                </form>
            </div>
        </div>

        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>

</body>

<script src="<?= base_url('assets/js/admin js/vendor_register.js') ?>"></script>


<?= $this->endSection() ?>?>