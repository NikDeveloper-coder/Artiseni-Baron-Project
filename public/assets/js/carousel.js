var swiper = new Swiper(".multiple-slide-carousel", {
  loop: true,
  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },
  slidesPerView: 3,
  spaceBetween: 20,
  navigation: {
    nextEl: ".multiple-slide-carousel .swiper-button-next",
    prevEl: ".multiple-slide-carousel .swiper-button-prev",
  },
  breakpoints: {
    1082: {
      slidesPerView: 3,
      spaceBetween: 10,
    },
    768: {
      slidesPerView: 2,
      spaceBetween: 10,
    },
    300: {
      slidesPerView: 1,
      spaceBetween: 0,
    },
  },
});

const scroller = document.getElementById('vendorScroller');

if (scroller) {
  // Mouse wheel → horizontal scroll
  scroller.addEventListener('wheel', (e) => {
    if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
      e.preventDefault();
      scroller.scrollBy({
        left: e.deltaY,
        behavior: 'smooth'
      });
    }
  }, { passive: false });
}

// Arrow buttons
function scrollVendors(direction) {
  if (!scroller) return;
  scroller.scrollBy({
    left: direction * 420,
    behavior: 'smooth'
  });
}
