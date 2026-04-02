document.addEventListener("DOMContentLoaded", () => {
    const menuBtn = document.getElementById("menu-btn");
    const menu = document.getElementById("mobile-menu");
    const menuIcon = document.getElementById("menu-icon");
    const closeIcon = document.getElementById("close-icon");
    const header = document.getElementById("main-header");
    const logoText = document.getElementById("logo-text");
    const navLinks = document.querySelectorAll(".nav-item");

    // Toggle Mobile Menu
    if (menuBtn && menu) {
      menuBtn.addEventListener("click", () => {
        const isOpen = menu.classList.contains("max-h-0");
        
        if (isOpen) {
          menu.classList.remove("max-h-0");
          menu.classList.add("max-h-[500px]", "mt-2", "mb-4");
        } else {
          menu.classList.add("max-h-0");
          menu.classList.remove("max-h-[500px]", "mt-2", "mb-4");
        }

        // Toggle Icons
        menuIcon?.classList.toggle("hidden");
        closeIcon?.classList.toggle("hidden");
      });
    }

    // Scroll Effect
    window.addEventListener("scroll", () => {
      const isScrolled = window.scrollY > 50;
      
      if (isScrolled) {
        header.classList.add("bg-white/80", "backdrop-blur-xl", "shadow-lg", "border-b", "border-white/30");
        header.classList.remove("bg-transparent");
        
        logoText?.classList.replace("text-white", "text-blue-700");
        menuBtn?.classList.replace("text-white", "text-gray-800");
        
        navLinks.forEach(link => {
          link.classList.replace("text-white", "text-gray-800");
        });
      } else {
        header.classList.remove("bg-white/80", "backdrop-blur-xl", "shadow-lg", "border-b", "border-white/30");
        header.classList.add("bg-transparent");

        logoText?.classList.replace("text-blue-700", "text-white");
        menuBtn?.classList.replace("text-gray-800", "text-white");

        navLinks.forEach(link => {
          link.classList.replace("text-gray-800", "text-white");
        });
      }
    });
  });