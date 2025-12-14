AOS.init();
document.addEventListener("DOMContentLoaded", () => {
    const carousel = document.getElementById("carousel");
    const pagination = document.getElementById("pagination");

    const slideMargin = 24; // total margin (12px left + right)
    const slidesToShow = 3;

    const slideImages = [
      "assets/images/Mangrove (1).png",
      "assets/images/Mangrove (2).png",
      "assets/images/Mangrove (3).png",
      "assets/images/Mangrove (4).png",
      "assets/images/Mangrove (5).png",
      "assets/images/Mangrove (6).png",
      "assets/images/Mangrove (7).png",
      "assets/images/Mangrove (8).png",
      "assets/images/Mangrove (9).png",
      "assets/images/Mangrove (10).png",
      "assets/images/Mangrove (11).png",
      "assets/images/Mangrove (12).png",
      "assets/images/Mangrove (15).png",
      "assets/images/Mangrove (16).png"
    ];

    let slides = [];
    const totalSlides = slideImages.length;
    let currentIndex = slidesToShow;
    let slideWidth;

function createSlide(src, alt = "") {
  const slide = document.createElement("div");
  slide.className = `snap-center flex-shrink-0 overflow-hidden flex items-center justify-center`; // centered image now
  slide.style.width = slideWidth + "px";
  slide.style.margin = `0 ${slideMargin / 2}px`;
  slide.style.padding = "0 12px";

  slide.innerHTML = `
    <img
      class="object-contain h-[250px] max-h-[250px] w-auto select-none pointer-events-none rounded-xl"
      src="${src}"
      alt="${alt}"
      loading="lazy"
    />
  `;

  return slide;
}


    function setupSlides() {
      carousel.innerHTML = "";
      slides = [];

      for (let i = totalSlides - slidesToShow; i < totalSlides; i++) {
        const slide = createSlide(slideImages[i], `Slide ${i + 1} clone`);
        carousel.appendChild(slide);
        slides.push(slide);
      }

      for (let i = 0; i < totalSlides; i++) {
        const slide = createSlide(slideImages[i], `Slide ${i + 1}`);
        carousel.appendChild(slide);
        slides.push(slide);
      }

      for (let i = 0; i < slidesToShow; i++) {
        const slide = createSlide(slideImages[i], `Slide ${i + 1} clone`);
        carousel.appendChild(slide);
        slides.push(slide);
      }
    }

    function createPagination() {
      pagination.innerHTML = "";
      for (let i = 0; i < totalSlides; i++) {
        const btn = document.createElement("button");
        btn.className =
          "w-5 h-5 rounded-full bg-gray-300 hover:bg-blue-600 focus:outline-none";
        if (i === 0) btn.classList.add("bg-blue-600");
        btn.setAttribute("aria-label", `Go to slide ${i + 1}`);
        btn.addEventListener("click", () => {
          currentIndex = i + slidesToShow;
          updateSlider(true);
          resetInterval();
        });
        pagination.appendChild(btn);
      }
    }

    function updatePagination() {
      const allButtons = pagination.querySelectorAll("button");
      allButtons.forEach((btn) => btn.classList.remove("bg-blue-600"));
      let pageIndex = currentIndex - slidesToShow;
      if (pageIndex < 0) pageIndex = totalSlides - 1;
      if (pageIndex >= totalSlides) pageIndex = 0;
      allButtons[pageIndex].classList.add("bg-blue-600");
    }

    function updateSlider(animate = true) {
      if (animate) {
        carousel.style.scrollBehavior = "smooth";
      } else {
        carousel.style.scrollBehavior = "auto";
      }
      const scrollX = (slideWidth + slideMargin) * currentIndex - (carousel.offsetWidth / 2) + (slideWidth / 2);
      carousel.scrollTo({ left: scrollX, behavior: animate ? "smooth" : "auto" });
      updatePagination();
    }

    carousel.addEventListener("scroll", () => {
      const maxIndex = totalSlides + slidesToShow;
      const minIndex = slidesToShow - 1;

      const scrollLeft = carousel.scrollLeft;
      const approxIndex = Math.round(scrollLeft / (slideWidth + slideMargin));

      if (approxIndex <= minIndex) {
        currentIndex = totalSlides + (approxIndex - slidesToShow);
        updateSlider(false);
      } else if (approxIndex >= maxIndex) {
        currentIndex = approxIndex - totalSlides;
        updateSlider(false);
      } else {
        currentIndex = approxIndex;
        updatePagination();
      }
    });

    let intervalId;
    function startInterval() {
      clearInterval(intervalId);
      intervalId = setInterval(() => {
        currentIndex++;
        updateSlider(true);
      }, 4000);
    }
    function resetInterval() {
      clearInterval(intervalId);
      startInterval();
    }

    carousel.addEventListener("mouseenter", () => clearInterval(intervalId));
    carousel.addEventListener("mouseleave", () => startInterval());

    function recalcSlideWidth() {
      slideWidth = carousel.offsetWidth / slidesToShow;
    }

    function init() {
      recalcSlideWidth();
      carousel.style.scrollPaddingLeft = `calc(50% - ${slideWidth / 2}px)`;
      carousel.style.scrollPaddingRight = `calc(50% - ${slideWidth / 2}px)`;

      setupSlides();
      createPagination();
      updateSlider(false);
      startInterval();
    }

    window.addEventListener("resize", () => {
      const oldSlideWidth = slideWidth;
      recalcSlideWidth();
      if (oldSlideWidth !== slideWidth) {
        init();
      } else {
        updateSlider(false);
      }
    });

    init();
  });
// DATE PCIKER

document.addEventListener("DOMContentLoaded", () => {
  const dateWrapper = document.getElementById("datePickerWrapper");
  const dateInput = document.getElementById("tourDate");
  const btn = document.getElementById("checkAvailability");

  // set tarikh 2 hari sebelum tarikh book dan 90 hari dari tarikh book
  const today = new Date();
  const minDateObj = new Date(today.getFullYear(), today.getMonth(), today.getDate() + 2);
  const maxDateObj = new Date(today.getFullYear(), today.getMonth(), today.getDate() + 90);

  // Format yyyy-mm-dd
  const pad = (n) => (n < 10 ? "0" + n : n);
  const formatDate = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
  const minDate = formatDate(minDateObj);
  const maxDate = formatDate(maxDateObj);

  // kluar date picker lepas click button
  btn.addEventListener("click", () => {
    if (dateWrapper.classList.contains("hidden")) {
      dateWrapper.classList.remove("hidden");
    }
    dateInput.min = minDate;
    dateInput.max = maxDate;
    dateInput.value = minDate;
  });

  
  dateInput.addEventListener("change", () => {
    if (dateInput.value < minDate) {
      dateInput.value = minDate;
    } else if (dateInput.value > maxDate) {
      dateInput.value = maxDate;
    }
  });
});






// pilih PACKAGE
  const packages = document.querySelectorAll(".package");
  const totalPriceEl = document.getElementById("totalPrice");

  const itineraryList = document.getElementById("itineraryList"); // UL inside Itinerary
  const itineraryDetails = document.getElementById("itineraryDetails"); // <details> element

  
  const includedList = document.getElementById("includedList");
  const includedDetails = document.getElementById("includedDetails");

  const jettyList = document.getElementById("jettyList");
  const jettyDetails = document.getElementById("jettyDetails");

  let selectedPrice = 0;
  let selectedType = ""; // sharing / private
  let quantities = { adult: 0, children: 0 };

  // itenary utk setiap package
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

// "what’s included" utk setiap package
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

  // Jetty Locations dan gMaps Logo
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
      <button onclick="window.open('https://maps.app.goo.gl/s55b3YD9e8i8UAjt7')" 
              class="text-blue-600 hover:underline font-medium">Tanjung Rhu Jetty</button>
    </div>
    `
  ],
  "private-snorkel": [
    `
    <div class="flex items-center space-x-2">
      <img src="https://www.vectorlogo.zone/logos/google_maps/google_maps-icon.svg" alt="Waze" class="w-6 h-6">
      <button onclick="window.open('https://maps.app.goo.gl/s55b3YD9e8i8UAjt7')" 
              class="text-blue-600 hover:underline font-medium">Tanjung Rhu Jetty</button>
    </div>
    `
  ]
};






// pilih package
packages.forEach(pkg => {
  pkg.addEventListener("click", () => {
    const isSelected = pkg.classList.contains("border-blue-500");

    if (isSelected) {
      // boleh unselect package yg dah click
      pkg.classList.remove("border-blue-500", "bg-blue-50");
      selectedPrice = 0;
      selectedType = "";
      quantities = { adult: 0, children: 0 };
      document.getElementById("adultQty").textContent = 0;
      document.getElementById("childrenQty").textContent = 0;
      updateTotal();

      // tutup dropdown itenary, what's included dan jetty
      itineraryList.innerHTML = "";
      includedList.innerHTML = "";
      jettyList.innerHTML = "";
      itineraryDetails.open = false;
      includedDetails.open = false;
      jettyDetails.open = false;

    
      document.getElementById("timePickerContainer").classList.add("hidden");
      return; // stop further execution
    }

    
    packages.forEach(p => p.classList.remove("border-blue-500", "bg-blue-50"));
    pkg.classList.add("border-blue-500", "bg-blue-50");

    selectedPrice = parseFloat(pkg.dataset.price);

    // detect jenis package
    if (pkg.dataset.package.startsWith("private")) {
      selectedType = "private";
    } else {
      selectedType = "sharing";
    }

    // reset quantity
    quantities = { adult: 0, children: 0 };
    document.getElementById("adultQty").textContent = 0;
    document.getElementById("childrenQty").textContent = 0;
    updateTotal();

    // Update itinerary mengikut package yg pilih
    const pkgKey = pkg.dataset.package;
    if (itineraries[pkgKey]) {
      itineraryList.innerHTML = itineraries[pkgKey]
        .map(item => `<li>&bull; ${item}</li>`)
        .join("");
      itineraryDetails.open = true;
    }

    // Update dalam what's included package yg pilih
    if (includedItems[pkgKey]) {
      includedList.innerHTML = includedItems[pkgKey]
        .map(item => `<li>${item}</li>`)
        .join("");
      includedDetails.open = true;
    }

    // Update jetty info package yg pilih
    if (jettyLocations[pkgKey]) {
      jettyList.innerHTML = jettyLocations[pkgKey]
        .map(loc => `<li>${loc}</li>`)
        .join("");
      jettyDetails.open = true;
    }

    // time display utk sharing dan private
    const timePickerContainer = document.getElementById("timePickerContainer");
    if (pkgKey === "private-swim" || pkgKey === "private-snorkel") {
      renderTimePicker();
      timePickerContainer.classList.remove("hidden");
    } else if (pkgKey === "sharing-6hr" || pkgKey === "sharing-night") {
      let fixedTime = pkgKey === "sharing-6hr" ? "9:30 AM" : "4:00 PM";
      timePickerContainer.innerHTML = `
        <label class="font-medium block mb-1">Time</label>
        <div class="border rounded p-2 w-48 bg-gray-100">${fixedTime}</div>
      `;
      timePickerContainer.classList.remove("hidden");
    } else {
      timePickerContainer.classList.add("hidden");
    }
  });
});










  
  // QUANTITY
  


  document.querySelectorAll(".quantity-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      const type = btn.dataset.type;
      const action = btn.dataset.action;

      const totalPeople = quantities.adult + quantities.children;
      
      if (action === "increase") {
        if (totalPeople >= 10) {
          showToast("⚠️ Maximum 10 people allowed per boat (including adults and children).");
          return;
        }
        quantities[type]++;
      } else if (action === "decrease" && quantities[type] > 0) {
        quantities[type]--;
      }

      function showToast(message, type = "error") {
        const toastMsg = document.getElementById("toastMessage");

        // Set type color
        toastMsg.className = "px-8 py-4 rounded shadow opacity-0 transform transition-all duration-300 text-white font-bold text-lg";
        if (type === "error") toastMsg.classList.add("bg-blue-900");
        
        toastMsg.textContent = message;

        // Show toast
        toastMsg.classList.add("opacity-100", "scale-100");

        // Fade out after 3 seconds
        setTimeout(() => {
          toastMsg.classList.remove("opacity-100");
        }, 2000);
      }

      document.getElementById(
        type === "adult" ? "adultQty" : "childrenQty"
      ).textContent = quantities[type];

      updateTotal();
    });
  });

  function updateTotal() {
    let total = 0;

    if (selectedType === "sharing") {
      total = selectedPrice * (quantities.adult + quantities.children);
    } else if (selectedType === "private") {
      // price is fixed per boat
      total = selectedPrice;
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
    // Avoid re-rendering if already rendered
    if (!document.getElementById("timePicker")) {
      timePickerContainer.innerHTML = `
        <label for="timePicker" class="font-medium block mb-1">Select Time</label>
        <select id="timePicker" class="border rounded p-2 w-48">
          <option value="" selected disabled>Select a time</option>
          ${times.map(t => `<option value="${t}">${formatTime(t)}</option>`).join("")}
        </select>
      `;
    }
  }

  // Convert 24h time → AM/PM
  function formatTime(time) {
    const [hour, minute] = time.split(":").map(Number);
    const ampm = hour >= 12 ? "PM" : "AM";
    const displayHour = hour % 12 === 0 ? 12 : hour % 12;
    return `${displayHour}:${minute.toString().padStart(2, "0")} ${ampm}`;
  }
});

// Convert 24h time → AM/PM
  function formatTime(time) {
    const [hour, minute] = time.split(":").map(Number);
    const ampm = hour >= 12 ? "PM" : "AM";
    const displayHour = hour % 12 === 0 ? 12 : hour % 12;
    return `${displayHour}:${minute.toString().padStart(2, "0")} ${ampm}`;
  }

const bookingPopup = document.getElementById("bookingPopup");
const closePopup = document.getElementById("closePopup");
const openBookingPopup = document.getElementById("openBookingPopup");
const bookingSummary = document.getElementById("bookingSummary");
const customerForm = document.getElementById("customerForm");

function formatDate(inputDate) {
  if (!inputDate) return "Not selected";
  const [year, month, day] = inputDate.split("-");
  return `${day}-${month}-${year}`;
}

function formatTime(time) {
  const [hour, minute] = time.split(":");
  const h = parseInt(hour);
  const suffix = h >= 12 ? "PM" : "AM";
  const formattedHour = ((h + 11) % 12 + 1);
  return `${formattedHour}:${minute} ${suffix}`;
}

// Open popup and show booking summary
openBookingPopup.addEventListener("click", () => {
  const selectedPkgEl = document.querySelector(".package.border-blue-500");
  const selectedPkg = selectedPkgEl?.innerText.split("\n")[0] || "";
  const selectedPkgData = selectedPkgEl?.dataset.package || "";

  const dateValue = document.getElementById("tourDate")?.value || "";
  const formattedDate = formatDate(dateValue);

  const rawTime = document.getElementById("timePicker")?.value;
  let timeSlot = "Not selected";
  if (rawTime) {
    timeSlot = formatTime(rawTime);
  } else {
    if (selectedPkgData === "sharing-6hr") timeSlot = "9:30 AM";
    if (selectedPkgData === "sharing-night") timeSlot = "4:00 PM";
  }

  const adults = quantities?.adult || 0;
  const children = quantities?.children || 0;
  const totalPrice = document.getElementById("totalPrice").textContent;

  function showToast(message, type = "error") {
    const toastMsg = document.getElementById("toastMessage");

    // Set type color
    toastMsg.className = "px-8 py-4 rounded shadow opacity-0 transform transition-all duration-300 text-white font-bold text-xl";
    if (type === "error") toastMsg.classList.add("bg-blue-900");
    
    toastMsg.textContent = message;

    // Show toast
    toastMsg.classList.add("opacity-100", "scale-100");

    // Fade out after 3 seconds
    setTimeout(() => {
      toastMsg.classList.remove("opacity-100");
    }, 2000);
  }
  
  // ✅ Validation check
  if (!selectedPkg) {
    showToast("⚠️ Please select a package.");
    return;
  }

  if (!dateValue) {
    showToast("⚠️ Please choose a tour date.");
    return;
  }

  if (selectedPkgData.includes("private") && !rawTime) {
    showToast("⚠️ Please select a time slot for private boat.");
    return;
  }

  if (adults + children === 0) {
    showToast("⚠️ Please select the of amount adult and children.");
    return;
  }

  // Show summary
  bookingSummary.innerHTML = `
    <p><strong>Package:</strong> ${selectedPkg}</p>
    <p><strong>Date:</strong> ${formattedDate}</p>
    <p><strong>Time Slot:</strong> ${timeSlot}</p>
    <p><strong>Adults:</strong> ${adults}</p>
    <p><strong>Children:</strong> ${children}</p>
    <p><strong>Total Price:</strong> RM ${totalPrice}</p>
  `;

  bookingPopup.classList.remove("hidden");
  bookingPopup.classList.add("flex", "opacity-100");
});

// Close popup
closePopup.addEventListener("click", () => {
  bookingPopup.classList.add("hidden");
});

// Handle form submission
customerForm.addEventListener("submit", async (e) => {
  e.preventDefault();

  const dateValue = document.getElementById("tourDate")?.value || "";
  const formattedDate = formatDate(dateValue);

  const selectedPkgEl = document.querySelector(".package.border-blue-500");
  const selectedPkg = selectedPkgEl?.innerText.split("\n")[0] || "Not selected";
  const selectedPkgData = selectedPkgEl?.dataset.package || "Not selected";

  const bookingData = {
    name: document.getElementById("custName").value,
    email: document.getElementById("custEmail").value,
    phone: document.getElementById("custPhone").value,
    package: selectedPkg,
    date: dateValue,
    time: document.getElementById("timePicker")?.value || "Not selected",
    adults: quantities?.adult || 0,
    children: quantities?.children || 0,
    total: document.getElementById("totalPrice").textContent,
  };

  console.log("Booking Data:", bookingData);

  try {
    const res = await fetch("/booking/save", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(bookingData),
    });

    const result = await res.json();

    if (result.success) {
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


document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('customerForm');
  const submitBtn = form.querySelector('button[type="submit"]');

  form.addEventListener('input', () => {
    const isValid = form.checkValidity();
    submitBtn.disabled = !isValid;
  });
});

// header collapse

  document.addEventListener('DOMContentLoaded', () => {
  const menuBtn = document.getElementById('menu-btn');
  const menuIcon = document.getElementById('menu-icon');
  const closeIcon = document.getElementById('close-icon');
  const mobileMenu = document.getElementById('mobile-menu');

  if (!menuBtn || !mobileMenu) {
    console.warn("Menu elements not found on this page.");
    return;
  }

  menuBtn.addEventListener('click', () => {
    const isOpen = mobileMenu.classList.contains('max-h-60');

    if (isOpen) {
      mobileMenu.classList.remove('max-h-60', 'p-3');
      mobileMenu.classList.add('max-h-0', 'p-0');
      menuIcon.classList.remove('hidden');
      closeIcon.classList.add('hidden');
    } else {
      mobileMenu.classList.remove('max-h-0', 'p-0');
      mobileMenu.classList.add('max-h-60', 'p-3');
      menuIcon.classList.add('hidden');
      closeIcon.classList.remove('hidden');
    }
  });
});

