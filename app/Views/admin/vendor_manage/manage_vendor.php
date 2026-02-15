<?= $this->extend('admin/admin_dashboard') ?>
<?= $this->section('content') ?>

<?php
// flash helpers
$successMsg = session()->getFlashdata('success');
$rejectMsg  = session()->getFlashdata('reject');

// status badge map (fallback to error)
$statusMap = [
    'Approved' => ['badge-success', 'Approved'],
    'Pending'  => ['badge-warning', 'Pending'],
    'Rejected' => ['badge-error',   'Rejected'],
];
?>

<div class="flex items-end justify-between gap-3 mb-5">
    <div>
        <h1 class="text-2xl font-bold">Product List</h1>
    </div>
</div>

<div class="card bg-base-100 border border-base-300 shadow-sm" id="bookingTableSection">
    <div class="card-body">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            <h2 class="card-title">Packages</h2>
        </div>

        <?php if ($successMsg): ?>
            <div class="alert alert-success mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span><?= esc($successMsg) ?></span>
            </div>
        <?php elseif ($rejectMsg): ?>
            <div class="alert alert-error mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span><?= esc($rejectMsg) ?></span>
            </div>
        <?php endif; ?>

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
                    <?php if (!empty($vendors)): ?>
                        <?php foreach ($vendors as $v): ?>
                            <?php
                                $vendorId   = $v['vendor_id'] ?? null;
                                $vendorName = $v['vendor_name'] ?? '-';
                                $status     = $v['status'] ?? 'Rejected';

                                [$badgeClass, $badgeText] = $statusMap[$status] ?? ['badge-error', esc($status)];
                            ?>

                            <tr>
                                <td class="font-medium">
                                    <?= esc($vendorName) ?>
                                </td>

                                <td class="text-center">
                                    <div class="flex justify-center gap-2 flex-wrap">
                                        <?php if ($vendorId !== null): ?>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-warning btn-outline px-3"
                                                data-approve-url="<?= base_url('admin/approved_package/' . $vendorId) ?>"
                                                data-reject-url="<?= base_url('admin/reject_package/' . $vendorId) ?>"
                                                onclick="openUpdateModal(this)">
                                                Approved
                                            </button>
                                        <?php else: ?>
                                            <span class="text-xs opacity-60">N/A</span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <span class="badge <?= $badgeClass ?>"><?= esc($badgeText) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3">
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
    function openUpdateModal(button) {
        const approveUrl = button.dataset.approveUrl;
        const rejectUrl  = button.dataset.rejectUrl;

        const approveBtn = document.getElementById('confirmDeleteBtn'); // keep your existing IDs
        const rejectBtn  = document.getElementById('rejectBtn');
        const modal      = document.getElementById('updateModal');

        if (approveBtn) approveBtn.href = approveUrl;
        if (rejectBtn)  rejectBtn.href  = rejectUrl;
        if (modal)      modal.showModal();
    }
</script>

<?= $this->endSection() ?>
