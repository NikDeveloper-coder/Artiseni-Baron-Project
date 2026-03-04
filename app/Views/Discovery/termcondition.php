<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF‑8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-linear-to-b from-white via-white to-blue-50 text-gray-800">

    <!-- Header Area -->
    <header class="bg-blue-900 text-white py-16 shadow-xl">
        <div class="max-w-4xl mx-auto text-center px-6">
            <h1 class="text-4xl font-extrabold mb-4">Terms & Conditions</h1>
            <p class="text-lg font-medium leading-relaxed">
                Welcome to our Terms & Conditions. Please read the following details carefully as it governs your use of our services and bookings.
            </p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-6 py-10 space-y-12">

        <!-- Outdoor Activities & Tours -->
        <section class="bg-white rounded-2xl shadow-lg p-8 border-2 border-blue-200">
            <h2 class="text-2xl font-bold text-blue-800 mb-4">Outdoor Activities & Tour Policies</h2>

            <div class="space-y-6">
                <div>
                    <h3 class="text-xl font-semibold text-blue-800">Tour Packages</h3>
                    <ul class="list-disc list-inside space-y-1 mt-2 text-gray-700">
                        <li><b>Pick-Up Times</b>: Set on website and subject to change.</li>
                        <li><b>Destinations</b>: Clearly outlined for each tour.</li>
                        <li><b>Booking Cut-Off</b>: After 10:30 PM processed next day.</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xl font-semibold text-blue-800">Online Payment</h3>
                    <ul class="list-disc list-inside space-y-1 mt-2 text-gray-700">
                        <li><b>Full payment</b> required during booking.</li>
                        <li><b>Processor</b>: Secure payment provider handled by trusted services.</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xl font-semibold text-blue-800">Refund Policy</h3>
                    <ul class="list-disc list-inside space-y-1 mt-2 text-gray-700">
                        <li>All bookings are non-refundable.</li>
                        <li>No refunds for cancellations or no-shows.</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xl font-semibold text-blue-800">Contact Us</h3>
                    <p class="text-gray-700 mt-2">
                        For help with your booking or questions, email
                        <a href="mailto:cuticutibaron@gmail.com" class="text-blue-800 underline">cuticutibaron@gmail.com</a>.
                    </p>
                </div>
            </div>
        </section>


        <!-- Privacy Policy -->
        <section class="bg-white rounded-2xl shadow-lg p-8 border-2 border-blue-200">
            <h2 class="text-2xl font-bold text-blue-900 mb-4">Privacy Policy</h2>

            <div class="space-y-6">
                <div>
                    <h3 class="text-xl font-semibold text-blue-800">Information Collection</h3>
                    <p class="text-gray-700 mt-2 text-justify">
                        We collect information from you when you book a tour on our site.
                        This includes your name, email address, phone number, and payment details.
                    </p>
                </div>

                <div>
                    <h3 class="text-xl font-semibold text-blue-800">Use of Information</h3>
                    <p class="text-gray-700 mt-2">The information we collect is used to:</p>
                    <ul class="list-disc list-inside space-y-1 mt-2 text-gray-700">
                        <li>Process your tour bookings and payments.</li>
                        <li>Send you confirmation emails and pick-up details.</li>
                        <li>Improve our customer service and website experience.</li>
                    </ul>

                </div>

                <div>
                    <h3 class="text-xl font-semibold text-blue-800">Data Protections</h3>
                    <p class="text-gray-700 mt-2 text-justify">
                        We implement a variety of security measures to maintain the safety of your personal information.
                        All sensitive/credit information is transmitted via Secure Socket Layer (SSL) technology and then encrypted
                        into our payment provider's (Billplz) database only to be accessible by those authorized with special access rights to such systems.
                    </p>

                </div>

                <div>
                    <h3 class="text-xl font-semibold text-blue-800">Disclosure to Third Parties</h3>
                    <p class="text-gray-700 mt-2 text-justify">
                        We do not sell, trade, or otherwise transfer your personally identifiable information to outside parties. 
                        This does not include trusted third parties who assist us in operating our website and conducting 
                        our business (such as Billplz for payment processing), so long as those parties agree to keep this information confidential.
                    </p>
                </div>

                <div>
                    <h3 class="text-xl font-semibold text-blue-800">Consent</h3>
                    <p class="text-gray-700 mt-2">
                        By using our site, you consent to our website's privacy policy.
                    </p>
                </div>
            </div>
        </section>


    </main>
    <!-- FOOTER -->
    <section>
        <?= $this->renderSection('content') ?>
        <?= $this->include('footer/footer') ?>
    </section>


</body>

</html>