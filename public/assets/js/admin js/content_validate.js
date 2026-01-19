// ---------- helpers ----------
function showError(input, errorEl, message) {
  input.classList.add("border-red-500");
  errorEl.textContent = message;
  errorEl.classList.remove("hidden");
}

function clearError(input, errorEl) {
  input.classList.remove("border-red-500");
  errorEl.classList.add("hidden");
  errorEl.textContent = "";
}

function normalizeUrl(raw) {
  let v = (raw || "").trim();
  if (v === "") return "";

  // If user typed like "facebook.com/page" or "www.facebook.com/page"
  // auto add https://
  if (!/^https?:\/\//i.test(v)) {
    // if it looks like a domain (contains a dot) we assume url
    if (v.includes(".")) v = "https://" + v;
  }
  return v;
}

function isValidUrl(url) {
  try {
    new URL(url);
    return true;
  } catch {
    return false;
  }
}

// ---------- field handlers ----------
function handleUrlInput(input) {
  const error = document.getElementById(input.id + "-error");

  // auto-add https://
  const before = input.value;
  const after = normalizeUrl(before);

  if (after !== before) {
    const pos = input.selectionStart || after.length;
    input.value = after;
    // keep cursor near end (simple approach)
    input.setSelectionRange(
      pos + (after.length - before.length),
      pos + (after.length - before.length)
    );
  }

  // validate (empty is allowed)
  const val = input.value.trim();
  if (val === "") {
    clearError(input, error);
    return true;
  }

  if (!isValidUrl(val)) {
    showError(
      input,
      error,
      "Invalid URL format. Example: https://example.com/page"
    );
    return false;
  }

  clearError(input, error);
  return true;
}

function handleEmailInput(input) {
  const error = document.getElementById(input.id + "-error");
  const val = input.value.trim();
  const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (val === "") {
    clearError(input, error);
    return true;
  }

  if (!regex.test(val)) {
    showError(input, error, "Invalid email format. Example: name@email.com");
    return false;
  }

  clearError(input, error);
  return true;
}

function handleWhatsappInput(input) {
  const error = document.getElementById(input.id + "-error");

  // auto-add https:// if user typed wa.me/...
  const before = input.value;
  const after = normalizeUrl(before);
  if (after !== before) input.value = after;

  const val = input.value.trim();
  if (val === "") {
    clearError(input, error);
    return true;
  }

  // strict wa.me format
  const ok = /^https:\/\/wa\.me\/\d+$/i.test(val);
  if (!ok) {
    showError(
      input,
      error,
      "WhatsApp link must be like: https://wa.me/60123456789"
    );
    return false;
  }

  clearError(input, error);
  return true;
}

// ---------- modal control ----------
function openSaveModal() {
  // validate all fields before opening modal
  let valid = true;

  const urlIds = ["facebook", "instagram", "tiktok", "youtube", "website"];
  urlIds.forEach((id) => {
    const el = document.getElementById(id);
    if (el && !handleUrlInput(el)) valid = false;
  });

  const emailEl = document.getElementById("email");
  if (emailEl && !handleEmailInput(emailEl)) valid = false;

  const waEl = document.getElementById("whatsapp");
  if (waEl && !handleWhatsappInput(waEl)) valid = false;

  if (!valid) {
    // focus first invalid input
    const firstInvalid = document.querySelector(".border-red-500");
    if (firstInvalid) firstInvalid.focus();
    return;
  }

  document.getElementById("saveConfirmModal").showModal();
}

function closeSaveModal() {
  document.getElementById("saveConfirmModal").close();
}

function resetSocialForm() {
  document.getElementById("socialForm").reset();
  [
    "facebook",
    "instagram",
    "tiktok",
    "youtube",
    "whatsapp",
    "email",
    "website",
  ].forEach((id) => {
    const el = document.getElementById(id);
    const err = document.getElementById(id + "-error");
    if (el && err) clearError(el, err);
  });

}

