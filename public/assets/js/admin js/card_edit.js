const cardModal = document.getElementById("cardModal");
const cardSaveModal = document.getElementById("cardSaveModal");
const deleteModal = document.getElementById("deleteModal");

function openCardModal() {
  document.getElementById("cardModalTitle").textContent = "Add Card";
  document.getElementById("cardForm").reset();
  document.getElementById("card_id").value = "";
  document.getElementById("is_active").checked = true;

  hideError("heading");
  hideError("icon");

  // reset preview
  const p = document.getElementById("iconPreview");
  p.classList.add("hidden");
  p.src = "";

  cardModal.showModal();
}

function deleteModals() {
  deleteModal.showModal();
}

function editCard(c) {
  document.getElementById("cardModalTitle").textContent = "Edit Card";
  document.getElementById("card_id").value = c.id || "";
  document.getElementById("heading").value = c.heading || "";
  document.getElementById("description").value = c.description || "";
  document.getElementById("sort_order").value = c.sort_order || 0;

  document.getElementById("card_bg").value = c.card_bg || "#023e8a";
  document.getElementById("text_color").value = c.text_color || "#ffffff";
  document.getElementById("hover_bg").value = c.hover_bg || "#93c5fd";
  document.getElementById("hover_text").value = c.hover_text || "#d1d5db";
  document.getElementById("aos").value = c.aos || "zoom-in";
  document.getElementById("aos_delay").value = c.aos_delay || 0;
  document.getElementById("is_active").checked =
    parseInt(c.is_active ?? 1) === 1;

  hideError("heading");
  hideError("icon");

  // preview existing icon
  const p = document.getElementById("iconPreview");
  if (c.icon) {
    p.src = c.icon;
    p.classList.remove("hidden");
  } else {
    p.src = "";
    p.classList.add("hidden");
  }

  cardModal.showModal();
}

function closeCardModal() {
  cardModal.close();
}

// image preview when selecting new file
document.getElementById("icon").addEventListener("change", (e) => {
  hideError("icon");
  const file = e.target.files && e.target.files[0];
  const p = document.getElementById("iconPreview");

  if (!file) return;

  // simple client validation
  const allowed = ["image/jpeg", "image/png", "image/webp"];
  if (!allowed.includes(file.type)) {
    showError("icon", "Icon must be JPG, PNG, or WebP.");
    e.target.value = "";
    p.src = "";
    p.classList.add("hidden");
    return;
  }
  if (file.size > 10 * 1024 * 1024) {
    showError("icon", "Icon max size is 10MB.");
    e.target.value = "";
    p.src = "";
    p.classList.add("hidden");
    return;
  }

  p.src = URL.createObjectURL(file);
  p.classList.remove("hidden");
});

function showError(field, msg) {
  const el = document.getElementById(field);
  const err = document.getElementById(field + "-error");
  if (el) el.classList.add("border-red-500");
  if (err) {
    err.textContent = msg;
    err.classList.remove("hidden");
  }
}

function hideError(field) {
  const el = document.getElementById(field);
  const err = document.getElementById(field + "-error");
  if (el) el.classList.remove("border-red-500");
  if (err) {
    err.textContent = "";
    err.classList.add("hidden");
  }
}

function openCardSaveConfirm() {
  // require title
  const heading = document.getElementById("heading").value.trim();
  if (!heading) {
    showError("heading", "Title is required.");
    document.getElementById("heading").focus();
    return;
  }
  hideError("heading");

  cardSaveModal.showModal();
}
