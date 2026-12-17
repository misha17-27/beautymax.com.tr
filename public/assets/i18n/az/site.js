"use strict";

const menu = document.querySelector(".menu-toggle");
const navigation = document.querySelector("#main-nav");

if (menu && navigation) {
  menu.hidden = false;
  function setMenu(open) {
    menu.setAttribute("aria-expanded", String(open));
    menu.setAttribute("aria-label", open ? "Menyunu bağla" : "Menyunu açın");
    navigation.classList.toggle("is-open", open);
  }
  menu.addEventListener("click", () => setMenu(menu.getAttribute("aria-expanded") !== "true"));
  navigation.addEventListener("click", (event) => {
    if (event.target.closest("a")) setMenu(false);
  });
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && menu.getAttribute("aria-expanded") === "true") {
      setMenu(false);
      menu.focus();
    }
  });
  window.matchMedia("(min-width: 861px)").addEventListener("change", () => setMenu(false));
}

const catalog = document.querySelector("[data-catalog]");
if (catalog) {
  const filters = catalog.querySelector("[data-filters]");
  const cards = [...catalog.querySelectorAll("[data-product-category]")];
  const count = catalog.querySelector("[data-product-count]");
  const buttons = [...filters.querySelectorAll("[data-filter]")];

  function selectFilter(filter) {
    let visible = 0;
    for (const card of cards) {
      card.hidden = filter !== "all" && card.dataset.productCategory !== filter;
      if (!card.hidden) visible += 1;
    }
    for (const button of buttons) {
      button.setAttribute("aria-pressed", String(button.dataset.filter === filter));
    }
    count.textContent = `${visible} məhsul`;
  }

  filters.hidden = false;
  filters.addEventListener("click", (event) => {
    const button = event.target.closest("[data-filter]");
    if (button) selectFilter(button.dataset.filter);
  });
}

const gallery = document.querySelector("[data-gallery]");
if (gallery) {
  const main = gallery.querySelector("[data-gallery-main]");
  const mainImage = main.querySelector("img");
  const controls = gallery.querySelector(".gallery-controls");
  const views = [...controls.querySelectorAll("[data-gallery-image]")];
  const lightbox = gallery.querySelector("dialog");
  const lightboxImage = lightbox.querySelector("img");
  controls.hidden = false;

  controls.addEventListener("click", (event) => {
    const next = event.target.closest("[data-gallery-image]");
    if (!next) return;
    const view = next.dataset.view;
    main.href = next.dataset.galleryImage;
    mainImage.src = main.href;
    mainImage.alt = `${gallery.dataset.productName} kutusu, ${view.toLocaleLowerCase("az")}`;
    main.setAttribute("aria-label", `${view} fotoğrafını büyüt`);
    main.classList.toggle("show-back", view === "Arxa tərəf");
    for (const button of views) button.setAttribute("aria-pressed", String(button === next));
  });

  if (typeof lightbox.showModal === "function") {
    main.addEventListener("click", (event) => {
      if (event.metaKey || event.ctrlKey || event.altKey || event.shiftKey) return;
      event.preventDefault();
      lightboxImage.src = main.href;
      lightboxImage.alt = mainImage.alt;
      lightbox.showModal();
    });
    lightbox.addEventListener("click", (event) => {
      if (event.target === lightbox) lightbox.close();
    });
    lightbox.addEventListener("close", () => main.focus());
  }
}

const application = document.querySelector("[data-application]");
if (application) {
  const result = application.querySelector("[data-application-result]");
  const status = application.querySelector("[data-application-status]");
  const mail = application.querySelector("[data-application-mail]");
  const copy = application.querySelector("[data-application-copy]");
  const draft = application.querySelector("[data-application-draft]");
  const copyStatus = application.querySelector("[data-copy-status]");
  application.hidden = false;
  document.querySelector("[data-application-fallback]").hidden = true;

  application.addEventListener("submit", (event) => {
    event.preventDefault();
    const data = new FormData(application);
    if (application.querySelector(".cf-turnstile") && !String(data.get("cf-turnstile-response") || "")) {
      alert("Zəhmət olmasa, robot olmadığınızı təsdiqləyin.");
      return;
    }
    const fields = [
      ["company", "Şirkət və ya klinikanın adı"],
      ["person", "Yetkili"],
      ["city", "İl"],
      ["email", "E-poçt"],
      ["phone", "Telefon"],
      ["message", "Ərizə qeydi"]
    ];
    const details = fields.flatMap(([field, label]) => {
      const value = String(data.get(field) || "").trim();
      return value ? [`${label}: ${value}`] : [];
    });
    const body = ["Salam,", "", "BeautyMax dilerliyi üçün müraciət etmək istəyirəm.", "", ...details, "", "Hörmətlə."].join("\r\n");
    const subject = encodeURIComponent("BeautyMax Françayzinq Ərizəsi");
    mail.href = `mailto:${application.dataset.recipient}?subject=${subject}&body=${encodeURIComponent(body)}`;
    draft.value = body;
    const payload = { type: "dealer", website: String(data.get("website") || ""), "cf-turnstile-response": String(data.get("cf-turnstile-response") || "") };
    fields.forEach(([field]) => { payload[field] = String(data.get(field) || "").trim(); });
    fetch("/api/request", { method: "POST", headers: { "Content-Type": "application/json" }, credentials: "same-origin", body: JSON.stringify(payload) })
      .catch(() => {}).finally(() => { if (window.turnstile) window.turnstile.reset(); });
    result.hidden = false;
    status.focus();
    copy.textContent = "Mətni kopyalayın";
    copyStatus.textContent = "";
  });

  application.addEventListener("input", () => {
    result.hidden = true;
    draft.value = "";
    mail.removeAttribute("href");
  });

  copy.addEventListener("click", async () => {
    try {
      await navigator.clipboard.writeText(draft.value);
      copy.textContent = "Mətn kopyalandı";
      copyStatus.textContent = "Ərizə mətni kopyalandı.";
    } catch {
      draft.focus();
      draft.select();
      copyStatus.textContent = "Mətn seçildi. Kopyalamaq üçün Ctrl+C və ya Command+C düymələrini basın.";
    }
  });
}

/* Keep header solid at page top, and half-opacity after scrolling. */
(function(){const h=document.querySelector(".site-header");if(!h)return;let scheduled=false;const update=()=>{h.classList.toggle("is-scrolled",window.scrollY>24);scheduled=false;};update();window.addEventListener("scroll",()=>{if(!scheduled){scheduled=true;window.requestAnimationFrame(update)}},{passive:true});})();

/* Clean homepage address when an old /index.html bookmark is opened. */
(function(){
  if(window.location.pathname === '/index.html' && window.history && window.history.replaceState){
    window.history.replaceState(window.history.state, '', '/' + window.location.search + window.location.hash);
  }
})();
