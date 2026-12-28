document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.querySelector(".menu-toggle");
  const nav = document.querySelector(".nav");
  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      const opened = nav.classList.toggle("is-open");
      toggle.setAttribute("aria-expanded", String(opened));
    });
  }

  // Demo-only search: filters visible cards by their text.
  document.querySelectorAll("[data-search-form]").forEach((form) => {
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      const input = form.querySelector("input");
      const query = (input?.value || "").trim().toLocaleLowerCase("fa");
      const cards = [...document.querySelectorAll("[data-searchable]")];
      if (!cards.length) {
        if (query) alert("جست‌وجو در این صفحه نمونه است؛ پس از اتصال به بک‌اند فعال می‌شود.");
        return;
      }
      let visible = 0;
      cards.forEach((card) => {
        const match = !query || card.textContent.toLocaleLowerCase("fa").includes(query);
        card.hidden = !match;
        if (match) visible++;
      });
      const status = document.querySelector("[data-search-status]");
      if (status) status.textContent = query ? `${visible} نتیجه پیدا شد.` : "";
    });
  });
});
