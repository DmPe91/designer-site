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
  const totalSlides = sliderContainer.querySelectorAll(".swiper-slide").length;

  const swiper = new Swiper(".projects-slider", {
    modules: [Navigation, Pagination],
    slidesPerView: 1,
    spaceBetween: 16, // <-- Отступ для мобильных (заменяет твой gap)
    loop: totalSlides > 1,
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      768: {
        slidesPerView: 2,
        spaceBetween: 24, // <-- Отступ для планшета
        loop: totalSlides > 2,
      },
      1200: {
        slidesPerView: 3,
        spaceBetween: 30, // <-- Отступ для десктопа
        loop: totalSlides > 3,
      },
    },
  });
}

const sliderServices = document.querySelector(".services__slider");

if (sliderServices) {
  const totalSlides = sliderServices.querySelectorAll(".swiper-slide").length;

  const swiper = new Swiper(".services__slider", {
    modules: [Navigation, Pagination],
    slidesPerView: 1,
    spaceBetween: 16, // <-- Отступ для мобильных (заменяет твой gap)
    loop: totalSlides > 1,
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      768: {
        slidesPerView: 2,
        spaceBetween: 24, // <-- Отступ для планшета
        loop: totalSlides > 2,
      },
      1200: {
        slidesPerView: 3,
        spaceBetween: 30, // <-- Отступ для десктопа
        loop: totalSlides > 3,
      },
    },
  });
}

// ==========================================
// ФОРМА ЗАКАЗА УСЛУГИ (AJAX) + ИСПРАВЛЕНИЕ A11Y
// ==========================================
const modal = document.getElementById("orderModal");
const openBtns = document.querySelectorAll(".js-open-modal");

// Переменная для запоминания кнопки, которая открыла модалку
let lastFocusedElement = null;

if (modal && openBtns.length > 0) {
  const closeBtn = document.querySelector(".modal-close");
  const serviceNameDisplay = document.getElementById("modal-service-name");
  const serviceNameInput = document.getElementById("form-service-name");
  const form = document.getElementById("serviceOrderForm");
  const formStatus = document.getElementById("formStatus");
  const submitBtn = document.getElementById("submitBtn");
  const body = document.body;

  console.log("Модалка инициализирована успешно!");

  // Открытие модалки
  function openModal(serviceName, triggerElement) {
    // 1. ЗАПОМИНАЕМ элемент, на который нажали
    lastFocusedElement = triggerElement;

    if (serviceName) {
      serviceNameDisplay.textContent = serviceName;
      serviceNameInput.value = serviceName;
    }

    modal.classList.add("is-active");
    body.classList.add("modal-open");
    modal.setAttribute("aria-hidden", "false");

    if (form) {
      form.reset();
    }
    if (formStatus) {
      formStatus.innerHTML = "";
      formStatus.className = "form-status";
    }
  }

  // Закрытие модалки
  function closeModal() {
    modal.classList.remove("is-active");
    body.classList.remove("modal-open");
    modal.setAttribute("aria-hidden", "true");

    // 2. ВОЗВРАЩАЕМ ФОКУС на кнопку, которая открыла модалку
    if (lastFocusedElement) {
      lastFocusedElement.focus();
    }
  }

  // Обработчики открытия
  openBtns.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      const serviceName = btn.getAttribute("data-service");
      // Передаём саму кнопку (btn) вторым аргументом
      openModal(serviceName, btn);
      console.log("Модалка сработала");
    });
  });

  // Обработчики закрытия
  if (closeBtn) {
    closeBtn.addEventListener("click", closeModal);
  }

  modal.addEventListener("click", (e) => {
    if (e.target === modal) {
      closeModal();
    }
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && modal.classList.contains("is-active")) {
      closeModal();
    }
  });

  // ==========================================
  // ОТПРАВКА ФОРМЫ ЧЕРЕЗ AJAX
  // ==========================================
  if (form && submitBtn && formStatus) {
    form.addEventListener("submit", async (e) => {
      e.preventDefault();

      document
        .querySelectorAll(".form-error")
        .forEach((el) => (el.textContent = ""));
      formStatus.innerHTML = "";
      formStatus.className = "form-status";

      const name = form.querySelector('[name="name"]').value.trim();
      const contact = form.querySelector('[name="contact"]').value.trim();

      let hasError = false;

      if (!name) {
        showError(form.querySelector('[name="name"]'), "Введите имя");
        hasError = true;
      }

      if (!contact) {
        showError(form.querySelector('[name="contact"]'), "Введите контакт");
        hasError = true;
      }

      if (hasError) return;

      submitBtn.disabled = true;
      submitBtn.querySelector(".btn-text").style.display = "none";
      submitBtn.querySelector(".btn-loader").style.display = "inline";

      const formData = new FormData(form);
      formData.append("action", "submit_service_order");

      if (typeof serviceFormAjax !== "undefined" && serviceFormAjax.nonce) {
        formData.append("nonce", serviceFormAjax.nonce);
      }

      try {
        const response = await fetch(serviceFormAjax.ajaxurl, {
          method: "POST",
          body: formData,
        });

        const data = await response.json();

        if (data.success) {
          formStatus.textContent = data.data.message;
          formStatus.classList.add("form-status--success");
          form.reset();

          setTimeout(() => {
            closeModal();
          }, 3000);
        } else {
          formStatus.textContent = data.data.message;
          formStatus.classList.add("form-status--error");
        }
      } catch (error) {
        console.error("Ошибка AJAX:", error);
        formStatus.textContent =
          "Произошла ошибка. Пожалуйста, попробуйте позже.";
        formStatus.classList.add("form-status--error");
      } finally {
        submitBtn.disabled = false;
        submitBtn.querySelector(".btn-text").style.display = "inline";
        submitBtn.querySelector(".btn-loader").style.display = "none";
      }
    });

    function showError(input, message) {
      const errorSpan = input.parentElement.querySelector(".form-error");
      if (errorSpan) {
        errorSpan.textContent = message;
      }
      input.classList.add("input-error");

      input.addEventListener(
        "input",
        () => {
          input.classList.remove("input-error");
        },
        { once: true },
      );
    }
  }
}
document.querySelector(".faq__container").addEventListener("click", (e) => {
  const vopros = e.target.closest(".faq-card");
  if (!vopros) return;

  const isActive = vopros.classList.contains("active");
  const answer = vopros.querySelector(".faq-card__answer");

  // Закрываем все остальные открытые карточки
  document.querySelectorAll(".faq-card.active").forEach((box) => {
    if (box !== vopros) {
      box.classList.remove("active");
      const boxAnswer = box.querySelector(".faq-card__answer");
      if (boxAnswer) boxAnswer.style.maxHeight = "0";
    }
  });

  // Открываем или закрываем текущую
  if (!isActive) {
    vopros.classList.add("active");
    // Вычисляем точную высоту контента для плавной анимации
    answer.style.maxHeight = answer.scrollHeight + "px";
  } else {
    vopros.classList.remove("active");
    answer.style.maxHeight = "0";
  }
});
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
