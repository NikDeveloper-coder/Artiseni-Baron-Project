<?= $this->extend('admin/admin_dashboard') ?>
<?= $this->section('content') ?>

<table class="min-w-full bg-white shadow rounded border">
  <thead class="bg-gray-200">
    <tr>
      <th class="border p-2">ID</th>
      <th class="border p-2">Name</th>
      <th class="border p-2">Description</th>
      <th class="border p-2">Price</th>
      <th class="border p-2">Status</th>
      <th class="border p-2">Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($packages as $package): ?>
    <tr class="hover:bg-gray-100">
      <td class="border p-2"><?= $package['package_id'] ?></td>
      <td class="border p-2"><?= $package['package_name'] ?></td>
      <td class="border p-2"><?= $package['description'] ?></td>
      <td class="border p-2"><?= $package['price_per_person'] ?></td>
      <td class="border p-2"><?= $package['status'] ?></td>
      <td class="border p-2 flex space-x-2">
        <?php if($package['status'] !== 'approved'): ?>
          <a href="<?= site_url('/admin/approvePackage/'.$package['package_id']) ?>" class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600">Approve</a>
        <?php endif; ?>
        <?php if($package['status'] !== 'rejected'): ?>
          <a href="<?= site_url('/admin/rejectPackage/'.$package['package_id']) ?>" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Reject</a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?= $this->endSection() ?>
