<?= $this->extend('vendor/vendor_dashboard') ?>
<?= $this->section('content') ?>

<div class="flex items-end justify-between gap-3 mb-5">
    <div>
        <h1 class="text-2xl font-bold">Product List</h1>
    </div>



    <div class="flex gap-2">
        <a href="<?= base_url('vendor/add_product') ?>" class="btn btn-primary">+ Add Package</a>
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
    <div class="alert alert-error">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <span><?= esc(session()->getFlashdata('failed')) ?></span>
    </div>
<?php endif; ?>

<div class="card bg-base-100 border border-base-300 shadow-sm" id="bookingTableSection">
    <div class="card-body">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            <h2 class="card-title">Packages</h2>



        </div>

        <div class="overflow-x-auto border border-base-300 rounded-xl">
            <table class="table table-zebra w-full" id="bookingTable">
                <thead>
                    <tr>
                        <th>Package Name</th>
                        <th class="w-44 text-center">Actions</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($packages)): ?>
                        <?php foreach ($packages as $index => $p): ?>
                            <?php

                            $pid = $p['package_id'];
                            $modalId = "pkg_modal_" . $pid;

                            $itinerary = json_decode($p['itinerary'], true) ?: [];
                            $what_included = json_decode($p['what_included'], true) ?: [];
                            $locations = json_decode($p['locations']) ?: [];
                            ?>

                            <tr>
                                <td class="font-medium">
                                    <?= esc($p['package_name']) ?>
                                </td>

                                <td class="text-right">
                                    <div class="flex justify-start gap-2 flex-wrap">

                                        <!-- Preview modal button -->
                                        <button class="btn btn-sm btn-outline" onclick="document.getElementById('<?= $modalId ?>').showModal()">
                                            Preview
                                        </button>

                                        <!-- Edit link -->
                                        <button
                                            class="btn btn-sm btn-primary"
                                            onclick="document.getElementById('edit_modal_<?= $pid ?>').showModal()">
                                            Edit
                                        </button>

                                        <?php
                                        $itineraryText = implode("\n", $itinerary);
                                        $includedText  = implode("\n", $what_included);
                                        $locationsText = implode("\n", $locations);
                                        ?>

                                        <dialog id="edit_modal_<?= $pid ?>" class="modal">
                                            <div class="modal-box text-left max-w-3xl">

                                                <!-- Close -->
                                                <form method="dialog">
                                                    <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                                                </form>

                                                <h3 class="text-lg font-bold mb-4">
                                                    Edit Package
                                                </h3>

                                                <!-- EDIT FORM -->
                                                <form method="post" action="<?= base_url('vendor/edit_product/' . $pid) ?>" class="space-y-4">
                                                    <?= csrf_field() ?>

                                                    <!-- Package Name -->
                                                    <div class="form-control">
                                                        <label class="label"><span class="label-text">Package Name</span></label>
                                                        <input
                                                            type="text"
                                                            name="package_name"
                                                            class="input input-bordered"
                                                            value="<?= esc($p['package_name']) ?>"
                                                            required>
                                                    </div>

                                                    <!-- Package Description -->
                                                    <div class="form-control">
                                                        <label class="label"><span class="label-text">Package Description</span></label>
                                                        <input
                                                            type="text"
                                                            name="package_description"
                                                            class="input input-bordered"
                                                            value="<?= esc($p['package_description']) ?>"
                                                            required>
                                                    </div>

                                                    <!-- Price -->
                                                    <div class="form-control">
                                                        <label class="label"><span class="label-text">Price (RM)</span></label>
                                                        <input
                                                            type="number"
                                                            name="price"
                                                            class="input input-bordered"
                                                            value="<?= esc($p['price']) ?>"
                                                            required>
                                                    </div>

                                                    <!-- Itinerary -->
                                                    <div class="form-control">
                                                        <label class="label"><span class="label-text">Itinerary</span></label>
                                                        <textarea
                                                            name="itinerary"
                                                            rows="4"
                                                            class="textarea textarea-bordered"
                                                            required><?= esc($itineraryText) ?></textarea>
                                                    </div>

                                                    <!-- What Included -->
                                                    <div class="form-control">
                                                        <label class="label"><span class="label-text">What Included</span></label>
                                                        <textarea
                                                            name="what_included"
                                                            rows="4"
                                                            class="textarea textarea-bordered"
                                                            required><?= esc($includedText) ?></textarea>
                                                    </div>

                                                    <!-- Locations -->
                                                    <div class="form-control">
                                                        <label class="label"><span class="label-text">Locations</span></label>
                                                        <textarea
                                                            name="locations"
                                                            rows="3"
                                                            class="textarea textarea-bordered"
                                                            required><?= esc($locationsText) ?></textarea>
                                                    </div>

                                                    <!-- Actions -->
                                                    <div class="modal-action justify-start">
                                                        <button type="submit" class="btn btn-primary">
                                                            Save Changes
                                                        </button>

                                                        <!-- CLOSE -->
                                                        <form method="dialog">
                                                            <button class="btn btn-outline">Close</button>
                                                        </form>
                                                    </div>
                                                </form>

                                            </div>
                                        </dialog>



                                        <!-- Delete link -->
                                        <a href="#"
                                            class="btn btn-sm btn-error btn-outline"
                                            data-delete-url="<?= base_url('vendor/delete_product/' . $pid) ?>"
                                            onclick="openDeleteModal(this)">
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

                                                    <a id="confirmDeleteBtn" href="#" class="btn btn-error">
                                                        Yes, Delete
                                                    </a>
                                                </div>
                                            </div>
                                        </dialog>



                                    </div>

                                    <!-- Modal (unique per row) -->
                                    <dialog id="<?= $modalId ?>" class="modal">
                                        <div class="modal-box text-left">
                                            <form method="dialog">
                                                <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                                            </form>

                                            <h3 class="text-lg font-bold"><?= esc($p['package_name']) ?></h3>
                                            <h3 class="text-lg text-gray-600"><?= esc($p['package_description']) ?></h3>

                                            <div class="mt-2">
                                                <span class="badge badge-outline">RM <?= esc($p['price']) ?></span>
                                            </div>

                                            <div class="divider"></div>

                                            <div class=" text-sm">
                                                <div>
                                                    <div class="font-semibold mb-1">Itinerary</div>
                                                    <?php if (!empty($itinerary)): ?>
                                                        <ul class="list-disc pl-5 space-y-1">
                                                            <?php foreach ($itinerary as $item): ?>
                                                                <li><?= esc($item) ?></li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    <?php else: ?>
                                                        <div class="italic opacity-60">No itinerary</div>
                                                    <?php endif; ?>
                                                </div>

                                                <div>
                                                    <div class="font-semibold mb-1">What Included</div>
                                                    <?php if (!empty($what_included)): ?>
                                                        <ul class="list-disc pl-5 space-y-1">
                                                            <?php foreach ($what_included as $item): ?>
                                                                <li class="break-all whitespace-normal"><?= esc($item) ?></li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    <?php else: ?>
                                                        <div class="italic opacity-60">No included items</div>
                                                    <?php endif; ?>
                                                </div>

                                                <div>
                                                    <div>
                                                        <div class="font-semibold mb-1">Locations</div>

                                                        <?php if (!empty($locations) && is_array($locations)): ?>
                                                            <div class="flex flex-wrap gap-1">
                                                                <?php foreach ($locations as $loc): ?>
                                                                    <span class="break-all whitespace-normal"><?= esc($loc) ?></span>
                                                                <?php endforeach; ?>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="italic opacity-60">No locations</div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <div class="modal-action">
                                                    <form method="dialog">
                                                        <button class="btn btn-outline">Close</button>
                                                    </form>
                                                </div>
                                            </div>
                                    </dialog>

                                </td>
                                <td class="text-center">
                                    <?php if ($p['status'] === "Approved"): ?>
                                        <span class="badge badge-success inline-flex items-center justify-center">
                                            Approved
                                        </span>
                                    <?php elseif ($p['status'] === "Pending"): ?>
                                        <span class="badge badge-warning inline-flex items-center justify-center">
                                            Pending
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-error inline-flex items-center justify-center">
                                            Rejected
                                        </span>
                                    <?php endif; ?>
                                </td>

                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="alert">
                                    <span>No packages found.</span>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(button) {
        const deleteUrl = button.dataset.deleteUrl;
        document.getElementById('confirmDeleteBtn').href = deleteUrl;
        document.getElementById('deleteModal').showModal();
    }
</script>



<?= $this->endSection() ?>