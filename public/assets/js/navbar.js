(function () {
    const header = document.getElementById("main-header");
    const logoText = document.getElementById("logo-text");
    const navItems = document.querySelectorAll(".nav-item");
    const menuBtn = document.getElementById("menu-btn");
    const mobileMenu = document.getElementById("mobile-menu");
    const menuIcon = document.getElementById("menu-icon");
    const closeIcon = document.getElementById("close-icon");
    const mobileLinks = document.querySelectorAll(".mobile-link");

    // ===== HEADER SCROLL COLOR SWITCH =====
    function setHeaderMode(scrolled) {
        if (scrolled) {
            // Background becomes light
            header.classList.add("bg-white/60", "backdrop-blur-xl", "shadow-lg", "border-white/30");
            header.classList.remove("bg-transparent", "border-transparent");

            // Text becomes dark
            logoText.classList.remove("text-white");
            logoText.classList.add("text-gray-900");

            navItems.forEach(a => {
                a.classList.remove("text-white");
                a.classList.add("text-gray-900");
            });

            menuBtn.classList.remove("text-white");
            menuBtn.classList.add("text-gray-900");

        } else {
            // Transparent on top
            header.classList.remove("bg-white/60", "backdrop-blur-xl", "shadow-lg", "border-white/30");
            header.classList.add("bg-transparent", "border-transparent");

            // Text becomes white
            logoText.classList.remove("text-gray-900");
            logoText.classList.add("text-white");

            navItems.forEach(a => {
                a.classList.remove("text-gray-900");
                a.classList.add("text-white");
            });

            menuBtn.classList.remove("text-gray-900");
            menuBtn.classList.add("text-white");
        }
    }

    function onScroll() {
        setHeaderMode(window.scrollY > 60);

        // Optional: close mobile menu when scrolling
        if (mobileMenu.classList.contains("open")) closeMobile();
    }

    window.addEventListener("scroll", onScroll);
    onScroll(); // init

    // ===== MOBILE MENU TOGGLE =====
    function openMobile() {
        mobileMenu.classList.add("open");
        mobileMenu.style.maxHeight = mobileMenu.scrollHeight + "px";
        menuIcon.classList.add("hidden");
        closeIcon.classList.remove("hidden");
        menuBtn.setAttribute("aria-expanded", "true");
    }

    function closeMobile() {
        mobileMenu.classList.remove("open");
        mobileMenu.style.maxHeight = "0px";
        menuIcon.classList.remove("hidden");
        closeIcon.classList.add("hidden");
        menuBtn.setAttribute("aria-expanded", "false");
    }

    menuBtn.addEventListener("click", () => {
        if (mobileMenu.classList.contains("open")) closeMobile();
        else openMobile();
    });

    // Close menu when clicking link
    mobileLinks.forEach(link => link.addEventListener("click", closeMobile));

    // Close if clicking outside header (optional)
    document.addEventListener("click", (e) => {
        const clickedInside = header.contains(e.target);
        if (!clickedInside && mobileMenu.classList.contains("open")) closeMobile();
    });

    // Keep menu height correct on resize
    window.addEventListener("resize", () => {
        if (mobileMenu.classList.contains("open")) {
            mobileMenu.style.maxHeight = mobileMenu.scrollHeight + "px";
        }
    });
})();