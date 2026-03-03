<?php
$page = $page ?? 'default';

switch ($page) {
    case 'main':
?>
        <footer
            id="footer"
            class="text-white text-center text-sm py-6"
            data-aos="fade-down"
            style="background: #023e8a">

            <div class="mx-auto w-full max-w-7xl px-4 py-4 lg:py-2 justify-center items-center">
                <div class="w-full flex justify-center">

                    <div
                        class="grid grid-cols-1 md:grid-cols-[auto_auto]
         items-center justify-center
         gap-6 md:gap-2
         text-center md:pl-10">

                        <!-- LOGO -->
                        <div class="flex items-left justify-left">
                            <img
                                src="<?= base_url('assets/images/png/Logo CCB/CCB_White_NEW.png') ?>"
                                class="h-40 -translate-y-4 md:-ml-12"
                                alt="CCB Logo" />
                        </div>

                        <!-- LINKS -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-8 sm:gap-6 justify-center">

                            <!-- LINKS -->
                            <div>
                                <h2 class="mb-6 text-sm font-semibold uppercase border-b border-white pb-1">
                                    Links
                                </h2>
                                <ul class="text-gray-300 font-medium">
                                    <li class="mb-4">
                                        <a href="<?= base_url('/') ?>" class="hover:underline hover:text-white">
                                            Home
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= site_url('packageBooking') ?>" class="hover:underline hover:text-white">
                                            Book Now
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <!-- FOLLOW US -->
                            <div>
                                <h2 class="mb-6 text-sm font-semibold uppercase border-b border-white pb-1">
                                    Follow us
                                </h2>
                                <ul class="text-gray-300 font-medium">
                                    <li class="mb-4">
                                        <a href="<?= $social_media['facebook'] ?? 'https://www.facebook.com/malibestresort' ?>"
                                            class="hover:underline hover:text-white">
                                            Facebook
                                        </a>
                                    </li>
                                    <li>
                                        <a href="<?= $social_media['instagram'] ?? 'https://www.instagram.com/malibestresort' ?>"
                                            class="hover:underline hover:text-white">
                                            Instagram
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <!-- CONTACT -->
                            <div class>
                                <h2
                                    class="mb-6 text-sm font-semibold uppercase
                 inline-block border-b border-white pb-1 w-48">
                                    Contact
                                </h2>
                                <ul class="text-gray-300 font-medium">
                                    <li class="mb-4">
                                        <a href="#" class="hover:underline hover:text-white">Whatsapp</a>
                                    </li>
                                    <li class="mb-8">
                                        <a href="#" class="hover:underline hover:text-white">Email</a>
                                    </li>
                                </ul>
                            </div>

                            <!-- TERMS & CONDITIONS -->
                            <div class>
                                <h2
                                    class="mb-6 text-sm font-semibold uppercase
                 inline-block border-b border-white pb-1 w-48">
                                    Terms & Conditions
                                </h2>
                                <ul class="text-gray-300 font-medium">
                                    <li class="mb-4">
                                        <a href="<?= site_url('terms') ?>" class="hover:underline hover:text-white">Terms & Conditions</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>



                <!-- PAYMENT METHOD -->
                <div class="max-w-8xl mx-auto">
                    <h2 class="mb-8 text-center text-sm font-semibold uppercase border-b border-white pb-1">
                        Payment Methods
                    </h2>

                    <div class="flex flex-wrap justify-center gap-6 mt-4">
                        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/FPX.png') ?>" class="h-12 rounded-lg" alt="FPX">
                        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/MAYBANKQRPAY.png') ?>" class="h-12 rounded-lg" alt="Maybank QRPay">
                        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/TNG.png') ?>" class="h-12 rounded-lg" alt="TNG">
                        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/BOOST.png') ?>" class="h-12 rounded-lg" alt="Boost">
                        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/GRABPAY.png') ?>" class="h-12 rounded-lg" alt="GrabPay">
                        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/PAYLATERGRAB.png') ?>" class="h-12 rounded-lg" alt="Grab PayLater">
                        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/SHOPEEPAY.png') ?>" class="h-12 rounded-lg" alt="ShopeePay">
                        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/MASTERCARD.png') ?>" class="h-12 rounded-lg" alt="Mastercard">
                        <img src="<?= base_url('assets/images/png/LogoPaymentMethod/VISA.png') ?>" class="h-12 rounded-lg" alt="Visa">
                    </div>
                </div>



                <hr
                    class="my-6 border-gray-200 sm:mx-auto dark:border-white lg:my-8" />

                <div
                    class="sm:flex sm:items-center sm:justify-between text-gray-300 text-xs leading-tight">
                    <!-- Logo + Company Info -->
                    <div class="flex flex-col items-center sm:items-start mb-4 sm:mb-0">
                        <img
                            src="<?= base_url('assets/images/png/Logo CCB/De Baron Holiday.png') ?>"
                            alt="Cuti Cuti Baron Logo"
                            class="h-20 mb-2" />

                        <span class="text-center sm:text-left block">
                            Operated by:<br />
                            DE BARON HOLIDAYS SDN BHD<br />
                            855648-A (KPL/LN 6195)<br />
                        </span>
                    </div>
                    <div class="flex justify-center mt-4 sm:justify-start sm:mt-0">
                        <a href="<?= $social_media['facebook'] ?? 'https://www.facebook.com/malibestresort/' ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <img src="<?= base_url('assets/images/png/link/Facebook.png') ?>" alt="Facebook" class="w-16 h-12 hover:opacity-80" />
                        </a>

                        <a href="<?= $social_media['tiktok'] ?? 'https://www.tiktok.com/@malibestresort' ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                            <img src="<?= base_url('assets/images/png/link/Tiktok.png') ?>" alt="TikTok" class="w-16 h-12 hover:opacity-80" />
                        </a>

                        <a href="<?= $social_media['instagram'] ?? 'https://www.instagram.com/malibestresort/' ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <img src="<?= base_url('assets/images/png/link/Instagram.png') ?>" alt="Instagram" class="w-16 h-12 hover:opacity-80" />
                        </a>

                        <a href="<?= $social_media['youtube'] ?? 'https://www.youtube.com/@malibestresort3930' ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                            <img src="<?= base_url('assets/images/png/link/Youtube.png') ?>" alt="YouTube" class="w-16 h-12 hover:opacity-80" />
                        </a>
                    </div>

                </div>
            </div>
            <div class="mt-auto pt-4">
                <p class="text-center text-xs text-white">
                    © Copyright <?= date('Y') ?> Developed by Artiseni Sdn Bhd
                </p>
            </div>
        </footer>
<?php
        break;
    default:
        # code...
        break;
}

?>