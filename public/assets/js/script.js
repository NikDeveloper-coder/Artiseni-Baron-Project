AOS.init();

document.addEventListener('DOMContentLoaded', () => {
  // clear old interval if present (prevents duplicates)
  if (window.__mtCarouselInterval) {
    clearInterval(window.__mtCarouselInterval);
  }

  const carousel = document.getElementById('carousel');
  if (!carousel) {
    console.warn('Carousel element (#carousel) not found.');
    return;
  }

  const slides = Array.from(carousel.children);
  const totalSlides = slides.length;
  if (totalSlides === 0) return;

  // ensure slides fill the carousel correctly
  slides.forEach(slide => {
    slide.style.minWidth = '100%';
    slide.style.flexShrink = '0';
  });

  // Visual transition
  carousel.style.transition = 'transform 700ms ease-in-out';

  let index = 0;
  const indicators = Array.from(document.querySelectorAll('.indicator'));

  function updateIndicators() {
    indicators.forEach((btn, i) => {
      if (i === index) {
        btn.classList.add('bg-blue-500');
        btn.classList.remove('bg-white', 'opacity-70');
        btn.setAttribute('aria-current', 'true');
      } else {
        btn.classList.remove('bg-blue-500');
        btn.classList.add('bg-white', 'opacity-70');
        btn.removeAttribute('aria-current');
      }
    });
  }

  function goTo(i) {
    index = ((Number(i) % totalSlides) + totalSlides) % totalSlides; // safe wrap
    carousel.style.transform = `translateX(-${index * 100}%)`;
    updateIndicators();
  }

  // Expose global for inline onclick in indicators
  window.goToSlide = function(i) { goTo(i); resetInterval(); };

  // Add click listeners to indicators
  indicators.forEach((btn, i) => {
    btn.addEventListener('click', (e) => { 
      e.preventDefault(); 
      goTo(i); 
      resetInterval(); 
    });
  });

  function startInterval() {
    clearInterval(window.__mtCarouselInterval);
    window.__mtCarouselInterval = setInterval(() => goTo(index + 1), 4000);
  }

  function resetInterval() {
    clearInterval(window.__mtCarouselInterval);
    startInterval();
  }

  // Pause on hover (wrapper is the parent container with overflow-hidden)
  const wrapper = carousel.parentElement;
  if (wrapper) {
    wrapper.addEventListener('mouseenter', () => clearInterval(window.__mtCarouselInterval));
    wrapper.addEventListener('mouseleave', () => startInterval());
  }

  // Init
  goTo(0);
  startInterval();
});


document.addEventListener("DOMContentLoaded", () => {
  const dateWrapper = document.getElementById("datePickerWrapper");
  const dateInput = document.getElementById("tourDate");
  const btn = document.getElementById("checkAvailability");

  // Calculate "day after tomorrow"
  const today = new Date();
  const minDateObj = new Date(today.getFullYear(), today.getMonth(), today.getDate() + 2);

  // Format yyyy-mm-dd
  const pad = (n) => (n < 10 ? "0" + n : n);
  const minDate = `${minDateObj.getFullYear()}-${pad(minDateObj.getMonth() + 1)}-${pad(minDateObj.getDate())}`;

  // Show date picker after button click
  btn.addEventListener("click", () => {
    if (dateWrapper.classList.contains("hidden")) {
      dateWrapper.classList.remove("hidden");
    }
    dateInput.min = minDate;
    dateInput.value = minDate;
  });

  // Prevent earlier dates manually typed
  dateInput.addEventListener("change", () => {
    if (dateInput.value < minDate) {
      dateInput.value = minDate;
    }
  });
});


  const packages = document.querySelectorAll(".package");
  const totalPriceEl = document.getElementById("totalPrice");

  const itineraryList = document.getElementById("itineraryList"); // UL inside Itinerary
  const itineraryDetails = document.getElementById("itineraryDetails"); // <details> element

  // Included elements
  const includedList = document.getElementById("includedList");
  const includedDetails = document.getElementById("includedDetails");

  const jettyList = document.getElementById("jettyList");
  const jettyDetails = document.getElementById("jettyDetails");

  let selectedPrice = 0;
  let selectedType = ""; // sharing / private
  let quantities = { solo: 0, group24: 0 };

  // Different itineraries for each package
  const itineraries = {
    "sharing-6hr": [
      "Kilim Geoforest Park Icon",
      "River Cruise",
      "Bat Cave",
      "Crocodile Cave",
      "Eagle Watching",
      "Monkey Feeding",
      "Fish Farm",
      "Dangli Island (Fish Feeding)",
      "Private Beach (Swimming)",
      "Lunch at Floating Restaurants",
    ],
    "sharing-night": [
      "Kilim Geoforest Park Icon",
      "River Cruise",
      "Bat Cave",
      "Crocodile Cave",
      "Eagle Watching",
      "Fish Farm",
      "Sunset Watching",
      "Plankton Session",
      "Casual BBQ Dinner",
    ],
    "private-swim": [
      "Time: 9:00AM - 3:00PM",
      "Kilim Geoforest Park Icon",
      "River Cruise",
      "Bat Cave",
      "Crocodile Cave",
      "Eagle Watching",
      "Monkey Feeding",
      "Fish Farm",
      "Dangli Island (Fish Feeding)",
      "Private Beach (Swimming)",
      "Lunch at Floating Restaurants (Optional upon request)",
    ],
    "private-snorkel": [
      "Time: 9:00AM - 3:00PM",
      "Kilim Geoforest Park Icon",
      "River Cruise",
      "Bat Cave",
      "Crocodile Cave",
      "Eagle Watching",
      "Monkey Feeding",
      "Fish Farm",
      "Dangli Island (Snorkeling)",
      "Lunch at Floating Restaurants (Optional upon request)",
    ]
  };

// Define "what’s included" per package
  const includedItems = {
    "sharing-6hr": [
      "&#9888; Hotel pickup at 9:00 AM from all hotels, homestays, and Airbnbs across Langkawi (excluding The Datai and The Andaman)",
      "❌ For those not requiring hotel pickup, the meeting point is at Tanjung Rhu Mangrove Jetty at 9:30 AM.",
      "✅ English-speaking guide",
      "✅ Lunch",
      "✅ Shared boat transfer",
      "❌ Admission to Bat Cave",
      "❌ Insurance"
    ],
    "sharing-night": [
      "&#9888; Hotel pickup at 3.30 PM from all hotels, homestays, and Airbnbs across Langkawi (excluding The Datai and The Andaman)",
      "❌ For those not requiring hotel pickup, the meeting point is at Kilim River Tourism Jetty at 4:00 PM.",
      "✅ English-speaking guide",
      "✅ Dinner",
      "✅ Shared boat transfer",
      "✅ Firefly watching",
      "❌ Insurance"
    ],
    "private-swim": [
      "&#9888; Guests are required to arrive at the Tanjung Rhu Mangrove Jetty 30 minutes before their selected package time.",
      "✅ Private boat charter",
      "✅ English-speaking guide",
      "❌ Meals not included",
      "❌ Insurance"
    ],
    "private-snorkel": [
      "&#9888; Guests are required to arrive at the Tanjung Rhu Mangrove Jetty 30 minutes before their selected package time.",
      "✅ Private boat charter",
      "✅ English-speaking guide",
      "✅ Snorkeling equipment",
      "❌ Meals not included",
      "❌ Insurance"
    ]
  };

  // Jetty Locations with Text + Waze Logo
const jettyLocations = {
  "sharing-6hr": [
    `
    <div class="flex items-center space-x-2">
      <img src="https://www.vectorlogo.zone/logos/google_maps/google_maps-icon.svg" alt="Waze" class="w-6 h-6">
      <button onclick="window.open('https://maps.app.goo.gl/s55b3YD9e8i8UAjt7')" 
              class="text-blue-600 hover:underline font-medium">Tanjung Rhu Jetty</button>
    </div>
    `
  ],
  "sharing-night": [
    `
    <div class="flex items-center space-x-2">
      <img src="https://www.vectorlogo.zone/logos/google_maps/google_maps-icon.svg" alt="Waze" class="w-6 h-6">
      <button onclick="window.open('https://maps.app.goo.gl/v2tLVZn33h1cFJY29')" 
              class="text-blue-600 hover:underline font-medium">Kilim Jetty</button>
    </div>
    `
  ],
  "private-swim": [
    `
    <div class="flex items-center space-x-2">
      <img src="https://www.vectorlogo.zone/logos/google_maps/google_maps-icon.svg" alt="Waze" class="w-6 h-6">
      <button onclick="window.open('https://waze.com/ul/hw1nuxx5j2')" 
              class="text-blue-600 hover:underline font-medium">Tanjung Rhu Jetty</button>
    </div>
    `
  ],
  "private-snorkel": [
    `
    <div class="flex items-center space-x-2">
      <img src="https://www.vectorlogo.zone/logos/google_maps/google_maps-icon.svg" alt="Waze" class="w-6 h-6">
      <button onclick="window.open('https://waze.com/ul/hw1nuxx5j2')" 
              class="text-blue-600 hover:underline font-medium">Tanjung Rhu Jetty</button>
    </div>
    `
  ]
};


// Inside your package click event:


  // Select package
  packages.forEach(pkg => {
    pkg.addEventListener("click", () => {
      // remove highlight from others
      packages.forEach(p => p.classList.remove("border-blue-500", "bg-blue-50"));
      // highlight selected
      pkg.classList.add("border-blue-500", "bg-blue-50");

      selectedPrice = parseFloat(pkg.dataset.price);

      // detect type
      if (pkg.dataset.package.startsWith("private")) {
        selectedType = "private";
      } else {
        selectedType = "sharing";
      }

      // reset quantities when switching package
      quantities = { solo: 0, group24: 0 };
      document.getElementById("soloQty").textContent = 0;
      document.getElementById("group24Qty").textContent = 0;

      updateTotal();

      // Update itinerary
      const pkgKey = pkg.dataset.package;
      if (itineraries[pkgKey]) {
        itineraryList.innerHTML = itineraries[pkgKey]
          .map(item => `<li>&bull; ${item}</li>`)
          .join("");
        itineraryDetails.open = true; // auto expand
      }

      // Update "what's included"
      if (includedItems[pkgKey]) {
        includedList.innerHTML = includedItems[pkgKey]
          .map(item => `<li>${item}</li>`)
          .join("");
        includedDetails.open = true;
      }

      if (jettyLocations[pkgKey]) {
        jettyList.innerHTML = jettyLocations[pkgKey]
          .map(loc => `<li>${loc}</li>`)
          .join("");
        jettyDetails.open = true;
      }
    });
  });

  // Quantity buttons
  document.querySelectorAll(".quantity-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      const type = btn.dataset.type;
      const action = btn.dataset.action;

      const totalPeople = quantities.solo + quantities.group24;

      if (action === "increase") {
        if (totalPeople >= 10) {
          alert("Maximum 10 people allowed per Boat (including adults and children).");
          return;
        }
        quantities[type]++;
      } else if (action === "decrease" && quantities[type] > 0) {
        quantities[type]--;
      }

      document.getElementById(
        type === "solo" ? "soloQty" : "group24Qty"
      ).textContent = quantities[type];

      updateTotal();
    });
  });

  function updateTotal() {
    let total = 0;

    if (selectedType === "sharing") {
      total = selectedPrice * (quantities.solo + quantities.group24);
    } else if (selectedType === "private") {
      // price is fixed per boat
      total = selectedPrice
    }

    totalPriceEl.textContent = total.toFixed(2);
  }


  document.addEventListener("DOMContentLoaded", () => {
  const timePickerContainer = document.getElementById("timePickerContainer");

  // Allowed times
  const times = [
    "09:00", "10:00", "11:00", 
    "12:00", "13:00", "14:00", "15:00"
  ];

  // When clicking on package buttons
  document.querySelectorAll(".package").forEach(btn => {
    btn.addEventListener("click", () => {
      const pkg = btn.getAttribute("data-package");

      // Only show time picker for private boat packages
      if (pkg === "private-swim" || pkg === "private-snorkel") {
        renderTimePicker();
        timePickerContainer.classList.remove("hidden");
      } else {
        timePickerContainer.classList.add("hidden");
      }
    });
  });

  // Render time picker dropdown
  function renderTimePicker() {
    let html = `
      <label for="timePicker" class="font-medium block mb-1">Select Time</label>
      <select id="timePicker" class="border rounded p-2 w-48">
        ${times.map(t => `<option value="${t}">${formatTime(t)}</option>`).join("")}
      </select>
    `;
    document.getElementById("timePickerContainer").innerHTML = html;
  }

  // Convert 24h time → AM/PM
  function formatTime(time) {
    const [hour, minute] = time.split(":").map(Number);
    const ampm = hour >= 12 ? "PM" : "AM";
    const displayHour = hour % 12 === 0 ? 12 : hour % 12;
    return `${displayHour}:${minute.toString().padStart(2, "0")} ${ampm}`;
  }
});



const bookingPopup = document.getElementById("bookingPopup");
const closePopup = document.getElementById("closePopup");
const openBookingPopup = document.getElementById("openBookingPopup");
const bookingSummary = document.getElementById("bookingSummary");
const customerForm = document.getElementById("customerForm");

// Open popup and show booking summary
openBookingPopup.addEventListener("click", () => {
  const date = document.getElementById("tourDate")?.value || "Not selected";
  const timeSlot = document.getElementById("timePicker")?.value || "Not selected";
  
  const adults = quantities.solo;
  const children = quantities.group24;

  // Figure out package name
  const selectedPkg = document.querySelector(".package.border-blue-500")?.innerText.split("\n")[0] || "No package selected";

  bookingSummary.innerHTML = `
    <p><strong>Package:</strong> ${selectedPkg}</p>
    <p><strong>Date:</strong> ${date}</p>
    <p><strong>Time Slot:</strong> ${timeSlot}</p>
    <p><strong>Adults:</strong> ${adults}</p>
    <p><strong>Children:</strong> ${children}</p>
    <p><strong>Total Price:</strong> RM ${document.getElementById("totalPrice").textContent}</p>
  `;

  bookingPopup.classList.remove("hidden");
  bookingPopup.classList.add("flex");
});

// Close popup
closePopup.addEventListener("click", () => {
  bookingPopup.classList.add("hidden");
});

// Handle form submission
customerForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  // Collect form + booking info
  const bookingData = {
    name: document.getElementById("custName").value,
    email: document.getElementById("custEmail").value,
    phone: document.getElementById("custPhone").value,
    package: document.querySelector(".package.border-blue-500")?.dataset.package || "Not selected",
    date: document.getElementById("tourDate")?.value || "Not selected",
    time: document.getElementById("timePicker")?.value || "Not selected",
    adults: quantities.solo,
    children: quantities.group24,
    total: document.getElementById("totalPrice").textContent,
  };

  // Show in console (debug)
  console.log("Booking Data:", bookingData);

  // Send to CI4 backend
  try {
    const res = await fetch("/booking/save", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(bookingData)
    });

    const result = await res.json();

    if (result.success) {
      alert("✅ Booking saved successfully!");
      window.location.href = result.redirect_url;
      bookingPopup.classList.add("hidden");
    } else {
      alert("❌ Failed to save booking.");
      console.log(result);
    }
  } catch (err) {
    console.error("Error submitting booking:", err);
    alert("⚠️ Error submitting booking.");
  }
});


