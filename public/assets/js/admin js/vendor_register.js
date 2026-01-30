document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("vendorForm");
  const modal = document.getElementById("confirmModal");
  const openConfirmBtn = document.getElementById("openConfirm");
  const confirmRegisterBtn = document.getElementById("confirmRegister");

  const togglePwd = document.getElementById("togglePwd");
  const passwordInput = document.getElementById("password");

  const cName = document.getElementById("cName");
  const cPhone = document.getElementById("cPhone");
  const cEmail = document.getElementById("cEmail");

  // If this JS is loaded on other admin pages, avoid crash
  if (!form) return;

  function setError(field, message) {
    const input = document.getElementById(field);
    const err = document.querySelector(`[data-error-for="${field}"]`);
    if (!input || !err) return;

    input.classList.add("input-error");
    err.textContent = message;
    err.classList.remove("hidden");
  }

  function clearError(field) {
    const input = document.getElementById(field);
    const err = document.querySelector(`[data-error-for="${field}"]`);
    if (!input || !err) return;

    input.classList.remove("input-error");
    err.textContent = "";
    err.classList.add("hidden");
  }

  function validate() {
    let ok = true;

    const name = (document.getElementById("name")?.value || "").trim();
    const phone = (document.getElementById("phone")?.value || "").trim();
    const email = (document.getElementById("email")?.value || "").trim();
    const password = passwordInput ? passwordInput.value : "";

    // clear
    ["name", "phone", "email", "password"].forEach(clearError);

    if (!name) {
      setError("name", "Vendor name is required.");
      ok = false;
    }

    if (!phone) {
      setError("phone", "Phone number is required.");
      ok = false;
    }

    if (!email) {
      setError("email", "Email is required.");
      ok = false;
    } else {
      // basic email format
      const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
      if (!emailOk) {
        setError("email", "Please enter a valid email address.");
        ok = false;
      }
    }

    if (!password) {
      setError("password", "Password is required.");
      ok = false;
    } else if (password.length < 6) {
      setError("password", "Password must be at least 6 characters.");
      ok = false;
    }

    return ok;
  }

  // Toggle password
  if (togglePwd && passwordInput) {
    togglePwd.addEventListener("click", (e) => {
      e.preventDefault();

      const isHidden = passwordInput.type === "password";
      passwordInput.type = isHidden ? "text" : "password";
      togglePwd.textContent = isHidden ? "Hide" : "Show";
    });
  }

  // Open confirm modal (only if valid)
  if (openConfirmBtn && modal) {
    openConfirmBtn.addEventListener("click", () => {
      if (!validate()) return;

      const name = (document.getElementById("name")?.value || "").trim();
      const phone = (document.getElementById("phone")?.value || "").trim();
      const email = (document.getElementById("email")?.value || "").trim();

      if (cName) cName.textContent = name || "-";
      if (cPhone) cPhone.textContent = phone || "-";
      if (cEmail) cEmail.textContent = email || "-";

      modal.showModal();
    });
  }

  // Confirm -> submit to backend
  if (confirmRegisterBtn) {
    confirmRegisterBtn.addEventListener("click", () => {
      // extra safety: if somehow fields changed, validate again
      if (!validate()) return;

      if (modal) modal.close();
      form.submit(); // ✅ posts to action="admin/vendor_save"
    });
  }

  // Live clear error on input
  ["name", "phone", "email", "password"].forEach((id) => {
    const el = document.getElementById(id);
    if (!el) return;

    el.addEventListener("input", () => clearError(id));
  });
});
