<?= $this->extend('vendor/vendor_dashboard') ?>
<?= $this->section('content') ?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="bg-white p-6 rounded shadow" id="bookingTableSection">

    <h2 class="text-xl font-bold mb-4">Product List</h2>

    <?php
    $totalAmount = 0;
    if (!empty($packages)) {
        foreach ($packages as $p) {
        }
    }
    ?>

    <table class="min-w-full bg-white border border-gray-300 rounded-lg overflow-hidden" id="bookingTable">
        <thead>
            <tr class="bg-gray-200 text-gray-700">
                <th class="px-4 py-2 border">Package Name</th>
                <th class="px-4 py-2 border">Price</th>
                <th class="px-4 py-2 border">Itinerary</th>
                <th class="px-4 py-2 border">What Included</th>
                <th class="px-4 py-2 border">Locations</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($packages)): ?>
                <?php foreach ($packages as $index => $p): ?>
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-2 border">
                            <?= esc($p['package_name']) ?>
                        </td>
                        <td class="px-4 py-2 border">
                            <?= esc($p['price']) ?>
                        </td>
                        <td class="px-4 py-2 border">
                            <?php
                            $itinerary = json_decode($p['itinerary'], true);
                            ?>
                            <?php if (!empty($itinerary)): ?>
                                <?php foreach ($itinerary as $item): ?>
                                    <li class="m-2"><?= esc($item) ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="italic text-gray-400 m-2">No itinerary</li>
                            <?php endif; ?>

                        </td>
                        <td class="px-4 py-2 border">
                            <?php
                            $what_included = json_decode($p['what_included'], true);
                            ?>
                            <?php if (!empty($what_included)): ?>
                                <?php foreach ($what_included as $item): ?>
                                    <li class="m-2"><?= esc($item) ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="italic text-gray-400 m-2">No itinerary</li>
                            <?php endif; ?>

                        </td>
                        <td class="px-4 py-2 border">
                            <?php
                            $locations = json_decode($p['locations'], true);
                            ?>
                            <?php if (!empty($locations)): ?>
                                <?php foreach ($locations as $item): ?>
                                    <li class="m-2"><?= esc($item) ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="italic text-gray-400 m-2">No itinerary</li>
                            <?php endif; ?>

                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center p-4 text-gray-500">
                        No Packages found
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<?= $this->endSection() ?>