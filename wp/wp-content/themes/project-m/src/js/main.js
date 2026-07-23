// 1. Импортируем сам Swiper
import Swiper from "swiper";

// 2. Импортируем модули (обрати внимание на путь 'swiper/modules')
import { Navigation, Pagination } from "swiper/modules";

// 3. Импортируем стили
import "swiper/css";
import "swiper/css/navigation";
import "swiper/css/pagination";

// ... дальше идёт твой код инициализации слайдера
// ============================================
// OFFCANVAS MENU
// ============================================
const burger = document.querySelector(".burger");
const offcanvas = document.querySelector(".offcanvas");
const overlay = document.querySelector(".offcanvas-overlay");
const closeBtn = document.querySelector(".offcanvas__close");

function openMenu() {
  burger.classList.add("open");
  burger.setAttribute("aria-expanded", "true");
  offcanvas.classList.add("open");
  offcanvas.setAttribute("aria-hidden", "false");
  overlay.classList.add("open");
  document.body.classList.add("menu-open");
}

function closeMenu() {
  burger.classList.remove("open");
  burger.setAttribute("aria-expanded", "false");
  offcanvas.classList.remove("open");
  offcanvas.setAttribute("aria-hidden", "true");
  overlay.classList.remove("open");
  document.body.classList.remove("menu-open");
}

if (burger && offcanvas && overlay) {
  burger.addEventListener("click", () => {
    if (offcanvas.classList.contains("open")) {
      closeMenu();
    } else {
      openMenu();
    }
  });

  closeBtn.addEventListener("click", closeMenu);
  overlay.addEventListener("click", closeMenu);

  // Закрытие по Escape
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && offcanvas.classList.contains("open")) {
      closeMenu();
    }
  });
}

const sliderContainer = document.querySelector(".projects-slider");

if (sliderContainer) {
  // Считаем реальное количество слайдов
  const totalSlides = sliderContainer.querySelectorAll(".swiper-slide").length;

  // ГЛАВНОЕ ПРАВИЛО: loop можно включать только если слайдов строго больше, чем slidesPerView
  // На десктопе у нас будет 3 слайда. Значит, loop включаем только если проектов > 3.
  const enableLoop = totalSlides > 3;

  const swiper = new Swiper(".projects-slider", {
    modules: [Navigation, Pagination],

    // Базовые настройки (мобильные)
    slidesPerView: 1,
    spaceBetween: 20,
    loop: totalSlides > 1, // На мобильном loop работает, если слайдов > 1

    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
      // Скрываем точки, если слайд всего один
      hideOnClick: totalSlides <= 1,
    },

    // Адаптивность
    breakpoints: {
      768: {
        slidesPerView: 2,
        spaceBetween: 30,
        loop: totalSlides > 2, // На планшете loop, если слайдов > 2
      },
      1200: {
        slidesPerView: 3,
        spaceBetween: 30,
        loop: enableLoop, // На десктопе loop ТОЛЬКО если проектов > 3
      },
    },
  });
}
// ============================================
// FIXED HEADER
// ============================================
//const header = document.querySelector(".site-header");
//const headerTop = document.querySelector(".site-header__top");

//if (header) {
//  const headerHeight = header.offsetHeight;
//  const headerTopHeight = headerTop ? headerTop.offsetHeight : 0;
//  const totalHeight = headerHeight + headerTopHeight;

//  window.addEventListener("scroll", () => {
//    if (window.scrollY >= 10 && window.innerWidth > 993) {
//      header.classList.add("fixed_header");
//      document.querySelector("main").style.paddingTop = totalHeight + "px";
//    } else {
//      header.classList.remove("fixed_header");
//      document.querySelector("main").style.paddingTop = "0";
//    }
//  });
//}
