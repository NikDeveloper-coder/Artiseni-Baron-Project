<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TravelLux</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

<!-- Hero Section -->
<section class="bg-teal-600 text-white py-20 px-4">
  <div class="max-w-7xl mx-auto text-center">
    <h1 class="text-5xl font-bold mb-4">Discover Your Perfect Getaway</h1>
    <p class="text-lg mb-8 max-w-2xl mx-auto">
      Explore our handpicked travel packages and exclusive promotions for unforgettable experiences
    </p>
    
    <!-- Search Form -->
    <div class="bg-white/20 backdrop-blur-md rounded-xl p-6 max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
      <div>
        <label class="block mb-1">📍 Destination</label>
        <input type="text" placeholder="Where to?" class="w-full rounded-lg px-3 py-2 text-black">
      </div>
      <div>
        <label class="block mb-1">📅 Check-in</label>
        <input type="date" class="w-full rounded-lg px-3 py-2 text-black">
      </div>
      <div>
        <label class="block mb-1">📅 Check-out</label>
        <input type="date" class="w-full rounded-lg px-3 py-2 text-black">
      </div>
      <div>
        <label class="block mb-1">👥 Guests</label>
        <select class="w-full rounded-lg px-3 py-2 text-black">
          <option value="">How many?</option>
          <option value="1">1 Guest</option>
          <option value="2">2 Guests</option>
          <option value="3">3 Guests</option>
          <option value="4">4 Guests</option>
          <option value="5+">5+ Guests</option>
        </select>
      </div>
      <div class="md:col-span-4 mt-4">
        <button class="w-full bg-teal-700 hover:bg-teal-800 px-6 py-3 rounded-lg font-semibold flex items-center justify-center gap-2">
          🔍 Search Packages
        </button>
      </div>
    </div>
  </div>
</section>

<!-- Special Promotions -->
<section class="py-12 text-center">
  <span class="inline-block bg-orange-500 text-white px-4 py-1 rounded-full mb-4">🔥 Special Promotions</span>
  <h2 class="text-3xl font-bold mb-2">Limited Time Offers</h2>
  <p class="text-gray-600 mb-8">Don't miss these exclusive deals on our most popular travel packages</p>

  <!-- Travel Packages Grid -->
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 px-4">
    <!-- Card 1 -->
    <div class="bg-white rounded-xl shadow hover:shadow-lg transition duration-300 overflow-hidden">
      <div class="relative">
        <img src="https://source.unsplash.com/400x250/?beach" alt="Tropical Paradise" class="w-full h-48 object-cover">
        <span class="absolute top-4 left-4 bg-red-500 text-white text-xs px-3 py-1 rounded-full">25% OFF</span>
        <span class="absolute top-4 right-4 bg-white/90 px-2 py-1 rounded-lg flex items-center text-sm">
          ⭐ 4.9 (247)
        </span>
      </div>
      <div class="p-6 text-left">
        <h3 class="font-bold text-lg mb-1 text-teal-600">Tropical Paradise Escape</h3>
        <p class="text-gray-500 text-sm mb-3">📍 Maldives</p>
        <div class="flex gap-4 text-gray-500 text-sm mb-3">
          <span>📅 7 days / 6 nights</span>
          <span>👥 Up to 4 people</span>
        </div>
        <ul class="text-gray-500 text-sm mb-4 space-y-1">
          <li>• Overwater villa accommodation</li>
          <li>• All-inclusive meals & drinks</li>
          <li>• Snorkeling & diving excursions</li>
        </ul>
        <div class="flex justify-between items-center border-t border-gray-200 pt-4">
          <div>
            <span class="line-through text-gray-400 mr-2">$3299</span>
            <span class="font-bold text-teal-600">$2499</span> per person
          </div>
          <button class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">Book Now</button>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="bg-white rounded-xl shadow hover:shadow-lg transition duration-300 overflow-hidden">
      <div class="relative">
        <img src="https://source.unsplash.com/400x250/?mountain" alt="Alpine Adventure" class="w-full h-48 object-cover">
        <span class="absolute top-4 left-4 bg-orange-500 text-white text-xs px-3 py-1 rounded-full">Early Bird</span>
        <span class="absolute top-4 right-4 bg-white/90 px-2 py-1 rounded-lg flex items-center text-sm">
          ⭐ 4.8 (156)
        </span>
      </div>
      <div class="p-6 text-left">
        <h3 class="font-bold text-lg mb-1 text-teal-600">Alpine Adventure Retreat</h3>
        <p class="text-gray-500 text-sm mb-3">📍 Swiss Alps</p>
        <div class="flex gap-4 text-gray-500 text-sm mb-3">
          <span>📅 5 days / 4 nights</span>
          <span>👥 Up to 8 people</span>
        </div>
        <ul class="text-gray-500 text-sm mb-4 space-y-1">
          <li>• Mountain lodge accommodation</li>
          <li>• Guided hiking & climbing</li>
          <li>• Scenic cable car rides</li>
        </ul>
        <div class="flex justify-between items-center border-t border-gray-200 pt-4">
          <div>
            <span class="line-through text-gray-400 mr-2">$2799</span>
            <span class="font-bold text-teal-600">$2199</span> per person
          </div>
          <button class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">Book Now</button>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="bg-white rounded-xl shadow hover:shadow-lg transition duration-300 overflow-hidden">
      <div class="relative">
        <img src="https://source.unsplash.com/400x250/?lake,mountains" alt="Mountain & Lake Adventure" class="w-full h-48 object-cover">
        <span class="absolute top-4 left-4 bg-red-500 text-white text-xs px-3 py-1 rounded-full">Limited Time</span>
        <span class="absolute top-4 right-4 bg-white/90 px-2 py-1 rounded-lg flex items-center text-sm">
          ⭐ 4.6 (134)
        </span>
      </div>
      <div class="p-6 text-left">
        <h3 class="font-bold text-lg mb-1 text-teal-600">Mountain & Lake Adventure</h3>
        <p class="text-gray-500 text-sm mb-3">📍 Canadian Rockies</p>
        <div class="flex gap-4 text-gray-500 text-sm mb-3">
          <span>📅 7 days / 6 nights</span>
          <span>👥 Up to 6 people</span>
        </div>
        <ul class="text-gray-500 text-sm mb-4 space-y-1">
          <li>• Luxury mountain lodges</li>
          <li>• Wildlife safari tours</li>
          <li>• Canoeing & fishing</li>
        </ul>
        <div class="flex justify-between items-center border-t border-gray-200 pt-4">
          <div>
            <span class="line-through text-gray-400 mr-2">$2999</span>
            <span class="font-bold text-teal-600">$2399</span> per person
          </div>
          <button class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">Book Now</button>
        </div>
      </div>
    </div>

  </div>
</section>

<section class="py-12 text-center">
  <span class="inline-block bg-orange-500 text-white px-4 py-1 rounded-full mb-4">🔥 Special Promotions</span>
  <h2 class="text-3xl font-bold mb-2">Limited Time Offers</h2>
  <p class="text-gray-600 mb-8">Don't miss these exclusive deals on our most popular travel packages</p>

  <!-- Travel Packages Grid -->
  <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 px-4">
    <!-- Card 1 -->
    <div class="bg-white rounded-xl shadow hover:shadow-lg transition duration-300 overflow-hidden">
      <div class="relative">
        <img src="https://source.unsplash.com/400x250/?beach" alt="Tropical Paradise" class="w-full h-48 object-cover">
        <span class="absolute top-4 left-4 bg-red-500 text-white text-xs px-3 py-1 rounded-full">25% OFF</span>
        <span class="absolute top-4 right-4 bg-white/90 px-2 py-1 rounded-lg flex items-center text-sm">
          ⭐ 4.9 (247)
        </span>
      </div>
      <div class="p-6 text-left">
        <h3 class="font-bold text-lg mb-1 text-teal-600">Tropical Paradise Escape</h3>
        <p class="text-gray-500 text-sm mb-3">📍 Maldives</p>
        <div class="flex gap-4 text-gray-500 text-sm mb-3">
          <span>📅 7 days / 6 nights</span>
          <span>👥 Up to 4 people</span>
        </div>
        <ul class="text-gray-500 text-sm mb-4 space-y-1">
          <li>• Overwater villa accommodation</li>
          <li>• All-inclusive meals & drinks</li>
          <li>• Snorkeling & diving excursions</li>
        </ul>
        <div class="flex justify-between items-center border-t border-gray-200 pt-4">
          <div>
            <span class="line-through text-gray-400 mr-2">$3299</span>
            <span class="font-bold text-teal-600">$2499</span> per person
          </div>
          <button class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">Book Now</button>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="bg-white rounded-xl shadow hover:shadow-lg transition duration-300 overflow-hidden">
      <div class="relative">
        <img src="https://source.unsplash.com/400x250/?mountain" alt="Alpine Adventure" class="w-full h-48 object-cover">
        <span class="absolute top-4 left-4 bg-orange-500 text-white text-xs px-3 py-1 rounded-full">Early Bird</span>
        <span class="absolute top-4 right-4 bg-white/90 px-2 py-1 rounded-lg flex items-center text-sm">
          ⭐ 4.8 (156)
        </span>
      </div>
      <div class="p-6 text-left">
        <h3 class="font-bold text-lg mb-1 text-teal-600">Alpine Adventure Retreat</h3>
        <p class="text-gray-500 text-sm mb-3">📍 Swiss Alps</p>
        <div class="flex gap-4 text-gray-500 text-sm mb-3">
          <span>📅 5 days / 4 nights</span>
          <span>👥 Up to 8 people</span>
        </div>
        <ul class="text-gray-500 text-sm mb-4 space-y-1">
          <li>• Mountain lodge accommodation</li>
          <li>• Guided hiking & climbing</li>
          <li>• Scenic cable car rides</li>
        </ul>
        <div class="flex justify-between items-center border-t border-gray-200 pt-4">
          <div>
            <span class="line-through text-gray-400 mr-2">$2799</span>
            <span class="font-bold text-teal-600">$2199</span> per person
          </div>
          <button class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">Book Now</button>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="bg-white rounded-xl shadow hover:shadow-lg transition duration-300 overflow-hidden">
      <div class="relative">
        <img src="https://source.unsplash.com/400x250/?lake,mountains" alt="Mountain & Lake Adventure" class="w-full h-48 object-cover">
        <span class="absolute top-4 left-4 bg-red-500 text-white text-xs px-3 py-1 rounded-full">Limited Time</span>
        <span class="absolute top-4 right-4 bg-white/90 px-2 py-1 rounded-lg flex items-center text-sm">
          ⭐ 4.6 (134)
        </span>
      </div>
      <div class="p-6 text-left">
        <h3 class="font-bold text-lg mb-1 text-teal-600">Mountain & Lake Adventure</h3>
        <p class="text-gray-500 text-sm mb-3">📍 Canadian Rockies</p>
        <div class="flex gap-4 text-gray-500 text-sm mb-3">
          <span>📅 7 days / 6 nights</span>
          <span>👥 Up to 6 people</span>
        </div>
        <ul class="text-gray-500 text-sm mb-4 space-y-1">
          <li>• Luxury mountain lodges</li>
          <li>• Wildlife safari tours</li>
          <li>• Canoeing & fishing</li>
        </ul>
        <div class="flex justify-between items-center border-t border-gray-200 pt-4">
          <div>
            <span class="line-through text-gray-400 mr-2">$2999</span>
            <span class="font-bold text-teal-600">$2399</span> per person
          </div>
          <button class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition">Book Now</button>
        </div>
      </div>
    </div>

  </div>
</section>

</body>
</html>
