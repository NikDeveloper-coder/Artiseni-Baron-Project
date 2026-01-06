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
        spaceBetween: 30
    },
    768: {
        slidesPerView: 2,
        spaceBetween: 30
    },
    400: {
        slidesPerView: 1,
        spaceBetween: 0
    }
  }
 });