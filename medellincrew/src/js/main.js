console.log("*** JS working ***");
AOS.init({
  // Global settings:
  startEvent: "DOMContentLoaded", // name of the event dispatched on the document, that AOS should initialize on
  disableMutationObserver: false, // disables automatic mutations' detections (advanced)
  delay: 250, // values from 0 to 3000, with step 50ms
  duration: 400, // values from 0 to 3000, with step 50ms
  easing: "ease-in-out", // default easing for AOS animations
  once: true, // whether animation should happen only once - while scrolling down
});

const accordions = document.querySelectorAll(".js-accordion-item");

const resetAccordion = (elements) => {
  elements.forEach((elem) => {
    elem.classList.remove("is-active");
  });
};
accordions.forEach((acc) => {
  acc.addEventListener("click", function (e) {
    let state = acc.classList.contains("is-active") ? true : false;
    resetAccordion(accordions);
    if (!state) {
      acc.classList.toggle("is-active");
    }
  });
});

/* Responsive menu */
document.querySelectorAll(".js-hamburger").forEach((element) => {
  element.addEventListener("click", (event) => {
    element.classList.toggle("is-open");
    document.querySelector(".c-menu").classList.toggle("is-active");
    document.body.classList.toggle("is-fixed");
  });
});

/* Video component play */
document.querySelectorAll(".js-video-play").forEach((element) => {
  element.addEventListener("click", (event) => {
    const parent = element.closest(".js-video-poster");
    parent.classList.toggle("is-hidden");
  });
});

/* Card swiper */
if (document.querySelectorAll(".js-swiper-card")) {
  console.log("swiper js card exist");
  const swipers = document.querySelectorAll(".js-swiper-card");
  swipers.forEach((elem) => {
    setTimeout(() => {
      const swiper = new Swiper(`#${elem.id}`, {
        slidesPerView: 1,
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },
      });
    }, 100);
  });
}

/* Infinite carousel image */
if (document.querySelectorAll(".swiper-js-images")) {
  const swipers = document.querySelectorAll(".swiper-js-images");
  swipers.forEach((elem) => {
    setTimeout(() => {
      const swiper = new Swiper(`#${elem.id}`, {
        slidesPerView: "auto",
        height: 350,
        spaceBetween: 16,
        loop: true,
        speed: 1000,
        allowTouchMove: false,
        autoplay: {
          delay: 2000,
          disableOnInteraction: false,
        },
      });
    }, 100);
  });
}

/* Rentals swiper */
if (document.querySelectorAll(".swiper-js-rentals")) {
  const swipers = document.querySelectorAll(".swiper-js-rentals");
  swipers.forEach((elem) => {
    setTimeout(() => {
      const swiper = new Swiper(`#${elem.id}`, {
        slidesPerView: 1,
        spaceBetween: 16,
        loop: true,
        speed: 250,
        allowTouchMove: true,
        breakpoints: {
          980: {
            slidesPerView: 3,
          },
          680: {
            slidesPerView: 2,
          },
        },
      });
    }, 100);
  });
}
