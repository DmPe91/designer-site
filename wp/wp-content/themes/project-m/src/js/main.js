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
