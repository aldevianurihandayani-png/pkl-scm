/* =========================================================
   Halaman Portofolio SCM
   - Filter kategori (dengan transisi halus)
   - Pagination (maks. 8 proyek per halaman)
   - Kartu muncul bertahap saat masuk layar
   - Status filter/halaman tersimpan di URL (?kategori=...&halaman=...)
   Data diambil dari assets/js/portfolio-data.js
   ========================================================= */
(function () {
  "use strict";

  var PAGE_SIZE = 8;

  var data = Array.isArray(window.SCM_PORTFOLIO) ? window.SCM_PORTFOLIO : [];
  var categories = Array.isArray(window.SCM_PORTFOLIO_CATEGORIES) ? window.SCM_PORTFOLIO_CATEGORIES : [{ key: "all", label: "All" }];

  var filtersEl = document.getElementById("pf-filters");
  var gridEl = document.getElementById("pf-grid");
  var pagerEl = document.getElementById("pf-pagination");
  var statusEl = document.getElementById("pf-status");
  if (!filtersEl || !gridEl || !pagerEl) return;

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var state = { cat: "all", page: 1 };
  var swapTimer = null;

  /* ---------- Util ---------- */
  function validCat(key) {
    return categories.some(function (c) { return c.key === key; });
  }
  function itemsFor(cat) {
    return cat === "all" ? data : data.filter(function (p) { return p.category === cat; });
  }
  function totalPages(cat) {
    return Math.max(1, Math.ceil(itemsFor(cat).length / PAGE_SIZE));
  }
  function catLabel(key) {
    var c = categories.filter(function (x) { return x.key === key; })[0];
    return c ? c.label : key;
  }
  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text != null) n.textContent = text;
    return n;
  }

  /* ---------- URL (?kategori=website&halaman=2) ---------- */
  function readURL() {
    try {
      var q = new URLSearchParams(window.location.search);
      var k = q.get("kategori");
      var h = parseInt(q.get("halaman"), 10);
      if (k && validCat(k)) state.cat = k;
      if (h > 0) state.page = h;
    } catch (e) { /* abaikan */ }
    state.page = Math.min(Math.max(1, state.page), totalPages(state.cat));
  }
  function writeURL() {
    try {
      var q = new URLSearchParams();
      if (state.cat !== "all") q.set("kategori", state.cat);
      if (state.page > 1) q.set("halaman", String(state.page));
      var qs = q.toString();
      history.replaceState(null, "", window.location.pathname + (qs ? "?" + qs : ""));
    } catch (e) { /* file:// pada sebagian browser menolak; aman diabaikan */ }
  }

  /* ---------- Filter ---------- */
  function renderFilters() {
    filtersEl.innerHTML = "";
    categories.forEach(function (c) {
      var b = el("button", "pf-chip", c.label);
      b.type = "button";
      b.setAttribute("data-cat", c.key);
      b.setAttribute("aria-pressed", String(c.key === state.cat));
      filtersEl.appendChild(b);
    });
  }
  function markFilters() {
    Array.prototype.forEach.call(filtersEl.children, function (b) {
      b.setAttribute("aria-pressed", String(b.getAttribute("data-cat") === state.cat));
    });
  }

  /* ---------- Kartu ---------- */
  var revealIO = null;
  if ("IntersectionObserver" in window && !reduceMotion) {
    revealIO = new IntersectionObserver(function (entries) {
      var shown = entries.filter(function (e) { return e.isIntersecting; });
      shown.forEach(function (e, i) {
        e.target.style.setProperty("--rd", i * 70 + "ms");
        e.target.classList.add("is-in");
        revealIO.unobserve(e.target);
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -4% 0px" });
  }

  function buildCard(p) {
    var card = el("article", "pf-card");

    var media = el("div", "pf-card__media");
    var img = document.createElement("img");
    img.src = p.image;
    img.alt = p.alt || p.title;
    img.width = 960;
    img.height = 720;
    img.loading = "lazy";
    img.decoding = "async";
    img.setAttribute("data-asset", p.image);
    media.appendChild(img);

    var body = el("div", "pf-card__body");
    body.appendChild(el("span", "tag", p.label || catLabel(p.category)));
    body.appendChild(el("h3", null, p.title));
    body.appendChild(el("p", null, p.description || ""));

    card.appendChild(media);
    card.appendChild(body);
    return card;
  }

  function renderGrid() {
    var list = itemsFor(state.cat);
    var start = (state.page - 1) * PAGE_SIZE;
    var pageItems = list.slice(start, start + PAGE_SIZE);

    gridEl.innerHTML = "";
    if (!pageItems.length) {
      var empty = el("p", "pf-empty", "Belum ada proyek pada kategori ini.");
      gridEl.appendChild(empty);
    }
    pageItems.forEach(function (p) {
      var card = buildCard(p);
      gridEl.appendChild(card);
      if (window.SCM && typeof window.SCM.watchAssets === "function") window.SCM.watchAssets(card);
      if (revealIO) revealIO.observe(card);
      else card.classList.add("is-in");
    });

    if (statusEl) {
      statusEl.textContent = "Menampilkan " + pageItems.length + " dari " + list.length + " proyek, kategori " +
        catLabel(state.cat) + ", halaman " + state.page + " dari " + totalPages(state.cat) + ".";
    }
  }

  /* ---------- Pagination ---------- */
  function pageList(current, total) {
    if (total <= 7) {
      var all = [];
      for (var i = 1; i <= total; i++) all.push(i);
      return all;
    }
    var out = [1];
    var from = Math.max(2, current - 1), to = Math.min(total - 1, current + 1);
    if (from > 2) out.push("...");
    for (var p = from; p <= to; p++) out.push(p);
    if (to < total - 1) out.push("...");
    out.push(total);
    return out;
  }

  function pagerButton(label, aria, onClick, extraClass) {
    var b = el("button", "pf-page" + (extraClass ? " " + extraClass : ""));
    b.type = "button";
    b.setAttribute("aria-label", aria);
    if (typeof label === "string") b.textContent = label;
    else b.appendChild(label);
    b.addEventListener("click", onClick);
    return b;
  }
  function arrowIcon(dir) {
    var svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
    svg.setAttribute("class", "icon");
    svg.setAttribute("aria-hidden", "true");
    var use = document.createElementNS("http://www.w3.org/2000/svg", "use");
    use.setAttribute("href", "#i-chev-" + dir);
    svg.appendChild(use);
    return svg;
  }

  function renderPager() {
    var total = totalPages(state.cat);
    pagerEl.innerHTML = "";
    pagerEl.hidden = total <= 1;      // satu halaman saja: pagination tidak perlu tampil
    if (total <= 1) return;

    if (state.page > 1) {
      pagerEl.appendChild(pagerButton(arrowIcon("left"), "Halaman sebelumnya", function () { goPage(state.page - 1); }, "pf-page--arrow"));
    }
    pageList(state.page, total).forEach(function (n) {
      if (n === "...") {
        var gap = el("span", "pf-page-gap", "…");
        gap.setAttribute("aria-hidden", "true");
        pagerEl.appendChild(gap);
        return;
      }
      var b = pagerButton(String(n), "Halaman " + n, function () { goPage(n); });
      if (n === state.page) b.setAttribute("aria-current", "page");
      pagerEl.appendChild(b);
    });
    if (state.page < total) {
      pagerEl.appendChild(pagerButton(arrowIcon("right"), "Halaman berikutnya", function () { goPage(state.page + 1); }, "pf-page--arrow"));
    }
  }

  /* ---------- Transisi pergantian isi ---------- */
  function swap(update, scrollToGrid) {
    clearTimeout(swapTimer);
    if (reduceMotion) {
      update();
      if (scrollToGrid) scrollToTop();
      return;
    }
    gridEl.style.minHeight = gridEl.offsetHeight + "px";     // cegah halaman melompat
    gridEl.classList.add("is-swapping");
    swapTimer = setTimeout(function () {
      update();
      gridEl.classList.remove("is-swapping");
      if (scrollToGrid) scrollToTop();
      setTimeout(function () { gridEl.style.minHeight = ""; }, 600);
    }, 230);
  }

  function scrollToTop() {
    var header = document.getElementById("header");
    var offset = (header ? header.offsetHeight : 80) + 120;
    var top = filtersEl.getBoundingClientRect().top + window.pageYOffset - offset;
    if (window.pageYOffset > top) {
      window.scrollTo({ top: Math.max(0, top), behavior: reduceMotion ? "auto" : "smooth" });
    }
  }

  function goCategory(key) {
    if (key === state.cat || !validCat(key)) return;
    state.cat = key;
    state.page = 1;
    markFilters();
    writeURL();
    swap(function () { renderGrid(); renderPager(); }, false);
  }
  function goPage(n) {
    var total = totalPages(state.cat);
    n = Math.min(Math.max(1, n), total);
    if (n === state.page) return;
    state.page = n;
    writeURL();
    swap(function () { renderGrid(); renderPager(); }, true);
  }

  /* ---------- Mulai ---------- */
  filtersEl.addEventListener("click", function (e) {
    var b = e.target.closest(".pf-chip");
    if (b) goCategory(b.getAttribute("data-cat"));
  });

  readURL();
  renderFilters();
  renderGrid();
  renderPager();
})();
