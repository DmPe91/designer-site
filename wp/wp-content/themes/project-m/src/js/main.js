console.log("Project M ready");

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
