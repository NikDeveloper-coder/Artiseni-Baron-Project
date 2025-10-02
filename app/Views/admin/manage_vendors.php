<?= $this->extend('admin/admin_dashboard') ?>
<?= $this->section('content') ?>

<table class="min-w-full bg-white shadow rounded border">
  <thead class="bg-gray-200">
    <tr>
      <th class="border p-2">ID</th>
      <th class="border p-2">Name</th>
      <th class="border p-2">Email</th>
      <th class="border p-2">Phone</th>
      <th class="border p-2">Status</th>
      <th class="border p-2">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($vendors as $vendor): ?>
    <tr class="hover:bg-gray-100">
      <td class="border p-2"><?= $vendor['vendor_id'] ?></td>
      <td class="border p-2"><?= $vendor['vendor_name'] ?></td>
      <td class="border p-2"><?= $vendor['email'] ?></td>
      <td class="border p-2"><?= $vendor['phone_number'] ?></td>
      <td class="border p-2"><?= $vendor['status'] ?></td>
      <td class="border p-2 flex space-x-2">
        <?php if($vendor['status'] !== 'verified'): ?>
          <a href="<?= site_url('/admin/approveVendor/'.$vendor['vendor_id']) ?>" class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600">Approve</a>
        <?php endif; ?>
        <?php if($vendor['status'] !== 'rejected'): ?>
          <a href="<?= site_url('/admin/rejectVendor/'.$vendor['vendor_id']) ?>" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Reject</a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?= $this->endSection() ?>
