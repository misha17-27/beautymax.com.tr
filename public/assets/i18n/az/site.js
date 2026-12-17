"use strict";

/* Texts used by the scripts, per page language (<html lang>). */
const BM_LANG = (document.documentElement.lang || "az").slice(0, 2);
const BM_I18N = {
  az: {
    menuClose: "Menyunu bağla", menuOpen: "Menyunu açın", box: "qutusu", zoom: "şəklini böyüdün",
    captcha: "Zəhmət olmasa, robot olmadığınızı təsdiqləyin.",
    fields: { company: "Şirkət və ya klinikanın adı", person: "Yetkili", city: "Şəhər", email: "E-poçt", phone: "Telefon", message: "Ərizə qeydi" },
    hello: "Salam,", dealerIntro: "BeautyMax dilerliyi üçün müraciət etmək istəyirəm.", regards: "Hörmətlə.",
    dealerSubject: "BeautyMax Françayzinq Ərizəsi", copy: "Mətni kopyalayın", copied: "Mətn kopyalandı",
    copiedStatus: "Ərizə mətni kopyalandı.", selected: "Mətn seçildi. Kopyalamaq üçün Ctrl+C və ya Command+C düymələrini basın."
  },
  ru: {
    menuClose: "Закрыть меню", menuOpen: "Открыть меню", box: "упаковка", zoom: "— увеличить фото",
    captcha: "Пожалуйста, подтвердите, что вы не робот.",
    fields: { company: "Компания или клиника", person: "Контактное лицо", city: "Город", email: "E-mail", phone: "Телефон", message: "Комментарий к заявке" },
    hello: "Здравствуйте,", dealerIntro: "Хочу подать заявку на дилерство BeautyMax.", regards: "С уважением.",
    dealerSubject: "Заявка на дилерство BeautyMax", copy: "Скопировать текст", copied: "Текст скопирован",
    copiedStatus: "Текст заявки скопирован.", selected: "Текст выделен. Нажмите Ctrl+C или Command+C, чтобы скопировать."
  },
  en: {
    menuClose: "Close menu", menuOpen: "Open menu", box: "box", zoom: "— enlarge photo",
    captcha: "Please confirm that you are not a robot.",
    fields: { company: "Company or clinic", person: "Contact person", city: "City", email: "E-mail", phone: "Phone", message: "Application note" },
    hello: "Hello,", dealerIntro: "I would like to apply to become a BeautyMax dealer.", regards: "Kind regards.",
    dealerSubject: "BeautyMax Dealership Application", copy: "Copy the text", copied: "Text copied",
    copiedStatus: "The application text has been copied.", selected: "Text selected. Press Ctrl+C or Command+C to copy it."
  }
};
const L = BM_I18N[BM_LANG] || BM_I18N.az;
window.BM_I18N_LANG = BM_LANG;

const menu = document.querySelector(".menu-toggle");
const navigation = document.querySelector("#main-nav");

if (menu && navigation) {
  menu.hidden = false;
  function setMenu(open) {
    menu.setAttribute("aria-expanded", String(open));
    menu.setAttribute("aria-label", open ? L.menuClose : L.menuOpen);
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

/* Language picker: <details> opens it; here we close it on outside click,
   Escape or Tab away, and let the arrow keys move between languages. */
const langPicker = document.querySelector(".bm-lang-picker");
if (langPicker) {
  const langTrigger = langPicker.querySelector("summary");
  const langOptions = [...langPicker.querySelectorAll(".bm-lang-option")];
  const closeLang = (focusTrigger) => {
    if (!langPicker.open) return;
    langPicker.open = false;
    if (focusTrigger) langTrigger.focus();
  };
  document.addEventListener("click", (event) => {
    if (!langPicker.contains(event.target)) closeLang(false);
  });
  langPicker.addEventListener("toggle", () => {
    if (langPicker.open && menu && menu.getAttribute("aria-expanded") === "true") menu.click();
  });
  langPicker.addEventListener("focusout", (event) => {
    if (event.relatedTarget && !langPicker.contains(event.relatedTarget)) closeLang(false);
  });
  langPicker.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && langPicker.open) {
      event.preventDefault();
      closeLang(true);
      return;
    }
    if (event.key !== "ArrowDown" && event.key !== "ArrowUp") return;
    event.preventDefault();
    if (!langPicker.open) langPicker.open = true;
    const now = langOptions.indexOf(document.activeElement);
    let next;
    if (now === -1) {
      const currentLang = langOptions.findIndex((a) => a.getAttribute("aria-current") === "true");
      next = currentLang === -1 ? 0 : currentLang;
    } else {
      next = (now + (event.key === "ArrowDown" ? 1 : -1) + langOptions.length) % langOptions.length;
    }
    langOptions[next].focus();
  });
}

const catalog = document.querySelector("[data-catalog]");
if (catalog) {
  const filters = catalog.querySelector("[data-filters]");
  const cards = [...catalog.querySelectorAll("[data-product-category]")];
  const count = catalog.querySelector("[data-product-count]");
  const buttons = [...filters.querySelectorAll("[data-filter]")];
  // The word after the number comes from the page ("məhsul", "в коллекции", "products").
  const countUnit = count.textContent.replace(/^\s*\d+\s*/, "").trim();

  function selectFilter(filter) {
    let visible = 0;
    for (const card of cards) {
      card.hidden = filter !== "all" && card.dataset.productCategory !== filter;
      if (!card.hidden) visible += 1;
    }
    for (const button of buttons) {
      button.setAttribute("aria-pressed", String(button.dataset.filter === filter));
    }
    count.textContent = `${visible} ${countUnit}`;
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
    mainImage.alt = `${gallery.dataset.productName} ${L.box}, ${view.toLocaleLowerCase(BM_LANG)}`;
    main.setAttribute("aria-label", `${view} ${L.zoom}`);
    main.classList.toggle("show-back", next.hasAttribute("data-back"));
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
      alert(L.captcha);
      return;
    }
    const fields = ["company", "person", "city", "email", "phone", "message"].map((f) => [f, L.fields[f]]);
    const details = fields.flatMap(([field, label]) => {
      const value = String(data.get(field) || "").trim();
      return value ? [`${label}: ${value}`] : [];
    });
    const body = [L.hello, "", L.dealerIntro, "", ...details, "", L.regards].join("\r\n");
    const subject = encodeURIComponent(L.dealerSubject);
    mail.href = `mailto:${application.dataset.recipient}?subject=${subject}&body=${encodeURIComponent(body)}`;
    draft.value = body;
    const payload = { type: "dealer", lang: BM_LANG, website: String(data.get("website") || ""), "cf-turnstile-response": String(data.get("cf-turnstile-response") || "") };
    fields.forEach(([field]) => { payload[field] = String(data.get(field) || "").trim(); });
    fetch("/api/request", { method: "POST", headers: { "Content-Type": "application/json" }, credentials: "same-origin", body: JSON.stringify(payload) })
      .catch(() => {}).finally(() => { if (window.turnstile) window.turnstile.reset(); });
    result.hidden = false;
    status.focus();
    copy.textContent = L.copy;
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
      copy.textContent = L.copied;
      copyStatus.textContent = L.copiedStatus;
    } catch {
      draft.focus();
      draft.select();
      copyStatus.textContent = L.selected;
    }
  });
}

/* Keep header solid at page top, and half-opacity after scrolling. */
(function(){const h=document.querySelector(".site-header");if(!h)return;let scheduled=false;const update=()=>{h.classList.toggle("is-scrolled",window.scrollY>24);scheduled=false;};update();window.addEventListener("scroll",()=>{if(!scheduled){scheduled=true;window.requestAnimationFrame(update)}},{passive:true});})();

/* Clean homepage address when an old /index.html bookmark is opened. */
(function(){
  const m = window.location.pathname.match(/^(\/(?:ru|en))?\/index\.html$/);
  if(m && window.history && window.history.replaceState){
    window.history.replaceState(window.history.state, '', (m[1] || '') + '/' + window.location.search + window.location.hash);
  }
})();
