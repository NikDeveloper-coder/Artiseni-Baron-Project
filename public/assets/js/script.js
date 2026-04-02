document.addEventListener("DOMContentLoaded", () => {
  // ----------------------------
  // AOS
  // ----------------------------
  if (window.AOS) AOS.init();

  // ----------------------------
  // Responsive Toast/Popup Message System
  // ----------------------------
  
  // Create responsive message container if it doesn't exist
  function initResponsiveMessages() {
    let messageContainer = document.getElementById("responsiveMessageContainer");
    if (!messageContainer) {
      messageContainer = document.createElement("div");
      messageContainer.id = "responsiveMessageContainer";
      messageContainer.className = "fixed inset-0 pointer-events-none z-[70] flex items-center justify-center px-4";
      messageContainer.innerHTML = `
        <div id="responsiveMessage" class="hidden transform transition-all duration-300 ease-out pointer-events-auto">
          <div class="flex items-center gap-3 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden max-w-sm md:max-w-md">
            <div id="messageIcon" class="w-12 h-12 flex items-center justify-center bg-blue-500 text-white text-xl">
              <i class="fas fa-info-circle"></i>
            </div>
            <div class="flex-1 py-3 pr-4">
              <p id="messageText" class="text-gray-800 text-sm md:text-base font-medium"></p>
            </div>
            <button id="closeMessageBtn" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-gray-600 transition-colors mr-2">
              <i class="fas fa-times text-sm"></i>
            </button>
          </div>
        </div>
      `;
      document.body.appendChild(messageContainer);
    }
    return messageContainer;
  }

  // Show responsive message (works on both desktop and mobile)
  function showResponsiveMessage(message, type = "info", duration = 3000) {
    const container = initResponsiveMessages();
    const messageEl = document.getElementById("responsiveMessage");
    const messageIcon = document.getElementById("messageIcon");
    const messageText = document.getElementById("messageText");
    const closeBtn = document.getElementById("closeMessageBtn");
    
    if (!messageEl || !messageIcon || !messageText) return;
    
    // Set icon and color based on type
    let iconClass = "fa-info-circle";
    let bgColor = "#3b82f6"; // blue
    let iconColor = "white";
    
    switch(type) {
      case "success":
        iconClass = "fa-check-circle";
        bgColor = "#10b981"; // green
        break;
      case "error":
        iconClass = "fa-exclamation-circle";
        bgColor = "#ef4444"; // red
        break;
      case "warning":
        iconClass = "fa-exclamation-triangle";
        bgColor = "#f59e0b"; // orange
        break;
      case "info":
      default:
        iconClass = "fa-info-circle";
        bgColor = "#3b82f6"; // blue
        break;
    }
    
    messageIcon.innerHTML = `<i class="fas ${iconClass} text-xl"></i>`;
    messageIcon.style.backgroundColor = bgColor;
    messageText.textContent = message;
    
    // Show message with animation
    messageEl.classList.remove("hidden");
    messageEl.style.transform = "translateY(-20px)";
    messageEl.style.opacity = "0";
    
    setTimeout(() => {
      messageEl.style.transform = "translateY(0)";
      messageEl.style.opacity = "1";
    }, 10);
    
    // Auto hide after duration
    if (duration > 0) {
      setTimeout(() => {
        hideResponsiveMessage();
      }, duration);
    }
    
    // Close button handler
    if (closeBtn) {
      closeBtn.onclick = () => hideResponsiveMessage();
    }
  }
  
  function hideResponsiveMessage() {
    const messageEl = document.getElementById("responsiveMessage");
    if (messageEl) {
      messageEl.style.transform = "translateY(-20px)";
      messageEl.style.opacity = "0";
      setTimeout(() => {
        messageEl.classList.add("hidden");
      }, 300);
    }
  }
  
  // Keep original showToast for compatibility
  function showToast(message, type = "info") {
    const toastMsg = document.getElementById("toastMessage");
    if (!toastMsg) return alert(message);

    // Clear previous timeout if exists
    if (window.toastTimeout) clearTimeout(window.toastTimeout);

    // Set icon based on message type
    let icon = "fa-info-circle";
    let bgColor = "bg-gray-900";
    
    if (type === "error") {
      icon = "fa-exclamation-circle";
      bgColor = "bg-red-600";
    } else if (type === "success") {
      icon = "fa-check-circle";
      bgColor = "bg-green-600";
    } else if (type === "warning") {
      icon = "fa-exclamation-triangle";
      bgColor = "bg-yellow-600";
    }

    // Set message content with icon
    toastMsg.innerHTML = `<i class="fas ${icon} mr-2 text-sm"></i> <span>${message}</span>`;
    
    // Apply background color
    toastMsg.className = `${bgColor} text-white px-5 py-3 rounded-xl shadow-lg opacity-0 transition-all duration-300 text-sm font-medium flex items-center gap-2 justify-center mx-auto`;
    
    // Force reflow
    void toastMsg.offsetWidth;
    
    // Show toast with animation
    toastMsg.classList.remove("opacity-0");
    toastMsg.classList.add("opacity-100", "scale-100");
    
    // Auto-hide after 3 seconds
    window.toastTimeout = setTimeout(() => {
      toastMsg.classList.remove("opacity-100", "scale-100");
      toastMsg.classList.add("opacity-0");
    }, 3000);
  }

  // ----------------------------
  // Header Scroll Effect
  // ----------------------------
  const header = document.getElementById("mainHeader");
  if (header) {
    window.addEventListener("scroll", () => {
      if (window.scrollY > 50) {
        header.classList.add("scrolled");
      } else {
        header.classList.remove("scrolled");
      }
    });
  }

  // ----------------------------
  // Date picker rules (2 - 90 days)
  // ----------------------------
  const dateWrapper = document.getElementById("datePickerWrapper");
  const dateInput = document.getElementById("tourDate");
  const btnCheckDate = document.getElementById("checkAvailability");

  if (btnCheckDate && dateWrapper && dateInput) {
    const today = new Date();
    const minDateObj = new Date(today.getFullYear(), today.getMonth(), today.getDate() + 2);
    const maxDateObj = new Date(today.getFullYear(), today.getMonth(), today.getDate() + 90);

    const pad = (n) => (n < 10 ? "0" + n : n);
    const formatDate = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;

    const minDate = formatDate(minDateObj);
    const maxDate = formatDate(maxDateObj);

    btnCheckDate.addEventListener("click", () => {
      dateWrapper.classList.remove("hidden");
      dateInput.min = minDate;
      dateInput.max = maxDate;
      if (!dateInput.value) dateInput.value = minDate;
    });

    dateInput.addEventListener("change", () => {
      if (dateInput.value < minDate) dateInput.value = minDate;
      if (dateInput.value > maxDate) dateInput.value = maxDate;
    });
  }

  // ----------------------------
  // Helper Functions
  // ----------------------------
  function escapeHtml(str) {
    if (!str) return "";
    return String(str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  function formatTimeToAMPM(time) {
    if (!time || !time.includes(":")) return time;
    const [hour, minute] = time.split(":").map(Number);
    const ampm = hour >= 12 ? "PM" : "AM";
    const displayHour = hour % 12 === 0 ? 12 : hour % 12;
    return `${displayHour}:${String(minute).padStart(2, "0")} ${ampm}`;
  }

  function formatDateDDMMYYYY(inputDate) {
    if (!inputDate) return "Not selected";
    const [y, m, d] = inputDate.split("-");
    return `${d}-${m}-${y}`;
  }

  function renderBullets(ul, items) {
    if (!ul) return;
    ul.innerHTML = "";
    if (!Array.isArray(items) || items.length === 0) {
      ul.innerHTML = `<li class="italic text-gray-400">No data</li>`;
      return;
    }
    items.forEach((text) => {
      const li = document.createElement("li");
      li.innerHTML = `&bull; ${escapeHtml(text)}`;
      ul.appendChild(li);
    });
  }

  function buildJettyHrefFromLocations(locArr) {
    if (!Array.isArray(locArr) || locArr.length === 0) return "";
    const first = String(locArr[0] || "").trim();
    if (!first) return "";
    if (/^https?:\/\//i.test(first)) return first;
    return `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(first)}`;
  }

  // ----------------------------
  // Package Selection State
  // ----------------------------
  const packageButtons = document.querySelectorAll(".package");
  const totalPriceEl = document.getElementById("totalPrice");
  const itineraryList = document.getElementById("itineraryList");
  const itineraryDetails = document.getElementById("itineraryDetails");
  const includedList = document.getElementById("includedList");
  const includedDetails = document.getElementById("includedDetails");
  const jettyList = document.getElementById("jettyList");   
  const jettyListMobile = document.getElementById("jettyListMobile");     
  const jettyDetails = document.getElementById("jettyDetails");
  const timePickerContainer = document.getElementById("timePickerContainer");

  // Mobile popup elements
  const mobileItineraryList = document.getElementById("mobileItineraryList");
  const mobileIncludedList = document.getElementById("mobileIncludedList");
  const mobileJettyLink = document.getElementById("mobileJettyLink");

  // Booking hidden inputs
  const packageInput = document.getElementById("packageInput");
  const dateHidden = document.getElementById("dateInput");
  const timeHidden = document.getElementById("timeInput");
  const adultsHidden = document.getElementById("adultsInput");
  const childrenHidden = document.getElementById("childrenInput");
  const totalHidden = document.getElementById("totalInput");

  let selectedBasePrice = 0;
  let selectedPackageName = "";
  let selectedTypePrice = 0;
  let selectedTime = "";
  let currentItinerary = [];
  let currentIncluded = [];
  let currentJettyUrl = "";
  let quantities = { adult: 0, children: 0 };

  function resetQuantities() {
    quantities = { adult: 0, children: 0 };
    const adultQtyEl = document.getElementById("adultQty");
    const childrenQtyEl = document.getElementById("childrenQty");
    if (adultQtyEl) adultQtyEl.textContent = "0";
    if (childrenQtyEl) childrenQtyEl.textContent = "0";
  }

  function updateTotal() {
    if (!totalPriceEl) return;
    let total = 0;
    const totalPax = quantities.adult + quantities.children;
    
    if (selectedTypePrice == 1) {
      total = selectedBasePrice;
    } else {
      total = selectedBasePrice * totalPax;
    }
    
    totalPriceEl.textContent = total.toFixed(2);
    
    if (packageInput) packageInput.value = selectedPackageName;
    if (adultsHidden) adultsHidden.value = quantities.adult;
    if (childrenHidden) childrenHidden.value = quantities.children;
    if (totalHidden) totalHidden.value = total.toFixed(2);
    if (dateHidden && dateInput) dateHidden.value = dateInput.value || "";
  }

  function renderTimePicker(times) {
    if (!timePickerContainer) return;
    
    if (!times || times.length === 0) {
      timePickerContainer.classList.add("hidden");
      timePickerContainer.innerHTML = "";
      return;
    }
    
    timePickerContainer.innerHTML = `
      <label for="timePicker" class="font-medium block mb-1">Select Time</label>
      <select id="timePicker" class="border border-gray-300 rounded-xl p-2 w-full sm:w-48 bg-white">
        <option value="" selected>Select a time</option>
        ${times.map((time) => `<option value="${time}">${formatTimeToAMPM(time)}</option>`).join('')}
      </select>
    `;
    timePickerContainer.classList.remove("hidden");
    
    const picker = document.getElementById("timePicker");
    if (picker) {
      picker.addEventListener("change", () => {
        selectedTime = picker.value;
        if (timeHidden) timeHidden.value = selectedTime;
      });
    }
  }

  function updateMobilePopups() {
    if (mobileItineraryList) {
      mobileItineraryList.innerHTML = "";
      if (currentItinerary.length > 0) {
        currentItinerary.forEach(text => {
          const li = document.createElement("li");
          li.className = "flex items-start gap-2 py-2 border-b border-gray-100";
          li.innerHTML = `<i class="fas fa-umbrella-beach text-blue-400 text-sm mt-0.5"></i><span class="flex-1">${escapeHtml(text)}</span>`;
          mobileItineraryList.appendChild(li);
        });
      } else {
        mobileItineraryList.innerHTML = '<li class="italic text-gray-400">No data available</li>';
      }
    }
    
    if (mobileIncludedList) {
      mobileIncludedList.innerHTML = "";
      if (currentIncluded.length > 0) {
        currentIncluded.forEach(text => {
          const li = document.createElement("li");
          li.className = "flex items-center gap-2 py-2 border-b border-gray-100";
          li.innerHTML = `<i class="fas fa-check-circle text-green-500 text-sm"></i><span class="flex-1">${escapeHtml(text)}</span>`;
          mobileIncludedList.appendChild(li);
        });
      } else {
        mobileIncludedList.innerHTML = '<li class="italic text-gray-400">No data available</li>';
      }
    }
    
    if (mobileJettyLink && currentJettyUrl) {
      mobileJettyLink.href = currentJettyUrl;
    }
  }

  function clearRightPanel() {
    if (itineraryList) itineraryList.innerHTML = "";
    if (includedList) includedList.innerHTML = "";
    if (mobileItineraryList) mobileItineraryList.innerHTML = '<li class="italic text-gray-400">Select a package to see itinerary</li>';
    if (mobileIncludedList) mobileIncludedList.innerHTML = '<li class="italic text-gray-400">—</li>';
    
    if (jettyList) {
      jettyList.href = "#";
      jettyList.classList.add("hidden");
    }
    if (mobileJettyLink) mobileJettyLink.href = "#";
    
    if (itineraryDetails) itineraryDetails.open = false;
    if (includedDetails) includedDetails.open = false;
    if (jettyDetails) jettyDetails.open = false;
    
    currentItinerary = [];
    currentIncluded = [];
    currentJettyUrl = "";
  }

  function setSelectedStyle(btn) {
    packageButtons.forEach((b) => b.classList.remove("border-blue-500", "bg-blue-50", "ring-2", "ring-blue-300"));
    btn.classList.add("border-blue-500", "bg-blue-50", "ring-2", "ring-blue-300");
  }

  // ----------------------------
  // Package Button Event Handlers
  // ----------------------------
  packageButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const isSelected = btn.classList.contains("border-blue-500");
      
      if (isSelected) {
        btn.classList.remove("border-blue-500", "bg-blue-50", "ring-2", "ring-blue-300");
        selectedBasePrice = 0;
        selectedPackageName = "";
        selectedTypePrice = 0;
        selectedTime = "";
        resetQuantities();
        updateTotal();
        clearRightPanel();
        if (timePickerContainer) timePickerContainer.classList.add("hidden");
        return;
      }
      
      setSelectedStyle(btn);
      
      selectedPackageName = btn.dataset.name || btn.innerText.trim();
      selectedBasePrice = parseFloat(btn.dataset.price || "0");
      selectedTypePrice = parseInt(btn.dataset.type_price || "0");
      
      let itinerary = [];
      let included = [];
      let locationsArr = [];
      let times = [];
      
      try { itinerary = JSON.parse(btn.dataset.itinerary || "[]"); } catch (e) {}
      try { included = JSON.parse(btn.dataset.included || "[]"); } catch (e) {}
      try { locationsArr = JSON.parse(btn.dataset.locations || "[]"); } catch (e) {}
      try { times = JSON.parse(btn.dataset.time || "[]"); } catch (e) {}
      
      currentItinerary = itinerary;
      currentIncluded = included;
      currentJettyUrl = buildJettyHrefFromLocations(locationsArr);

      
      renderBullets(itineraryList, itinerary);
      renderBullets(includedList, included);
      updateMobilePopups();
      
      if (jettyList) {
        if (currentJettyUrl) {
          jettyList.href = currentJettyUrl;
          jettyListMobile.href = currentJettyUrl;
          jettyList.classList.remove("hidden");
        } else {
          jettyList.href = "#";
          jettyList.classList.add("hidden");
        }
      }
      
      if (itineraryDetails) itineraryDetails.open = true;
      if (includedDetails) includedDetails.open = true;
      if (jettyDetails) jettyDetails.open = true;
      
      if (times && times.length > 0) {
        renderTimePicker(times);
      } else {
        if (timePickerContainer) timePickerContainer.classList.add("hidden");
        selectedTime = "";
      }
      
      resetQuantities();
      updateTotal();
      showToast(`${selectedPackageName} selected`, "success");
    });
  });

  // ----------------------------
  // Quantity Button Handlers
  // ----------------------------
  document.querySelectorAll(".quantity-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      const type = btn.dataset.type;
      const action = btn.dataset.action;
      
      const totalPeople = quantities.adult + quantities.children;
      
      if (action === "increase") {
        if (totalPeople >= 10) {
          showToast("⚠️ Maximum 10 people allowed per boat (including adults and children).", "error");
          return;
        }
        quantities[type]++;
      } else if (action === "decrease" && quantities[type] > 0) {
        quantities[type]--;
      }
      
      const qtyEl = document.getElementById(type === "adult" ? "adultQty" : "childrenQty");
      if (qtyEl) qtyEl.textContent = quantities[type];
      
      updateTotal();
    });
  });

  // ----------------------------
  // Mobile Popup Controls
  // ----------------------------
  const mobileItineraryBtn = document.getElementById("mobileItineraryBtn");
  const mobileIncludedBtn = document.getElementById("mobileIncludedBtn");
  const mobileJettyBtn = document.getElementById("mobileJettyBtn");
  
  const mobileItineraryPopup = document.getElementById("mobileItineraryPopup");
  const mobileIncludedPopup = document.getElementById("mobileIncludedPopup");
  const mobileJettyPopup = document.getElementById("mobileJettyPopup");
  
  const closeItineraryPopup = document.getElementById("closeItineraryPopup");
  const closeIncludedPopup = document.getElementById("closeIncludedPopup");
  const closeJettyPopup = document.getElementById("closeJettyPopup");

  function openMobilePopup(popup) {
    if (popup) {
      popup.classList.remove("hidden");
      popup.classList.add("flex");
      document.body.style.overflow = "hidden";
    }
  }

  function closeMobilePopup(popup) {
    if (popup) {
      popup.classList.add("hidden");
      popup.classList.remove("flex");
      document.body.style.overflow = "";
    }
  }

  if (mobileItineraryBtn && mobileItineraryPopup) {
    mobileItineraryBtn.addEventListener("click", () => openMobilePopup(mobileItineraryPopup));
    if (closeItineraryPopup) closeItineraryPopup.addEventListener("click", () => closeMobilePopup(mobileItineraryPopup));
    mobileItineraryPopup.addEventListener("click", (e) => { if (e.target === mobileItineraryPopup) closeMobilePopup(mobileItineraryPopup); });
  }

  if (mobileIncludedBtn && mobileIncludedPopup) {
    mobileIncludedBtn.addEventListener("click", () => openMobilePopup(mobileIncludedPopup));
    if (closeIncludedPopup) closeIncludedPopup.addEventListener("click", () => closeMobilePopup(mobileIncludedPopup));
    mobileIncludedPopup.addEventListener("click", (e) => { if (e.target === mobileIncludedPopup) closeMobilePopup(mobileIncludedPopup); });
  }

  if (mobileJettyBtn && mobileJettyPopup) {
    mobileJettyBtn.addEventListener("click", () => openMobilePopup(mobileJettyPopup));
    if (closeJettyPopup) closeJettyPopup.addEventListener("click", () => closeMobilePopup(mobileJettyPopup));
    mobileJettyPopup.addEventListener("click", (e) => { if (e.target === mobileJettyPopup) closeMobilePopup(mobileJettyPopup); });
  }

  // ----------------------------
  // Enhanced Booking Summary Rendering
  // ----------------------------
  function renderEnhancedBookingSummary() {
    const selectedBtn = document.querySelector(".package.border-blue-500");
    if (!selectedBtn) return;
    
    const packageName = selectedBtn.dataset.name || "";
    const dateValue = dateInput?.value || "";
    const formattedDate = formatDateDDMMYYYY(dateValue);
    const timePicker = document.getElementById("timePicker");
    const timeDisplay = (timePicker && timePicker.value) ? formatTimeToAMPM(timePicker.value) : (selectedTime ? formatTimeToAMPM(selectedTime) : "Flexible timing");
    const totalPrice = totalPriceEl?.textContent || "0.00";
    
    const summaryHtml = `
      <div class="summary-item">
        <div class="summary-icon"><i class="fas fa-ship"></i></div>
        <div class="summary-content">
          <div class="summary-label">Tour Package</div>
          <div class="summary-value">${escapeHtml(packageName)}</div>
        </div>
      </div>
      <div class="summary-item">
        <div class="summary-icon"><i class="fas fa-calendar-alt"></i></div>
        <div class="summary-content">
          <div class="summary-label">Tour Date</div>
          <div class="summary-value">${escapeHtml(formattedDate)}</div>
        </div>
      </div>
      <div class="summary-item">
        <div class="summary-icon"><i class="fas fa-clock"></i></div>
        <div class="summary-content">
          <div class="summary-label">Time Slot</div>
          <div class="summary-value">${escapeHtml(timeDisplay)}</div>
        </div>
      </div>
      <div class="summary-item">
        <div class="summary-icon"><i class="fas fa-users"></i></div>
        <div class="summary-content">
          <div class="summary-label">Number of Guests</div>
          <div class="summary-value">
            ${quantities.adult > 0 ? `<span class="inline-flex items-center gap-1 mr-3"><i class="fas fa-user text-blue-500 text-xs"></i> ${quantities.adult} Adult${quantities.adult > 1 ? 's' : ''}</span>` : ''}
            ${quantities.children > 0 ? `<span class="inline-flex items-center gap-1"><i class="fas fa-child text-cyan-500 text-xs"></i> ${quantities.children} Child${quantities.children > 1 ? 'ren' : ''}</span>` : ''}
          </div>
        </div>
      </div>
    `;
    
    const bookingSummary = document.getElementById("bookingSummary");
    if (bookingSummary) bookingSummary.innerHTML = summaryHtml;
    
    const popupTotalPrice = document.getElementById("popupTotalPrice");
    if (popupTotalPrice) popupTotalPrice.textContent = `RM ${totalPrice}`;
  }

  // ----------------------------
  // Booking Popup Logic
  // ----------------------------
  const bookingPopup = document.getElementById("bookingPopup");
  const closePopup = document.getElementById("closePopup");
  const openBookingPopup = document.getElementById("openBookingPopup");

  if (openBookingPopup && bookingPopup) {
    openBookingPopup.addEventListener("click", () => {
      const selectedBtn = document.querySelector(".package.border-blue-500");
      if (!selectedBtn) return showToast("Please select a package.", "error");
      
      const dateValue = dateInput?.value || "";
      if (!dateValue) return showToast("Please choose a tour date.", "error");
      
      const adults = quantities.adult;
      const children = quantities.children;
      if (adults + children === 0) return showToast("Please select at least 1 passenger.", "error");
      
      const picker = document.getElementById("timePicker");
      if (picker && !picker.value && timePickerContainer && !timePickerContainer.classList.contains("hidden")) {
        return showToast("Please select a time slot.", "error");
      }
      
      renderEnhancedBookingSummary();
      
      const packageName = selectedBtn.dataset.name || "";
      if (packageInput) packageInput.value = packageName;
      if (dateHidden) dateHidden.value = dateValue;
      if (timeHidden) timeHidden.value = picker ? picker.value : selectedTime;
      if (adultsHidden) adultsHidden.value = quantities.adult;
      if (childrenHidden) childrenHidden.value = quantities.children;
      if (totalHidden) totalHidden.value = totalPriceEl?.textContent || "0";
      
      bookingPopup.classList.remove("hidden");
      bookingPopup.classList.add("flex");
      document.body.style.overflow = "hidden";
    });
  }

  if (closePopup && bookingPopup) {
    closePopup.addEventListener("click", () => {
      bookingPopup.classList.add("hidden");
      bookingPopup.classList.remove("flex");
      document.body.style.overflow = "";
    });
  }
  
  if (bookingPopup) {
    bookingPopup.addEventListener("click", (e) => {
      if (e.target === bookingPopup) {
        bookingPopup.classList.add("hidden");
        bookingPopup.classList.remove("flex");
        document.body.style.overflow = "";
      }
    });
  }

  // ----------------------------
  // Form Submission Handler
  // ----------------------------
  const customerForm = document.getElementById("customerForm");
  const confirmBtn = document.getElementById("confirmBookingBtn");
  const loadingOverlay = document.getElementById("loadingOverlay");

  if (customerForm) {
    customerForm.addEventListener("submit", (e) => {
      const termsCheckbox = document.getElementById("terms");
      if (!termsCheckbox || !termsCheckbox.checked) {
        e.preventDefault();
        showToast("Please accept the terms and conditions.", "error");
        return;
      }
      
      if (confirmBtn) {
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div><span class="ml-2">Processing...</span>';
      }
      
      if (loadingOverlay) {
        loadingOverlay.classList.remove("hidden");
        loadingOverlay.classList.add("flex");
      }
    });
  }

  // ----------------------------
  // Real-time validation for phone input
  // ----------------------------
  const phoneInput = document.getElementById("custPhone");
  if (phoneInput) {
    phoneInput.addEventListener("input", (e) => {
      let value = e.target.value.replace(/\D/g, "");
      if (value.length > 10) value = value.slice(0, 10);
      e.target.value = value;
    });
  }

  // ----------------------------
  // Mobile menu toggle
  // ----------------------------
  const menuBtn = document.getElementById("menu-btn");
  const mobileMenu = document.getElementById("mobile-menu");

  if (menuBtn && mobileMenu) {
    menuBtn.addEventListener("click", () => {
      const isOpen = mobileMenu.classList.contains("max-h-60");
      
      if (isOpen) {
        mobileMenu.classList.remove("max-h-60", "p-3");
        mobileMenu.classList.add("max-h-0", "p-0");
      } else {
        mobileMenu.classList.remove("max-h-0", "p-0");
        mobileMenu.classList.add("max-h-60", "p-3");
      }
    });
  }
});

/*rate*/
(function() {
      const overlay = document.getElementById('ratingModalOverlay');
      const panel = document.getElementById('ratingModalPanel');
      const openBtn = document.getElementById('openRatingModalBtn');
      const closeBtn = document.getElementById('closeRatingModalBtn');
      const submitBtn = document.getElementById('submitRatingBtn');
      const formError = document.getElementById('formErrorMsg');
      const formSuccess = document.getElementById('formSuccessMsg');
      
      function openModal() {
        overlay.classList.remove('invisible', 'opacity-0');
        overlay.classList.add('opacity-100', 'visible');
        requestAnimationFrame(() => {
          if (window.innerWidth >= 768) {
            panel.classList.remove('md:scale-95', 'md:opacity-0');
            panel.classList.add('md:scale-100', 'md:opacity-100');
          } else {
            panel.classList.remove('translate-y-full');
            panel.classList.add('translate-y-0');
          }
        });
        document.body.style.overflow = 'hidden';
      }
      
      function closeModal() {
        if (window.innerWidth >= 768) {
          panel.classList.remove('md:scale-100', 'md:opacity-100');
          panel.classList.add('md:scale-95', 'md:opacity-0');
        } else {
          panel.classList.remove('translate-y-0');
          panel.classList.add('translate-y-full');
        }
        setTimeout(() => {
          overlay.classList.add('invisible', 'opacity-0');
          overlay.classList.remove('opacity-100', 'visible');
          document.body.style.overflow = '';
          formSuccess.classList.add('hidden');
          formError.classList.add('hidden');
        }, 300);
      }
      
      function getOtherValue(radioName, otherInputId) {
        const radios = document.getElementsByName(radioName);
        let selectedValue = '';
        for (let radio of radios) {
          if (radio.checked) {
            selectedValue = radio.value;
            break;
          }
        }
        const otherInput = document.getElementById(otherInputId);
        if (otherInput && otherInput.value.trim() !== '') {
          return selectedValue ? `${selectedValue} (Other: ${otherInput.value.trim()})` : otherInput.value.trim();
        }
        return selectedValue;
      }
      
      function handleSubmit() {
        const design = getOtherValue('design', 'designOther');
        const layout = getOtherValue('layout', 'layoutOther');
        const speed = getOtherValue('speed', 'speedOther');
        const issues = getOtherValue('issues', 'issuesOther');
        const missingFeatures = document.getElementById('missingFeatures')?.value.trim() || '';
        const dislikes = document.getElementById('dislikes')?.value.trim() || '';
        
        let improvement = '';
        const improvementRadios = document.getElementsByName('improvement');
        for (let radio of improvementRadios) {
          if (radio.checked) {
            improvement = radio.value;
            break;
          }
        }
        const improvementDetails = document.getElementById('improvementDetails')?.value.trim() || '';
        
        // Validation - check required fields
        if (!design || !layout || !speed || !issues || !improvement) {
          formError.classList.remove('hidden');
          formError.innerHTML = '<i class="fas fa-exclamation-circle mr-1"></i> Please fill in all required fields (*)';
          formSuccess.classList.add('hidden');
          return;
        }
        
        formError.classList.add('hidden');
        
        const feedbackData = {
          design, layout, speed, issues,
          missingFeatures,
          dislikes,
          improvement: improvement + (improvementDetails ? `: ${improvementDetails}` : ''),
          timestamp: new Date().toISOString()
        };
        
        console.log('Feedback Submitted:', feedbackData);
        
        formSuccess.innerHTML = `
          <div class="bg-green-600/20 text-green-300 rounded-lg py-2 px-3 flex items-center gap-2 border border-green-500/30">
            <i class="fas fa-check-circle"></i> Thank you for your valuable feedback!
          </div>
        `;
        formSuccess.classList.remove('hidden');
        
        // Reset form after 2 seconds and close
        setTimeout(() => {
          closeModal();
          // Reset form fields
          document.querySelectorAll('input[type="radio"]').forEach(r => r.checked = false);
          document.querySelectorAll('.other-input').forEach(i => i.value = '');
          document.querySelectorAll('textarea').forEach(t => t.value = '');
          formSuccess.classList.add('hidden');
        }, 2000);
      }
      
      if (openBtn) openBtn.addEventListener('click', openModal);
      if (closeBtn) closeBtn.addEventListener('click', closeModal);
      if (overlay) overlay.addEventListener('click', (e) => { if (e.target === overlay) closeModal(); });
      if (submitBtn) submitBtn.addEventListener('click', handleSubmit);
      
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && overlay && overlay.classList.contains('visible')) closeModal();
      });
      
      window.addEventListener('resize', () => {
        if (overlay && overlay.classList.contains('visible')) {
          const isDesktop = window.innerWidth >= 768;
          if (isDesktop) {
            panel.classList.remove('translate-y-full', 'translate-y-0');
            panel.classList.add('md:scale-100', 'md:opacity-100');
            panel.classList.remove('md:scale-95', 'md:opacity-0');
          } else {
            panel.classList.remove('md:scale-100', 'md:opacity-100');
            panel.classList.add('translate-y-0');
            panel.classList.remove('translate-y-full');
          }
        }
      });
    })();