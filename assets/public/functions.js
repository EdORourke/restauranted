document.addEventListener("DOMContentLoaded", (event) => {
  const target = document.querySelector(".rd-mobile-trigger");
  const nav = document.querySelector("nav.rd-main-nav");

  console.log("Functions are funtioning");

  target.addEventListener("click", () => {
    nav.classList.toggle("show-nav");
  });
  /**
   *
   */

  const activeNavTab = document.querySelector(".current-menu-item");
  const headerBkgd = document.querySelector(".rd-header-bkgd");
  const navContent = document.querySelector(
    ".wp-block-navigation-item__content"
  );
  let headerColor = "";
  let navColor = "";

  if (navContent) {
    const navStyles = window.getComputedStyle(navContent);
    navColor = navStyles.getPropertyValue("color");
  }
  if (headerBkgd) {
    const headerStyles = window.getComputedStyle(headerBkgd);
    headerColor = headerStyles.getPropertyValue("background-color");
  }
  if (activeNavTab) {
    activeNavTab.style.setProperty("--header-bg-color", headerColor);
    activeNavTab.style.setProperty("--header-nav-color", navColor);
  }
});
