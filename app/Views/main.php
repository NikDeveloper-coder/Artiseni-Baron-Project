<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Booking Page - Dark Blue Theme</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    html { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, 'Helvetica Neue', Arial, 'Noto Sans'; }
  </style>
</head>
<body class="min-h-screen bg-blue-950 text-white">

  <!-- Nav -->
  <header class="sticky top-0 z-40 backdrop-blur bg-blue-900/80 border-b border-blue-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      <a href="#" class="flex items-center gap-2 font-semibold text-white">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-blue-800 text-white font-bold">BK</span>
        <span>BookIt</span>
      </a>
      <nav class="hidden md:flex items-center gap-6 text-sm text-white">
        <a class="hover:text-blue-300" href="#how">How it works</a>
        <a class="hover:text-blue-300" href="#packages">Packages</a>
        <a class="hover:text-blue-300" href="#faq">FAQ</a>
      </nav>
      <button class="md:hidden inline-flex items-center justify-center h-10 w-10 rounded-xl border border-blue-800 text-white">☰</button>
    </div>
  </header>

  <!-- Hero -->
  <section class="relative overflow-hidden">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid lg:grid-cols-2 gap-10 items-center">
      <div class="space-y-6">
        <div class="inline-flex items-center gap-2 rounded-full border border-blue-800 bg-blue-900 px-3 py-1 text-xs text-white">
          ✨ Easy • Fast • All-in-one
        </div>
        <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight tracking-tight">Plan & book your next adventure in minutes</h1>
        <p class="max-w-prose">Pick your dates, choose a package, add extras, and you're done. No fuss—just good trips.</p>
        <ul class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm text-white">
          <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-blue-300"></span> Best-price guarantee</li>
          <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-blue-300"></span> Instant confirmation</li>
          <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-blue-300"></span> 24/7 support</li>
        </ul>
      </div>
      <!-- Booking Card Placeholder -->
    </div>
  </section>

  <!-- How it works -->
  <section id="how" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14">
    <h3 class="text-2xl font-bold mb-8">How it works</h3>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="rounded-3xl p-6 bg-blue-900 border border-blue-800 shadow-sm">
        <div class="text-3xl font-extrabold">1</div>
        <p class="mt-2 font-semibold">Choose destination</p>
        <p class="text-sm">Browse places and pick a package that fits your style.</p>
      </div>
      <div class="rounded-3xl p-6 bg-blue-900 border border-blue-800 shadow-sm">
        <div class="text-3xl font-extrabold">2</div>
        <p class="mt-2 font-semibold">Set dates & guests</p>
        <p class="text-sm">Pick check-in/out and number of travelers.</p>
      </div>
      <div class="rounded-3xl p-6 bg-blue-900 border border-blue-800 shadow-sm">
        <div class="text-3xl font-extrabold">3</div>
        <p class="mt-2 font-semibold">Add extras</p>
        <p class="text-sm">Transfers, meals, tours, and more—optional.</p>
      </div>
      <div class="rounded-3xl p-6 bg-blue-900 border border-blue-800 shadow-sm">
        <div class="text-3xl font-extrabold">4</div>
        <p class="mt-2 font-semibold">Confirm & enjoy</p>
        <p class="text-sm">Instant confirmation sent to your email.</p>
      </div>
    </div>
  </section>

  <!-- Packages -->
  <section id="packages" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex items-end justify-between mb-6">
      <h3 class="text-2xl font-bold text-white">Popular packages</h3>
      <a href="#" class="text-blue-300 hover:underline">See all</a>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <!-- Card 1 -->
      <article class="rounded-3xl overflow-hidden bg-blue-900 border border-blue-800 shadow-sm">
        <div class="h-44 bg-cover bg-center" style="background-image:url('https://images.unsplash.com/photo-1547825407-2d060104b8b9?q=80&w=1200&auto=format&fit=crop');"></div>
        <div class="p-5 space-y-3 text-white">
          <div class="flex items-center justify-between">
            <h4 class="font-semibold">Island Hopping</h4>
            <span class="rounded-full text-xs px-2 py-1 bg-blue-800">Best Seller</span>
          </div>
          <p class="text-sm">Half-day boat tour with snorkeling stops.</p>
          <div class="flex items-center justify-between pt-2">
            <div class="text-lg font-bold">RM 199 <span class="text-sm font-normal">/ pax</span></div>
            <button class="rounded-xl border px-3 py-2 text-sm border-blue-800 bg-blue-800 hover:bg-blue-950">Select</button>
          </div>
        </div>
      </article>
            <article class="rounded-3xl overflow-hidden bg-blue-900 border border-blue-800 shadow-sm">
        <div class="h-44 bg-cover bg-center" style="background-image:url('https://images.unsplash.com/photo-1547825407-2d060104b8b9?q=80&w=1200&auto=format&fit=crop');"></div>
        <div class="p-5 space-y-3 text-white">
          <div class="flex items-center justify-between">
            <h4 class="font-semibold">Island Hopping</h4>
            <span class="rounded-full text-xs px-2 py-1 bg-blue-800">Best Seller</span>
          </div>
          <p class="text-sm">Half-day boat tour with snorkeling stops.</p>
          <div class="flex items-center justify-between pt-2">
            <div class="text-lg font-bold">RM 199 <span class="text-sm font-normal">/ pax</span></div>
            <button class="rounded-xl border px-3 py-2 text-sm border-blue-800 bg-blue-800 hover:bg-blue-950">Select</button>
          </div>
        </div>
      </article>
            <article class="rounded-3xl overflow-hidden bg-blue-900 border border-blue-800 shadow-sm">
        <div class="h-44 bg-cover bg-center" style="background-image:url('https://images.unsplash.com/photo-1547825407-2d060104b8b9?q=80&w=1200&auto=format&fit=crop');"></div>
        <div class="p-5 space-y-3 text-white">
          <div class="flex items-center justify-between">
            <h4 class="font-semibold">Island Hopping</h4>
            <span class="rounded-full text-xs px-2 py-1 bg-blue-800">Best Seller</span>
          </div>
          <p class="text-sm">Half-day boat tour with snorkeling stops.</p>
          <div class="flex items-center justify-between pt-2">
            <div class="text-lg font-bold">RM 199 <span class="text-sm font-normal">/ pax</span></div>
            <button class="rounded-xl border px-3 py-2 text-sm border-blue-800 bg-blue-800 hover:bg-blue-950">Select</button>
          </div>
        </div>
      </article>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14">
    <h3 class="text-2xl font-bold mb-6">Frequently asked questions</h3>
    <div class="rounded-3xl border bg-blue-900 border-blue-800 p-6 text-white">
      <details>
        <summary class="cursor-pointer font-semibold">Can I change my dates later?</summary>
        <p class="mt-2 text-sm">Yes, most bookings allow free date changes up to 48 hours before check-in.</p>
      </details>
      <details>
        <summary class="cursor-pointer font-semibold">Do you offer group discounts?</summary>
        <p class="mt-2 text-sm">Groups of 8+ can get special rates. Contact support after selecting your package.</p>
      </details>
      <details>
        <summary class="cursor-pointer font-semibold">Is payment secure?</summary>
        <p class="mt-2 text-sm">We use industry-standard encryption and trusted payment partners.</p>
      </details>
    </div>
  </section>

  <!-- Footer -->
  <footer class="mt-10 border-t border-blue-800 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 grid md:grid-cols-2 gap-6 items-center">
      <p class="text-sm">© 2025 BookIt. All rights reserved.</p>
      <div class="flex md:justify-end gap-4 text-sm">
        <a href="#" class="hover:underline">Terms</a>
        <a href="#" class="hover:underline">Privacy</a>
        <a href="#" class="hover:underline">Support</a>
      </div>
    </div>
  </footer>

</body>
</html>
