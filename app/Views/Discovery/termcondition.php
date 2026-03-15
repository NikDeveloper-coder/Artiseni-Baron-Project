<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-linear-to-b from-white via-white to-blue-50 text-gray-800">

    <?php
    // Real content data
    $termsContent = [
        'outdoor_title' => 'Outdoor Activities & Tour Policies',
        'privacy_title' => 'Privacy Policy',
        'tour_packages' => [
            'pickup_times' => 'Set on website and subject to change.',
            'destinations' => 'Clearly outlined for each tour.',
            'booking_cutoff' => 'After 10:30 PM processed next day.'
        ],
        'payment' => 'Full payment required during booking.',
        'refund' => 'All bookings are non-refundable.',
        'contact_email' => 'cuticutibaron@gmail.com'
    ];
    ?>

    <!-- Header with skeleton (hidden by default, shown during loading) -->
    <header class="bg-blue-900 text-white py-16 shadow-xl relative">
        <!-- Skeleton Header (hidden by default, shown during loading) -->
        <div class="skeleton-header absolute inset-0 flex items-center justify-center bg-blue-900 hidden">
            <div class="max-w-4xl mx-auto text-center px-6 w-full animate-pulse">
                <div class="h-10 bg-blue-700 rounded-full w-64 mx-auto mb-4"></div>
                <div class="h-6 bg-blue-700 rounded-full w-3/4 mx-auto"></div>
                <div class="h-6 bg-blue-700 rounded-full w-2/3 mx-auto mt-2"></div>
            </div>
        </div>
        
        <!-- Real Header -->
        <div class="real-header max-w-4xl mx-auto text-center px-6">
            <h1 class="text-4xl font-extrabold mb-4">Terms & Conditions</h1>
            <p class="text-lg font-medium leading-relaxed">
                Welcome to our Terms & Conditions. Please read the following details carefully as it governs your use of our services and bookings.
            </p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-10 space-y-12">

        <!-- Outdoor Activities Section with skeleton -->
        <section class="bg-white rounded-2xl shadow-lg p-8 border-2 border-blue-200 relative">
            <!-- Skeleton Outdoor Activities (hidden by default, shown during loading) -->
            <div class="skeleton-outdoor absolute inset-0 bg-white rounded-2xl p-8 hidden">
                <div class="animate-pulse">
                    <div class="h-8 bg-gray-300 rounded-full w-3/4 mb-6"></div> <!-- Section Title -->
                    
                    <div class="space-y-6">
                        <div>
                            <div class="h-6 bg-gray-300 rounded-full w-1/2 mb-3"></div> <!-- Subtitle -->
                            <div class="space-y-2">
                                <div class="h-4 bg-gray-200 rounded-full w-full"></div>
                                <div class="h-4 bg-gray-200 rounded-full w-5/6"></div>
                                <div class="h-4 bg-gray-200 rounded-full w-4/6"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="h-6 bg-gray-300 rounded-full w-1/3 mb-3"></div> <!-- Subtitle -->
                            <div class="h-4 bg-gray-200 rounded-full w-full"></div>
                        </div>
                        
                        <div>
                            <div class="h-6 bg-gray-300 rounded-full w-1/3 mb-3"></div> <!-- Subtitle -->
                            <div class="space-y-2">
                                <div class="h-4 bg-gray-200 rounded-full w-full"></div>
                                <div class="h-4 bg-gray-200 rounded-full w-5/6"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="h-6 bg-gray-300 rounded-full w-1/4 mb-3"></div> <!-- Subtitle -->
                            <div class="h-4 bg-gray-200 rounded-full w-2/3"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Real Outdoor Activities Content -->
            <div class="real-outdoor">
                <h2 class="text-2xl font-bold text-blue-800 mb-4"><?= $termsContent['outdoor_title'] ?></h2>

                <div class="space-y-6">
                    <div>
                        <h3 class="text-xl font-semibold text-blue-800">Tour Packages</h3>
                        <ul class="list-disc list-inside space-y-1 mt-2 text-gray-700">
                            <li><b>Pick-Up Times</b>: <?= $termsContent['tour_packages']['pickup_times'] ?></li>
                            <li><b>Destinations</b>: <?= $termsContent['tour_packages']['destinations'] ?></li>
                            <li><b>Booking Cut-Off</b>: <?= $termsContent['tour_packages']['booking_cutoff'] ?></li>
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
                            <a href="mailto:<?= $termsContent['contact_email'] ?>" class="text-blue-800 underline"><?= $termsContent['contact_email'] ?></a>.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Privacy Policy Section with skeleton -->
        <section class="bg-white rounded-2xl shadow-lg p-8 border-2 border-blue-200 relative">
            <!-- Skeleton Privacy Policy (hidden by default, shown during loading) -->
            <div class="skeleton-privacy absolute inset-0 bg-white rounded-2xl p-8 hidden">
                <div class="animate-pulse">
                    <div class="h-8 bg-gray-300 rounded-full w-1/2 mb-6"></div> 
                    
                    <div class="space-y-6">
                        <div>
                            <div class="h-6 bg-gray-300 rounded-full w-2/5 mb-3"></div> 
                            <div class="h-4 bg-gray-200 rounded-full w-full"></div>
                            <div class="h-4 bg-gray-200 rounded-full w-5/6 mt-1"></div>
                        </div>
                        
                        <div>
                            <div class="h-6 bg-gray-300 rounded-full w-1/3 mb-3"></div>
                            <div class="h-4 bg-gray-200 rounded-full w-full"></div>
                            <div class="space-y-1 mt-2">
                                <div class="h-3 bg-gray-200 rounded-full w-3/4"></div>
                                <div class="h-3 bg-gray-200 rounded-full w-2/3"></div>
                                <div class="h-3 bg-gray-200 rounded-full w-4/5"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="h-6 bg-gray-300 rounded-full w-1/3 mb-3"></div>
                            <div class="h-4 bg-gray-200 rounded-full w-full"></div>
                            <div class="h-4 bg-gray-200 rounded-full w-11/12 mt-1"></div>
                        </div>
                        
                        <div>
                            <div class="h-6 bg-gray-300 rounded-full w-2/5 mb-3"></div> 
                            <div class="h-4 bg-gray-200 rounded-full w-full"></div>
                        </div>
                        
                        <div>
                            <div class="h-6 bg-gray-300 rounded-full w-1/4 mb-3"></div> 
                            <div class="h-4 bg-gray-200 rounded-full w-2/3"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Real Privacy Policy Content -->
            <div class="real-privacy">
                <h2 class="text-2xl font-bold text-blue-900 mb-4"><?= $termsContent['privacy_title'] ?></h2>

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