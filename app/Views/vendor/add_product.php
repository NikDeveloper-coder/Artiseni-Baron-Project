<?= $this->extend('vendor/vendor_dashboard') ?>
<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto">

    <!-- Page header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Add New Package</h1>
        <p class="text-sm opacity-70">
            Create a new travel package. Each line in textarea will be saved as a list.
        </p>
    </div>

    <!-- Card -->
    <div class="card bg-base-100 border border-base-300 shadow-sm">
        <div class="card-body">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span><?= esc(session()->getFlashdata('success')) ?></span>
                </div>
            <?php elseif (session()->getFlashdata('failed')): ?>
                <div class="alert alert-error">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span><?= esc(session()->getFlashdata('failed')) ?></span>
                </div>
            <?php endif; ?>


            <form method="post" action="<?= base_url('vendor/save_product') ?>" class="space-y-5">
                <?= csrf_field() ?>

                <!-- Package Name -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Package Name</span>
                    </label>
                    <input
                        type="text"
                        name="package_name"
                        class="input input-bordered"
                        placeholder="Example: Terengganu Island Getaway"
                        required>
                </div>

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Package Description (OPTIONAL)</span>
                    </label>
                    <input
                        type="text"
                        name="package_description"
                        class="input input-bordered"
                        placeholder="Example: Terengganu Island Getaway">
                </div>

                <!-- Price -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Price (RM)</span>
                    </label>
                    <input
                        type="number"
                        name="price"
                        class="input input-bordered"
                        placeholder="299.00"
                        required>
                </div>
                    <!-- Type Price -->
                    <div class="form-control w-full">
                        <input type="checkbox" name="type_price" id="typePriceCheck"">Check if the price is static for one package
                    </div>

                <label class="flex items-center space-x-2 cursor-pointer">
                    <input type="checkbox" class="w-5 h-5 bg-gray-100 border-gray-300 rounded-full">
                    <span>Rounded checkbox</span>
                </label>

                <!-- Itinerary -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Itinerary</span>
                    </label>
                    <textarea
                        name="itinerary"
                        rows="5"
                        class="textarea textarea-bordered"
                        placeholder="Day 1: Arrival&#10;Day 2: Island hopping&#10;Day 3: Checkout"
                        required></textarea>
                    <label class="label">
                        <span class="label-text-alt opacity-70">
                            One item per line
                        </span>
                    </label>
                </div>

                <!-- What Included -->
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">What Is Includeds</span>
                    </label>
                    <textarea
                        name="what_included"
                        rows="4"
                        class="textarea textarea-bordered"
                        placeholder="Hotel accommodation&#10;Boat transfer&#10;Meals"
                        required></textarea>
                    <label class="label">
                        <span class="label-text-alt opacity-70">
                            One item per line
                        </span>
                    </label>
                </div>

                <!--Add time (Optional) -->
                <div class="form-control w-full">
                    <label>
                        <input type="checkbox" id="myCheck" onclick="toggleCard()">
                        <span class="label-text font-medium">Add time? (Optional)</span>
                    </label>

                    <!-- Content Hidden by default -->
                    <div id="text" style="display: none; margin-top:15px;">
                        <span class="label-text font-medium">Instruction here</span>

                        <!-- Container for time inputs -->
                        <div id="timeContainer"></div>

                        <!-- Add button -->
                        <button class="btn btn-outline" type="button" onclick="addTimeBox()"
                            style="margin-top:10px; padding:5px 10px;">
                            + Add Time
                        </button>


                    </div>

                    <script>
                        var checkBox = document.getElementById("myCheck");
                        var text = document.getElementById("text");

                        checkBox.addEventListener("change", function() {
                            text.style.display = this.checked ? "block" : "none";
                        });

                        // Add new time input
                        function addTimeBox() {

                            var container = document.getElementById("timeContainer");

                            // Create wrapper div
                            var div = document.createElement("div");
                            div.style.marginTop = "8px";

                            // Create time input
                            var input = document.createElement("input");
                            input.type = "time";
                            input.name = "time[]"; // important for PHP array
                            input.required = true;

                            //styling
                            input.style.marginTop = "10px";
                            input.style.padding = "5px 10px";
                            input.className = "border-b-2 border-b-blue-400 bg-blue-100 rounded outline-none";

                            div.appendChild(input);
                            container.appendChild(div);
                        }
                    </script>
                </div>


                <!-- Locations -->
                <div class="form-control w-full">
                    <label class="label">
                        <span class="label-text font-medium">Location URL</span>
                    </label>

                    <div class="input input-bordered flex items-center gap-2 validator">
                        <svg class="h-4 w-4 opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <g
                                stroke-linejoin="round"
                                stroke-linecap="round"
                                stroke-width="2.5"
                                fill="none"
                                stroke="currentColor">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                            </g>
                        </svg>

                        <input
                            name="locations"
                            type="url"
                            class="grow"
                            required
                            placeholder="https://maps.google.com/..."
                            pattern="https?://.+"
                            title="Must be a valid URL (https://)" />
                    </div>

                    <label class="label">
                        <span class="label-text-alt text-error validator-hint">
                            Must be a valid URL
                        </span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="flex gap-3 justify-end pt-4">
                    <button type="submit" class="btn btn-primary">
                        Save Package
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>