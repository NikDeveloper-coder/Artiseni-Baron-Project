const menuBtn = document.getElementById("menu-btn");
const menu = document.getElementById("mobile-menu");
const menuIcon = document.getElementById("menu-icon");
const closeIcon = document.getElementById("close-icon");
const header = document.getElementById("main-header");
const logoText = document.getElementById("logo-text");
const navLinks = document.querySelectorAll(".nav-item");
const menuBtnIcon = document.getElementById("menu-btn");

// Toggle mobile menu
menuBtn.addEventListener("click", () => {
  menu.classList.toggle("max-h-0");
  menu.classList.toggle("max-h-[300px]");
  menuIcon.classList.toggle("hidden");
  closeIcon.classList.toggle("hidden");
});

// Transparent → Glassy + color switch
window.addEventListener("scroll", () => {
  if (window.scrollY > 50) {
    header.classList.add(
      "bg-white/60",
      "backdrop-blur-xl",
      "shadow-lg",
      "border-b",
      "border-white/30"
    );
    logoText.classList.replace("text-white", "text-blue-700");
    navLinks.forEach((link) => {
      link.classList.replace("text-white", "text-gray-800");
    });
    menuBtnIcon.classList.replace("text-white", "text-gray-800");
  } else {
    header.classList.remove(
      "bg-white/60",
      "backdrop-blur-xl",
      "shadow-lg",
      "border-b",
      "border-white/30"
    );
    logoText.classList.replace("text-blue-700", "text-white");
    navLinks.forEach((link) => {
      link.classList.replace("text-gray-800", "text-white");
    });
    menuBtnIcon.classList.replace("text-gray-800", "text-white");
  }
});
