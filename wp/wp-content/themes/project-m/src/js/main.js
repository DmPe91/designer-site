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

  console.log(form);
  // Открытие модалки
  function openModal(serviceName, triggerElement) {
    // 1. ЗАПОМИНАЕМ элемент, на который нажали
    lastFocusedElement = triggerElement;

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

  openBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const modalType = btn.dataset.modalType || "service";
      const serviceName = btn.dataset.service || "";
      const customTitle = btn.dataset.modalTitle || "";
      const customSubtitle = btn.dataset.modalSubtitle || "";

      // ОТЛАДКА — проверь, что приходит
      console.log("modalType:", modalType);
      console.log("serviceName:", serviceName);
      console.log("btn.dataset:", btn.dataset);

      const title = document.getElementById("modalTitle");
      const subtitle = document.getElementById("modalSubtitle");
      const serviceNameEl = document.getElementById("modal-service-name");
      const hiddenService = document.getElementById("form-service-name");

      if (modalType === "general") {
        // Режим «Обсудить проект»
        title.textContent = customTitle || "Обсудить проект";
        subtitle.style.display = "none";
        hiddenService.value = "Обсудить проект";
      } else {
        // Режим «Заказать услугу»
        title.textContent = customTitle || "Заказать услугу";
        subtitle.style.display = "";
        serviceNameEl.textContent = serviceName || "...";
        console.log("Установили текст:", serviceNameEl.textContent);
        hiddenService.value = serviceName;
      }

      // Показать модалку
      openModal("orderModal");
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
}
// ==========================================
// УНИВЕРСАЛЬНАЯ ОТПРАВКА ЛЮБОЙ ФОРМЫ ЧЕРЕЗ AJAX
// ==========================================
const ajaxForms = document.querySelectorAll(".js-ajax-form");

ajaxForms.forEach((form) => {
  const submitBtn = form.querySelector('button[type="submit"]');
  const btnText = submitBtn ? submitBtn.querySelector(".btn-text") : null;
  const btnLoader = submitBtn ? submitBtn.querySelector(".btn-loader") : null;
  const formStatus = form.querySelector(".form-status");

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    // 1. Очищаем предыдущие ошибки
    form.querySelectorAll(".form-error").forEach((el) => (el.textContent = ""));
    form
      .querySelectorAll(".input-error")
      .forEach((el) => el.classList.remove("input-error"));
    if (formStatus) {
      formStatus.innerHTML = "";
      formStatus.className = "form-status";
    }

    // 2. Валидация (проверяем конкретные поля внутри ЭТОЙ формы)
    const nameInput = form.querySelector('[name="name"]');
    const contactInput = form.querySelector('[name="contact"]');
    const agreementInput = form.querySelector('[name="agreement"]');

    let hasError = false;

    if (nameInput && !nameInput.value.trim()) {
      showError(nameInput, "Введите имя");
      hasError = true;
    }

    if (contactInput && !contactInput.value.trim()) {
      showError(contactInput, "Введите контакт");
      hasError = true;
    }

    if (agreementInput && !agreementInput.checked) {
      showError(agreementInput, "Необходимо дать согласие");
      hasError = true;
    }

    if (hasError) return;

    // 3. Блокируем кнопку и показываем лоадер
    if (submitBtn) {
      submitBtn.disabled = true;
      if (btnText) btnText.style.display = "none";
      if (btnLoader) btnLoader.style.display = "inline";
    }

    // 4. Собираем данные (action уже внутри formData благодаря скрытому полю!)
    const formData = new FormData(form);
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
        if (formStatus) {
          formStatus.textContent = data.data.message;
          formStatus.classList.add("form-status--success");
        }
        form.reset();

        // 5. Если это форма внутри модалки, закрываем модалку через 3 сек
        if (form.closest(".modal-overlay")) {
          setTimeout(() => {
            closeModal();
          }, 3000);
        }
      } else {
        if (formStatus) {
          formStatus.textContent = data.data.message;
          formStatus.classList.add("form-status--error");
        }
      }
    } catch (error) {
      console.error("Ошибка AJAX:", error);
      if (formStatus) {
        formStatus.textContent =
          "Произошла ошибка. Пожалуйста, попробуйте позже.";
        formStatus.classList.add("form-status--error");
      }
    } finally {
      // 6. Разблокируем кнопку
      if (submitBtn) {
        submitBtn.disabled = false;
        if (btnText) btnText.style.display = "inline";
        if (btnLoader) btnLoader.style.display = "none";
      }
    }
  });

  // Функция показа ошибки (локальная для каждой формы)
  function showError(input, message) {
    const formGroup = input.closest(".form-group");
    const errorSpan = formGroup ? formGroup.querySelector(".form-error") : null;

    if (errorSpan) {
      errorSpan.textContent = message;
    }
    input.classList.add("input-error");

    // Убираем ошибку при вводе
    input.addEventListener(
      "input",
      () => {
        input.classList.remove("input-error");
      },
      { once: true },
    );

    // Для чекбокса убираем ошибку при клике
    if (input.type === "checkbox") {
      input.addEventListener(
        "change",
        () => {
          input.classList.remove("input-error");
          if (errorSpan) errorSpan.textContent = "";
        },
        { once: true },
      );
    }
  }
});
// ==========================================
// FAQ АККОРДЕОН (Безопасная инициализация)
// ==========================================
const faqContainer = document.querySelector(".faq__container"); // Или .faq__list, проверь свой HTML

// Выполняем код ТОЛЬКО если элемент существует на странице
if (faqContainer) {
  faqContainer.addEventListener("click", (e) => {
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
      if (answer) {
        answer.style.maxHeight = answer.scrollHeight + "px";
      }
    } else {
      vopros.classList.remove("active");
      if (answer) {
        answer.style.maxHeight = "0";
      }
    }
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
