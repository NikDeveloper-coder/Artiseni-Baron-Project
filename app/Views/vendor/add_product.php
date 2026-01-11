<?= $this->extend('vendor/vendor_dashboard') ?>
<?= $this->section('content') ?>

<script src="https://cdn.tailwindcss.com"></script>

<div class="py-8 px-4 mx-auto max-w-2xl lg:py-16">
    <h2 class="mb-4 text-xl font-bold text-gray-900">Add a New Product</h2>

    <form method="post" action="<?= base_url('vendor/save_product') ?>" class="space-y-4">
        <?= csrf_field() ?>

        <!-- Product Name -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">
                Product Name
            </label>
            <input
                type="text"
                name="package_name"
                id="package_name"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 focus:ring-black focus:border-black"
                placeholder="Type product name"
                required
            >
        </div>

        <!-- Price -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">
                Price (RM)
            </label>
            <input
                type="number"
                name="price"
                id="price"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 focus:ring-black focus:border-black"
                placeholder="29.99"
                required
            >
        </div>

        <!-- Itinerary -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">
                Itinerary
            </label>
            <textarea
                name="itinerary"
                id="itinerary"
                rows="5"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 focus:ring-black focus:border-black"
                placeholder="Day 1, Day 2, activities..."
                required
            ></textarea>
        </div>

        <!-- What Included -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">
                What Is Included
            </label>
            <textarea
                name="what_included"
                id="what_included"
                rows="5"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 focus:ring-black focus:border-black"
                placeholder="Hotel, transport, meals..."
                required
            ></textarea>
        </div>

        <!-- Locations -->
        <div>
            <label class="block mb-2 text-sm font-medium text-gray-900">
                Locations
            </label>
            <input
                name="locations"
                type="text"
                id="locations"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 focus:ring-black focus:border-black"
                placeholder="Kuala Terengganu, Redang Island..."
                required
            ></input>
        </div>

        <!-- Submit -->
        <button
            type="submit"
            class="inline-flex items-center px-6 py-2.5 text-sm font-medium text-white bg-black rounded-lg hover:bg-gray-800"
        >
            Add Product
        </button>

    </form>
</div>

<?= $this->endSection() ?>
