

document.addEventListener("DOMContentLoaded", () => {
  // ----------------------------
  // AOS
  // ----------------------------
  if (window.AOS) AOS.init();

  // ----------------------------
  // Toast
  // ----------------------------
  function showToast(message) {
    const toastMsg = document.getElementById("toastMessage");
    if (!toastMsg) return alert(message);

    toastMsg.className =
      "bg-blue-900 text-white px-6 py-3 rounded shadow opacity-0 transform transition-all duration-300 font-bold text-lg";
    toastMsg.textContent = message;

    toastMsg.classList.add("opacity-100", "scale-100");
    setTimeout(() => toastMsg.classList.remove("opacity-100"), 2000);
  }

  function checkStatus() {
    // Get the checkbox element by its ID
    var checkBox = document.getElementById("myCheck");
    // Get the element where the message will be displayed
    var messageArea = document.getElementById("statusMessage");

    // Check the 'checked' property
    if (checkBox.checked == true) {
      messageArea.innerHTML = "Checkbox is checked!";
    } else {
      messageArea.innerHTML = "Checkbox is not checked.";
    }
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
  // Package selection (DB driven)
  // ----------------------------
  const packageButtons = document.querySelectorAll(".package");
  const totalPriceEl = document.getElementById("totalPrice");

  const itineraryList = document.getElementById("itineraryList");
  const itineraryDetails = document.getElementById("itineraryDetails");

  const includedList = document.getElementById("includedList");
  const includedDetails = document.getElementById("includedDetails");

  const jettyList = document.getElementById("jettyList");     // <a>
  const jettyDetails = document.getElementById("jettyDetails");

  const timePickerContainer = document.getElementById("timePickerContainer");

  // Booking hidden inputs
  const packageInput = document.getElementById("packageInput");
  const dateHidden = document.getElementById("dateInput");
  const timeHidden = document.getElementById("timeInput");
  const adultsHidden = document.getElementById("adultsInput");
  const childrenHidden = document.getElementById("childrenInput");
  const totalHidden = document.getElementById("totalInput");

  let selectedBasePrice = 0;
  let selectedPackageName = "";
  let selectedType = ""; // "private" or "sharing"
  let selectedTime = "";
  let quantities = { adult: 0, children: 0 };

  const times = ["09:00", "10:00", "11:00", "12:00", "13:00", "14:00", "15:00"];

  function escapeHtml(str) {
    return String(str)
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");
  }

  function formatTimeToAMPM(time) {
    if (!time || !time.includes(":")) return time;
    const [hour, minute] = time.split(":").map(Number);
    const ampm = hour >= 12 ? "PM" : "AM";
    const displayHour = hour % 12 === 0 ? 12 : hour % 12;
    return `${displayHour}:${String(minute).padStart(2, "0")} ${ampm}`;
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

  function resetQty() {
    quantities = { adult: 0, children: 0 };
    const adultQtyEl = document.getElementById("adultQty");
    const childrenQtyEl = document.getElementById("childrenQty");
    if (adultQtyEl) adultQtyEl.textContent = "0";
    if (childrenQtyEl) childrenQtyEl.textContent = "0";
  }

  function setSelectedStyle(btn) {
    packageButtons.forEach((b) => b.classList.remove("border-blue-500", "bg-blue-50", "ring-2", "ring-blue-300"));
    btn.classList.add("border-blue-500", "bg-blue-50", "ring-2", "ring-blue-300");
  }

  function clearRightPanel() {
    if (itineraryList) itineraryList.innerHTML = "";
    if (includedList) includedList.innerHTML = "";

    // reset jetty icon link
    if (jettyList) {
      jettyList.href = "#";
      jettyList.classList.add("hidden");
    }

    if (itineraryDetails) itineraryDetails.open = false;
    if (includedDetails) includedDetails.open = false;
    if (jettyDetails) jettyDetails.open = false;
  }

  function hideTimePicker() {
    if (!timePickerContainer) return;
    timePickerContainer.classList.add("hidden");
    timePickerContainer.innerHTML = "";
    selectedTime = "";
  }

  function renderPrivateTimePicker() {
    if (!timePickerContainer) return;

    timePickerContainer.innerHTML = `
      <label for="timePicker" class="font-medium block mb-1">Select Time</label>
      <select id="timePicker" class="border rounded p-2 w-48">
        <option value="" selected disabled>Select a time</option>
        ${times.map((t) => `<option value="${t}">${formatTimeToAMPM(t)}</option>`).join("")}
      </select>
    `;
    timePickerContainer.classList.remove("hidden");

    const picker = document.getElementById("timePicker");
    picker.addEventListener("change", () => {
      selectedTime = picker.value;
    });
  }

  function updateTotal() {
    if (!totalPriceEl) return;

    let total = 0;
    const pax = quantities.adult + quantities.children;

    if (selectedType === "sharing") total = selectedBasePrice * pax;
    else if (selectedType === "private") total = selectedBasePrice;

    totalPriceEl.textContent = total.toFixed(2);

    // update hidden fields
    if (packageInput) packageInput.value = selectedPackageName;
    if (adultsHidden) adultsHidden.value = quantities.adult;
    if (childrenHidden) childrenHidden.value = quantities.children;
    if (totalHidden) totalHidden.value = total.toFixed(2);
    if (dateHidden && dateInput) dateHidden.value = dateInput.value || "";
  }

  // Turn array value (maps url or place text) into a valid href
  function buildJettyHrefFromLocations(locArr) {
    if (!Array.isArray(locArr) || locArr.length === 0) return "";

    // take first entry (you can expand later)
    const first = String(locArr[0] || "").trim();
    if (!first) return "";

    // if already a url
    if (/^https?:\/\//i.test(first)) return first;

    // else treat as place name and build google maps search
    return `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(first)}`;
  }

  // click package
  packageButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const isSelected = btn.classList.contains("border-blue-500");

      if (isSelected) {
        btn.classList.remove("border-blue-500", "bg-blue-50", "ring-2", "ring-blue-300");
        selectedBasePrice = 0;
        selectedPackageName = "";
        selectedType = "";
        resetQty();
        updateTotal();
        clearRightPanel();
        hideTimePicker();
        return;
      }

      setSelectedStyle(btn);

      selectedPackageName = btn.dataset.name || btn.innerText.trim();
      selectedBasePrice = parseFloat(btn.dataset.price || "0");

      // heuristic: if name contains "private"
      selectedType = selectedPackageName.toLowerCase().includes("private") ? "private" : "sharing";

      // read DB JSON arrays
      let itinerary = [];
      let included = [];
      let locationsArr = [];

      try { itinerary = JSON.parse(btn.dataset.itinerary || "[]"); } catch (e) {}
      try { included  = JSON.parse(btn.dataset.included  || "[]"); } catch (e) {}
      try { locationsArr = JSON.parse(btn.dataset.locations || "[]"); } catch (e) {}

      renderBullets(itineraryList, itinerary);
      renderBullets(includedList, included);

      // ✅ Jetty icon href (A tag)
      const jettyHref = buildJettyHrefFromLocations(locationsArr);

      if (jettyList) {
        if (jettyHref) {
          jettyList.href = jettyHref;
          jettyList.classList.remove("hidden");
        } else {
          jettyList.href = "#";
          jettyList.classList.add("hidden");
        }
      }


      if (itineraryDetails) itineraryDetails.open = true;
      if (includedDetails) includedDetails.open = true;
      if (jettyDetails) jettyDetails.open = true;

      if (selectedType === "private") renderPrivateTimePicker();
      else hideTimePicker();

      resetQty();
      updateTotal();
    });
  });

  // quantity buttons
  document.querySelectorAll(".quantity-btn").forEach((btn) => {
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

      const qtyEl = document.getElementById(type === "adult" ? "adultQty" : "childrenQty");
      if (qtyEl) qtyEl.textContent = quantities[type];

      updateTotal();
    });
  });

  // ----------------------------
  // Booking Popup
  // ----------------------------
  const bookingPopup = document.getElementById("bookingPopup");
  const closePopup = document.getElementById("closePopup");
  const openBookingPopup = document.getElementById("openBookingPopup");
  const bookingSummary = document.getElementById("bookingSummary");

  function formatDateDDMMYYYY(inputDate) {
    if (!inputDate) return "Not selected";
    const [y, m, d] = inputDate.split("-");
    return `${d}-${m}-${y}`;
  }

  function getSelectedBtn() {
    return document.querySelector(".package.border-blue-500");
  }

  if (openBookingPopup && bookingPopup && bookingSummary) {
    openBookingPopup.addEventListener("click", () => {
      const selectedBtn = getSelectedBtn();

      if (!selectedBtn) return showToast("⚠️ Please select a package.");

      const dateValue = dateInput?.value || "";
      if (!dateValue) return showToast("⚠️ Please choose a tour date.");

      const adults = quantities.adult;
      const children = quantities.children;
      if (adults + children === 0) return showToast("⚠️ Please select pax.");

      if (selectedType === "private") {
        const picker = document.getElementById("timePicker");
        const raw = picker?.value || "";
        if (!raw) return showToast("⚠️ Please select a time slot for private boat.");
        selectedTime = raw;
      }

      const totalPrice = totalPriceEl?.textContent || "0.00";
      const formattedDate = formatDateDDMMYYYY(dateValue);

      const timeText = selectedType === "private" ? formatTimeToAMPM(selectedTime) : "To be informed";

      bookingSummary.innerHTML = `
        <p><strong>Package:</strong> ${escapeHtml(selectedPackageName)}</p>
        <p><strong>Date:</strong> ${escapeHtml(formattedDate)}</p>
        <p><strong>Time Slot:</strong> ${escapeHtml(timeText)}</p>
        <p><strong>Adults:</strong> ${adults}</p>
        <p><strong>Children:</strong> ${children}</p>
        <p><strong>Total Price:</strong> RM ${escapeHtml(totalPrice)}</p>
      `;

      // hidden values
      if (packageInput) packageInput.value = selectedPackageName;
      if (dateHidden) dateHidden.value = dateValue;
      if (timeHidden) timeHidden.value = selectedType === "private" ? selectedTime : "";
      if (adultsHidden) adultsHidden.value = adults;
      if (childrenHidden) childrenHidden.value = children;
      if (totalHidden) totalHidden.value = totalPrice;

      bookingPopup.classList.remove("hidden");
      bookingPopup.classList.add("flex");
    });
  }

  if (closePopup && bookingPopup) {
    closePopup.addEventListener("click", () => {
      bookingPopup.classList.add("hidden");
      bookingPopup.classList.remove("flex");
    });
  }

  // ----------------------------
  // FETCH submit with CSRF + JSON
  // ----------------------------
  const form = document.getElementById("customerForm");
  if (form) {
    const csrfInput = form.querySelector('input[name="csrf_test_name"]'); // exact tokenName

    form.addEventListener("submit", async (e) => {
      e.preventDefault();

      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      const bookingData = {
        name: document.getElementById("custName")?.value || "",
        email: document.getElementById("custEmail")?.value || "",
        phone: document.getElementById("custPhone")?.value || "",
        location: document.getElementById("custLocation")?.value || "",
        HPtime : document.getElementById("hp_time")?.value || "",

        package: packageInput?.value || "",
        date: dateHidden?.value || "",
        time: timeHidden?.value || "",
        adults: parseInt(adultsHidden?.value || "0", 10),
        children: parseInt(childrenHidden?.value || "0", 10),
        total: parseFloat(totalHidden?.value || "0"),
      };

      if (!bookingData.package) return showToast("⚠️ Please select a package.");
      if (!bookingData.date) return showToast("⚠️ Please choose a tour date.");
      if ((bookingData.adults + bookingData.children) <= 0) return showToast("⚠️ Please select pax.");
      const checkBox = document.getElementById("terms");
      if(!checkBox.checked) return showToast("⚠️ Please agree to the terms and conditions.");

      const csrfToken = csrfInput?.value || "";

      try {
        const res = await fetch(form.action, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-Requested-With": "XMLHttpRequest",
            "X-CSRF-TOKEN": csrfToken,
          },
          body: JSON.stringify(bookingData),
        });

        const newToken = res.headers.get("X-CSRF-TOKEN");
        if (newToken && csrfInput) csrfInput.value = newToken;

        const result = await res.json();

        if (result.success) {
          window.location.href = result.redirect_url;
        } else {
          showToast(result.message || "❌ Failed to save bookingss");
        }
      } catch (err) {
        console.error(err);
        showToast("⚠️ Network/server error.");
      }
    });
  }

  // ----------------------------
  // Mobile menu toggle
  // ----------------------------
  const menuBtn = document.getElementById("menu-btn");
  const menuIcon = document.getElementById("menu-icon");
  const closeIcon = document.getElementById("close-icon");
  const mobileMenu = document.getElementById("mobile-menu");

  if (menuBtn && mobileMenu) {
    menuBtn.addEventListener("click", () => {
      const isOpen = mobileMenu.classList.contains("max-h-60");

      if (isOpen) {
        mobileMenu.classList.remove("max-h-60", "p-3");
        mobileMenu.classList.add("max-h-0", "p-0");
        menuIcon?.classList.remove("hidden");
        closeIcon?.classList.add("hidden");
      } else {
        mobileMenu.classList.remove("max-h-0", "p-0");
        mobileMenu.classList.add("max-h-60", "p-3");
        menuIcon?.classList.add("hidden");
        closeIcon?.classList.remove("hidden");
      }
    });
  }
});
