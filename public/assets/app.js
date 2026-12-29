"use strict";

document.querySelectorAll("[data-confirm]").forEach((form) => {
  form.addEventListener("submit", (event) => {
    if (!window.confirm(form.dataset.confirm)) event.preventDefault();
  });
});

document.querySelectorAll("[data-password]").forEach((button) => {
  button.addEventListener("click", () => {
    const field = document.getElementById(button.dataset.password);
    const visible = field.type === "password";
    field.type = visible ? "text" : "password";
    button.textContent = visible ? "Ẩn" : "Hiện";
    button.setAttribute(
      "aria-label",
      visible ? "Ẩn mật khẩu" : "Hiện mật khẩu",
    );
  });
});

document.querySelector(".mobile-toggle")?.addEventListener("click", (event) => {
  const open = document.body.classList.toggle("nav-open");
  event.currentTarget.setAttribute("aria-expanded", String(open));
});

document.querySelector(".dismiss-flash")?.addEventListener("click", (event) => {
  event.currentTarget.closest(".flash").remove();
});

document.querySelectorAll('input[type="file"]').forEach((input) => {
  input.addEventListener("change", () => {
    const zone = input.closest(".upload-zone");
    if (zone && input.files.length) {
      zone.querySelector("strong").textContent = input.files[0].name;
    }
  });
});
