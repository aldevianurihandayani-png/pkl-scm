/* =========================================================
   Shafwah Creative Marketing (SCM) - Interaksi halaman Beranda
   Daftar fitur:
    1. Menu mobile (buka/tutup, klik di luar, tombol Esc)
    2. Menu aktif mengikuti section (scrollspy)
    3. Satu penangan scroll: header, tombol ke atas, parallax hero
    4. Animasi muncul saat scroll (Intersection Observer + stagger)
    5. Hero: jeda animasi dekorasi saat di luar layar
    6. Carousel logo unit bisnis (tak berujung, jeda saat hover,
       panah, geser sentuh/mouse)
    7. Slider testimoni (panah, geser sentuh, autoplay bila > 1 slide)
    8. Tombol kembali ke atas
    9. Placeholder otomatis untuk gambar yang belum tersedia
   10. Tahun hak cipta otomatis
   ========================================================= */
(function () {
  "use strict";

  // Beri tahu skrip pengaman di <head> bahwa main.js berhasil dimuat
  if (typeof window.__scmReady === "function") window.__scmReady();

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var header = document.getElementById("header");

  /* ---------- 1. Menu mobile ---------- */
  var toggle = document.querySelector(".nav-toggle");
  var nav = document.getElementById("menu-utama");

  function setMenu(open) {
    if (!toggle || !nav) return;
    toggle.setAttribute("aria-expanded", String(open));
    toggle.setAttribute("aria-label", open ? "Tutup menu" : "Buka menu");
    nav.classList.toggle("is-open", open);
  }

  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      setMenu(toggle.getAttribute("aria-expanded") !== "true");
    });
    nav.addEventListener("click", function (e) {
      if (e.target.closest("a")) setMenu(false);
    });
    document.addEventListener("click", function (e) {
      // Klik di luar header menutup menu
      if (nav.classList.contains("is-open") && !e.target.closest(".site-header")) setMenu(false);
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") setMenu(false);
    });
    window.addEventListener("resize", function () {
      if (window.innerWidth > 900) setMenu(false);
    });
  }

  /* ---------- 2. Scrollspy (menu aktif) ---------- */
  var navLinks = Array.prototype.slice.call(document.querySelectorAll(".main-nav a"));

  // Section -> menu yang disorot (section tanpa menu ikut menyorot menu terdekat)
  var spyMap = {
    beranda: "#beranda",
    "unit-bisnis": "#beranda",
    tentang: "#tentang",
    keunggulan: "#tentang",
    layanan: "#layanan",
    "alur-kerja": "#layanan",
    klien: null,            // menu Portofolio kini membuka halaman sendiri (portofolio.html)
    portofolio: null,
    testimoni: null,
    kontak: null
  };

  function setActive(hash) {
    navLinks.forEach(function (a) {
      var on = a.getAttribute("href") === hash;
      a.classList.toggle("is-active", on);
      if (on) a.setAttribute("aria-current", "page");
      else a.removeAttribute("aria-current");
    });
  }

  // Saat menu diklik, sorot langsung (tidak menunggu scroll selesai)
  navLinks.forEach(function (a) {
    a.addEventListener("click", function () { setActive(a.getAttribute("href")); });
  });

  if ("IntersectionObserver" in window) {
    var visible = {};
    var spy = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (en) { visible[en.target.id] = en.isIntersecting; });
        var order = Object.keys(spyMap);
        for (var i = 0; i < order.length; i++) {
          if (visible[order[i]]) { setActive(spyMap[order[i]]); return; }
        }
      },
      { rootMargin: "-40% 0px -55% 0px", threshold: 0 }
    );
    Object.keys(spyMap).forEach(function (id) {
      var el = document.getElementById(id);
      if (el) spy.observe(el);
    });
  }

  /* ---------- 3. Penangan scroll tunggal (header, ke atas, parallax) ---------- */
  var toTop = document.querySelector("[data-to-top]");
  var hero = document.getElementById("beranda");
  var parallaxEls = Array.prototype.slice.call(document.querySelectorAll("[data-parallax]")).map(function (el) {
    return { el: el, f: parseFloat(el.getAttribute("data-parallax")) || 0 };
  });
  var parallaxMQ = window.matchMedia("(min-width: 768px)");
  var scrollQueued = false;

  function applyScroll() {
    scrollQueued = false;
    var y = window.pageYOffset || document.documentElement.scrollTop || 0;

    if (header) header.classList.toggle("is-scrolled", y > 8);
    if (toTop) toTop.classList.toggle("is-visible", y > 520);

    // Parallax sangat halus, hanya di layar >= 768 px dan selama hero masih terlihat
    if (!reduceMotion && parallaxMQ.matches && hero && y < hero.offsetHeight * 1.3) {
      for (var i = 0; i < parallaxEls.length; i++) {
        parallaxEls[i].el.style.translate = "0 " + (y * parallaxEls[i].f).toFixed(2) + "px";
      }
    }
  }
  function queueScroll() {
    if (scrollQueued) return;
    scrollQueued = true;
    window.requestAnimationFrame(applyScroll);
  }
  window.addEventListener("scroll", queueScroll, { passive: true });
  window.addEventListener("resize", function () {
    if (!parallaxMQ.matches) parallaxEls.forEach(function (p) { p.el.style.translate = ""; });
    queueScroll();
  });
  applyScroll();

  /* ---------- 4. Animasi muncul saat scroll ---------- */
  // Elemen bertanda [data-reveal] dianimasikan sekali ketika masuk layar.
  // Wadah bertanda [data-stagger="ms"] membuat anak-anaknya muncul bergantian.
  (function initReveal() {
    var items = Array.prototype.slice.call(document.querySelectorAll("[data-reveal]"));
    var containers = Array.prototype.slice.call(document.querySelectorAll("[data-stagger]"));

    if (reduceMotion || !("IntersectionObserver" in window)) {
      items.forEach(function (el) { el.classList.add("is-visible"); });
      return;
    }

    // Jeda manual (data-delay) untuk elemen tunggal
    items.forEach(function (el) {
      var d = parseInt(el.getAttribute("data-delay"), 10);
      if (d) el.style.setProperty("--rd", d + "ms");
    });

    // Atur jeda bertingkat pada anak-anak wadah
    containers.forEach(function (c) {
      var step = parseInt(c.getAttribute("data-stagger"), 10) || 100;
      var kids = Array.prototype.filter.call(c.children, function (k) { return k.hasAttribute("data-reveal"); });
      kids.forEach(function (k, i) { k.style.setProperty("--rd", i * step + "ms"); });
      c._kids = kids;
    });

    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (en) {
          if (!en.isIntersecting) return;
          var el = en.target;
          el.classList.add("is-visible");
          if (el._kids) el._kids.forEach(function (k) { k.classList.add("is-visible"); });
          io.unobserve(el);
        });
      },
      { threshold: 0.12, rootMargin: "0px 0px -6% 0px" }
    );

    items.forEach(function (el) {
      var parent = el.parentElement;
      var inContainer = parent && parent.hasAttribute("data-stagger");
      if (!inContainer) io.observe(el);       // anak wadah dipicu oleh wadahnya
    });
    containers.forEach(function (c) { io.observe(c); });
  })();

  /* ---------- 5. Hero: jeda animasi dekorasi saat di luar layar ---------- */
  if (hero && "IntersectionObserver" in window) {
    new IntersectionObserver(function (entries) {
      hero.classList.toggle("is-offscreen", !entries[0].isIntersecting);
    }, { threshold: 0 }).observe(hero);
  }

  /* ---------- 6. Carousel logo unit bisnis (tak berujung) ---------- */
  // Menggeser track dengan transform (halus sampai sub-pixel, tanpa scrollbar,
  // tidak melebarkan halaman). Daftar logo digandakan agar putarannya tak putus.
  function initMarquee(root) {
    var viewport = root.querySelector(".logo-carousel__viewport");
    var track = root.querySelector(".logo-carousel__track");
    var prev = root.querySelector("[data-carousel-prev]");
    var next = root.querySelector("[data-carousel-next]");
    if (!viewport || !track) return;

    var originals = Array.prototype.slice.call(track.children);
    var autoplay = root.getAttribute("data-autoplay") === "true" && !reduceMotion;
    var SPEED = 36;                    // px per detik
    var x = 0;                         // posisi geser saat ini
    var setW = 0;                      // lebar satu rangkaian logo asli
    var anim = null;                   // animasi panah {from,to,start,dur}
    var hoverPause = false, focusPause = false, dragging = false;
    var inView = true, running = false, last = 0, resumeAt = 0;

    function measure() {
      setW = originals.reduce(function (sum, li) { return sum + li.getBoundingClientRect().width; }, 0);
    }
    function itemW() { return originals.length ? setW / originals.length : 0; }

    function wrap() {
      if (setW > 0) x = ((x % setW) + setW) % setW;
    }
    function render() {
      track.style.transform = "translate3d(" + (-x).toFixed(2) + "px,0,0)";
    }

    function build() {
      var oldW = setW;
      Array.prototype.slice.call(track.querySelectorAll("[data-clone]")).forEach(function (n) { n.remove(); });
      measure();
      if (setW <= 0) return;
      if (oldW > 0) x = (x / oldW) * setW;            // pertahankan posisi saat ukuran berubah
      var copies = Math.ceil(viewport.clientWidth / setW) + 1;
      for (var c = 0; c < copies; c++) {
        originals.forEach(function (li) {
          var clone = li.cloneNode(true);
          clone.setAttribute("aria-hidden", "true");
          clone.setAttribute("data-clone", "");
          Array.prototype.forEach.call(clone.querySelectorAll("img"), function (img) { img.loading = "eager"; });
          track.appendChild(clone);
          watchAssets(clone);
        });
      }
      wrap();
      render();
    }

    function ease(t) { return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2; }

    function slideBy(dir) {
      var dist = dir * itemW();
      if (reduceMotion) { x += dist; wrap(); render(); return; }
      var target = (anim ? anim.to : x) + dist;
      anim = { from: x, to: target, start: performance.now(), dur: 620 };
    }

    function shouldAutoplay() {
      return autoplay && !hoverPause && !focusPause && !dragging && !anim &&
        inView && !document.hidden && performance.now() >= resumeAt;
    }

    function tick(now) {
      if (!running) return;
      window.requestAnimationFrame(tick);
      var dt = last ? Math.min(now - last, 50) : 16;
      last = now;

      if (anim) {
        var t = Math.min((now - anim.start) / anim.dur, 1);
        x = anim.from + (anim.to - anim.from) * ease(t);
        if (t >= 1) { x = anim.to; anim = null; }
        wrap();
        render();
      } else if (shouldAutoplay()) {
        x += (SPEED * dt) / 1000;
        wrap();
        render();
      }
    }
    function start() {
      if (running) return;
      running = true; last = 0;
      window.requestAnimationFrame(tick);
    }
    function stop() { running = false; }

    // Panah
    if (prev) prev.addEventListener("click", function () { slideBy(-1); });
    if (next) next.addEventListener("click", function () { slideBy(1); });

    // Keyboard (saat daftar logo difokus)
    viewport.addEventListener("keydown", function (e) {
      if (e.key === "ArrowRight") { e.preventDefault(); slideBy(1); }
      if (e.key === "ArrowLeft") { e.preventDefault(); slideBy(-1); }
    });

    // Jeda saat kursor di atas carousel (mouse saja, bukan sentuhan)
    root.addEventListener("pointerenter", function (e) { if (e.pointerType === "mouse") hoverPause = true; });
    root.addEventListener("pointerleave", function (e) { if (e.pointerType === "mouse") hoverPause = false; });
    // Jeda saat difokus lewat keyboard
    root.addEventListener("focusin", function (e) {
      if (e.target.matches && e.target.matches(":focus-visible")) focusPause = true;
    });
    root.addEventListener("focusout", function () { focusPause = false; });

    // Geser dengan sentuhan atau mouse (drag)
    var startX = 0, startOff = 0, pid = null;
    viewport.addEventListener("pointerdown", function (e) {
      if (e.pointerType === "mouse" && e.button !== 0) return;
      dragging = true; anim = null; pid = e.pointerId;
      startX = e.clientX; startOff = x;
      viewport.classList.add("is-dragging");
      try { viewport.setPointerCapture(pid); } catch (err) { /* abaikan */ }
    });
    viewport.addEventListener("pointermove", function (e) {
      if (!dragging || e.pointerId !== pid) return;
      x = startOff - (e.clientX - startX);
      wrap(); render();
    });
    function endDrag(e) {
      if (!dragging || (e && e.pointerId !== pid)) return;
      dragging = false; pid = null;
      viewport.classList.remove("is-dragging");
      resumeAt = performance.now() + 1200;       // lanjutkan otomatis setelah jeda singkat
    }
    viewport.addEventListener("pointerup", endDrag);
    viewport.addEventListener("pointercancel", endDrag);

    // Hanya berjalan saat terlihat dan tab aktif
    if ("IntersectionObserver" in window) {
      new IntersectionObserver(function (entries) {
        inView = entries[0].isIntersecting;
        if (inView) start(); else stop();
      }, { threshold: 0 }).observe(root);
    }
    document.addEventListener("visibilitychange", function () { last = 0; });

    // Bangun ulang saat lebar berubah
    var rt = null;
    function onResize() { clearTimeout(rt); rt = setTimeout(build, 150); }
    if ("ResizeObserver" in window) new ResizeObserver(onResize).observe(viewport);
    else window.addEventListener("resize", onResize);

    build();
    start();
  }

  document.querySelectorAll("[data-carousel]").forEach(initMarquee);

  /* ---------- 7. Slider testimoni ---------- */
  function initSlider(root) {
    var viewport = root.querySelector(".slider__viewport");
    var track = root.querySelector(".slider__track");
    var prev = root.querySelector("[data-slider-prev]");
    var next = root.querySelector("[data-slider-next]");
    if (!viewport || !track) return;

    var slides = Array.prototype.slice.call(track.children);
    var count = slides.length;
    var index = count > 1 ? 1 : 0;
    var timer = null;
    var animating = false;

    var hoverPause = false, focusPause = false, dragging = false;
    var AUTOPLAY_MS = 7000;

    root.classList.add("is-ready");

    /* BAGIAN BARU: Duplikasi kartu pertama dan terakhir */
    if (count > 1) {
      var firstClone = slides[0].cloneNode(true);
      var lastClone = slides[count - 1].cloneNode(true);

      firstClone.classList.add("is-loop-clone");
      lastClone.classList.add("is-loop-clone");

      firstClone.setAttribute("aria-hidden", "true");
      lastClone.setAttribute("aria-hidden", "true");

      firstClone.setAttribute("inert", "");
      lastClone.setAttribute("inert", "");

      track.appendChild(firstClone);
      track.insertBefore(lastClone, track.firstChild);
    }

    function render() {
      track.style.transform =
        "translate3d(" + (-index * 100) + "%,0,0)";

      var realIndex = count > 1
        ? (index - 1 + count) % count
        : index;

      slides.forEach(function (s, i) {
        var active = i === realIndex;

        s.classList.toggle("is-active", active);
        s.setAttribute("aria-hidden", String(!active));
        s.setAttribute(
          "aria-label",
          "Testimoni " + (i + 1) + " dari " + count
        );
      });

      /* Tandai kartu duplikat saat sedang ditampilkan */
      var children = track.children;

      if (count > 1) {
        children[0].classList.toggle("is-active", index === 0);
        children[children.length - 1].classList.toggle(
          "is-active",
          index === count + 1
        );
      }
    }

    /* BAGIAN BARU: Reset posisi setelah melewati kartu duplikat */
    track.addEventListener("transitionend", function (e) {
      if (e.target !== track || e.propertyName !== "transform") return;

      if (index === count + 1 || index === 0) {
        track.classList.add("is-resetting");

        index = index === count + 1 ? 1 : count;
        render();

        void track.offsetWidth;

        track.classList.remove("is-resetting");
      }

      animating = false;
    });

    function canAutoplay() {
      return count > 1 && !reduceMotion;
    }

    function stopAutoplay() {
      clearInterval(timer);
      timer = null;
    }

    function startAutoplay() {
      if (!canAutoplay() || timer) return;

      timer = setInterval(function () {
        if (
          !hoverPause &&
          !focusPause &&
          !dragging &&
          !animating &&
          !document.hidden
        ) {
          go(1);
        }
      }, AUTOPLAY_MS);
    }

    function restartAutoplay() {
      stopAutoplay();
      startAutoplay();
    }

    function go(dir) {
      if (count < 2) return;
      if (animating || dragging) return;

      animating = true;
      index += dir;

      render();
      restartAutoplay();
    }

    if (count < 2) {
      [prev, next].forEach(function (b) {
        if (b) b.setAttribute("aria-disabled", "true");
      });
    }

    if (prev) {
      prev.addEventListener("click", function () {
        go(-1);
      });
    }

    if (next) {
      next.addEventListener("click", function () {
        go(1);
      });
    }

    root.addEventListener("pointerenter", function (e) {
      if (e.pointerType === "mouse") hoverPause = true;
    });

    root.addEventListener("pointerleave", function (e) {
      if (e.pointerType === "mouse") hoverPause = false;
    });

    root.addEventListener("focusin", function (e) {
      if (e.target.matches && e.target.matches(":focus-visible")) {
        focusPause = true;
      }
    });

    root.addEventListener("focusout", function () {
      focusPause = false;
    });

    /* Geser dengan sentuhan atau mouse */
    var startX = 0, dx = 0, pid = null;

    viewport.addEventListener("pointerdown", function (e) {
      if (count < 2 || animating) return;
      if (e.pointerType === "mouse" && e.button !== 0) return;

      dragging = true;
      dx = 0;
      pid = e.pointerId;
      startX = e.clientX;

      track.classList.add("is-dragging");
      viewport.classList.add("is-dragging");

      try {
        viewport.setPointerCapture(pid);
      } catch (err) {
        /* abaikan */
      }
    });

    viewport.addEventListener("pointermove", function (e) {
      if (!dragging || e.pointerId !== pid) return;

      dx = e.clientX - startX;

      track.style.transform =
        "translate3d(calc(" + (-index * 100) + "% + " + dx + "px),0,0)";
    });

    function endDrag(e) {
      if (!dragging || (e && e.pointerId !== pid)) return;

      dragging = false;
      pid = null;

      track.classList.remove("is-dragging");
      viewport.classList.remove("is-dragging");

      var threshold = Math.min(70, viewport.clientWidth * 0.15);

      if (dx <= -threshold) go(1);
      else if (dx >= threshold) go(-1);
      else render();

      dx = 0;
    }

    viewport.addEventListener("pointerup", endDrag);
    viewport.addEventListener("pointercancel", endDrag);

    document.addEventListener("visibilitychange", function () {
      if (document.hidden) stopAutoplay();
      else startAutoplay();
    });

    render();
    startAutoplay();
  }

  document.querySelectorAll("[data-slider]").forEach(initSlider);

  /* ---------- 8. Tombol kembali ke atas ---------- */
  if (toTop) {
    toTop.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
    });
  }

  /* ---------- 9. Placeholder aset yang belum tersedia ---------- */
  // Gambar bertanda data-asset yang gagal dimuat diganti kotak penanda
  // (atau teks nama untuk logo), sehingga tidak ada gambar pengganti yang salah.
  function showMissing(img) {
    var asset = img.getAttribute("data-asset") || img.getAttribute("src");
    var isLogo = !!img.closest(".unit-logo, .clients__grid");
    var el;

    if (isLogo) {
      el = document.createElement("span");
      el.className = "asset-name";
      el.textContent = img.alt || asset;
      el.title = "Logo belum tersedia: assets/img/" + asset;
    } else if (img.getAttribute("alt") === "") {
      // Gambar dekoratif (ikon alur kerja, foto profil): kotak kecil tanpa teks
      el = document.createElement("div");
      el.className = "asset-missing asset-missing--mini";
      el.setAttribute("aria-hidden", "true");
      el.title = "Aset belum tersedia: assets/img/" + asset;
    } else {
      el = document.createElement("div");
      el.className = "asset-missing";
      el.setAttribute("role", "img");
      el.setAttribute("aria-label", img.alt || "Gambar belum tersedia");
      el.innerHTML = "<span>Aset belum tersedia<small>assets/img/" + asset + "</small></span>";
    }
    img.replaceWith(el);
  }

  function watchAssets(scope) {
    Array.prototype.forEach.call((scope || document).querySelectorAll("img[data-asset]"), function (img) {
      if (img.__watched) return;
      img.__watched = true;
      if (img.complete && img.naturalWidth === 0 && img.loading !== "lazy" && img.getAttribute("src")) {
        showMissing(img);
      } else {
        img.addEventListener("error", function () { showMissing(img); }, { once: true });
      }
    });
  }
  watchAssets(document);
  // Dipakai halaman lain (portfolio.js) agar kartu yang dibuat lewat JS juga mendapat placeholder
  window.SCM = window.SCM || {};
  window.SCM.watchAssets = watchAssets;

  /* ---------- 10. Tahun hak cipta ---------- */
  Array.prototype.forEach.call(document.querySelectorAll("[data-year]"), function (el) {
    el.textContent = new Date().getFullYear();
  });
})();



/* =========================================================
   FORMULIR PERMINTAAN KONSULTASI SCM
   ========================================================= */

(function () {
  const form = document.getElementById("consultationForm");

  if (!form) return;

  const fields = {
    name: document.getElementById("consult-name"),
    email: document.getElementById("consult-email"),
    whatsapp: document.getElementById("consult-whatsapp"),
    service: document.getElementById("consult-service"),
    description: document.getElementById("consult-description")
  };

  function showError(field, message) {
    const errorElement = document.getElementById(
      field.id.replace("consult-", "") + "-error"
    );

    field.classList.remove("is-valid");
    field.classList.add("is-invalid");

    if (errorElement) {
      errorElement.textContent = message;
    }
  }

  function showValid(field) {
    const errorElement = document.getElementById(
      field.id.replace("consult-", "") + "-error"
    );

    field.classList.remove("is-invalid");
    field.classList.add("is-valid");

    if (errorElement) {
      errorElement.textContent = "";
    }
  }

  function validateForm() {
    let isValid = true;
    let firstInvalidField = null;

    function markInvalid(field, message) {
      showError(field, message);
      isValid = false;

      if (!firstInvalidField) {
        firstInvalidField = field;
      }
    }

    // Validasi nama lengkap
    if (!fields.name.value.trim()) {
      markInvalid(fields.name, "Nama lengkap wajib diisi.");
    } else {
      showValid(fields.name);
    }

    // Validasi email
    const emailValue = fields.email.value.trim();

    if (!emailValue) {
      markInvalid(fields.email, "Email wajib diisi.");
    } else if (!fields.email.checkValidity()) {
      markInvalid(
        fields.email,
        "Masukkan alamat email dengan format yang benar."
      );
    } else {
      showValid(fields.email);
    }

    // Validasi nomor WhatsApp
    const whatsappValue = fields.whatsapp.value.trim();
    const whatsappDigits = whatsappValue.replace(/\D/g, "");

    if (!whatsappValue) {
      markInvalid(fields.whatsapp, "Nomor WhatsApp wajib diisi.");
    } else if (
      !/^[+0-9\s().-]+$/.test(whatsappValue) ||
      whatsappDigits.length < 9 ||
      whatsappDigits.length > 15
    ) {
      markInvalid(
        fields.whatsapp,
        "Masukkan nomor WhatsApp yang valid (9–15 digit)."
      );
    } else {
      showValid(fields.whatsapp);
    }

    // Validasi pilihan layanan
    if (!fields.service.value) {
      markInvalid(fields.service, "Silakan pilih layanan yang diminati.");
    } else {
      showValid(fields.service);
    }

    // Validasi deskripsi kebutuhan
    if (!fields.description.value.trim()) {
      markInvalid(
        fields.description,
        "Deskripsi kebutuhan wajib diisi."
      );
    } else {
      showValid(fields.description);
    }

    if (firstInvalidField) {
      firstInvalidField.focus();
    }

    return isValid;
  }

  // Bersihkan pesan error saat pengguna memperbaiki input
  Object.values(fields).forEach(function (field) {
    field.addEventListener("input", function () {
      field.classList.remove("is-invalid");

      const errorElement = document.getElementById(
        field.id.replace("consult-", "") + "-error"
      );

      if (errorElement) {
        errorElement.textContent = "";
      }

      if (field.value.trim()) {
        field.classList.add("is-valid");
      } else {
        field.classList.remove("is-valid");
      }
    });

    field.addEventListener("change", function () {
      field.classList.remove("is-invalid");

      const errorElement = document.getElementById(
        field.id.replace("consult-", "") + "-error"
      );

      if (errorElement) {
        errorElement.textContent = "";
      }
    });
  });

  // Validasi sebelum formulir dikirim ke Laravel
  form.addEventListener("submit", function (event) {
    if (!validateForm()) {
      // Cegah pengiriman hanya jika data tidak valid
      event.preventDefault();
    }

    // Jika data valid, formulir akan dikirim secara normal
    // ke route Laravel contact-messages.store.
  });

})();


/* =========================================
   BRAND IDENTITY IMAGE SLIDER
========================================= */

document.addEventListener("DOMContentLoaded", function () {
  const sliders = document.querySelectorAll(".brand-identity-slider");

  sliders.forEach(function (slider) {
    const track = slider.querySelector(".brand-slider-track");
    const slides = slider.querySelectorAll(".brand-slide");
    const dots = slider.querySelectorAll(".brand-slider-dots button");

    if (!track || slides.length === 0) return;

    let currentIndex = 0;
    let autoSlide;
    let startX = 0;
    let currentX = 0;
    let isDragging = false;
    let hasMoved = false;

    const totalSlides = slides.length;
    const intervalTime = 3500;

    // Perbarui posisi gambar dan indikator
    function updateSlider() {
      track.style.transform =
        `translate3d(-${currentIndex * 100}%, 0, 0)`;

      dots.forEach(function (dot, index) {
        dot.classList.toggle(
          "active",
          index === currentIndex
        );

        dot.setAttribute(
          "aria-current",
          index === currentIndex ? "true" : "false"
        );
      });
    }

    function goToSlide(index) {
      currentIndex = (index + totalSlides) % totalSlides;
      updateSlider();
    }

    function nextSlide() {
      goToSlide(currentIndex + 1);
    }

    // Jalankan otomatis
    function startAutoSlide() {
      stopAutoSlide();

      autoSlide = setInterval(function () {
        if (!isDragging) {
          nextSlide();
        }
      }, intervalTime);
    }

    // Hentikan otomatis sementara
    function stopAutoSlide() {
      clearInterval(autoSlide);
    }


    // Klik dan drag indikator titik
    const dotsContainer = slider.querySelector(".brand-slider-dots");

    let isDraggingDots = false;

    function getNearestDot(clientX) {
      let nearestIndex = 0;
      let nearestDistance = Infinity;

      dots.forEach(function (dot, index) {
        const rect = dot.getBoundingClientRect();
        const center = rect.left + rect.width / 2;
        const distance = Math.abs(clientX - center);

        if (distance < nearestDistance) {
          nearestDistance = distance;
          nearestIndex = index;
        }
      });

      return nearestIndex;
    }

    // Klik indikator
    dots.forEach(function (dot, index) {
      dot.addEventListener("click", function () {
        if (isDraggingDots) return;

        goToSlide(index);
        startAutoSlide();
      });
    });

    // Mulai drag indikator
    if (dotsContainer) {
      dotsContainer.addEventListener("pointerdown", function (event) {
        if (event.button !== 0 && event.pointerType === "mouse") return;

        event.preventDefault();
        event.stopPropagation();

        isDraggingDots = true;
        stopAutoSlide();

        dotsContainer.setPointerCapture(event.pointerId);

        goToSlide(getNearestDot(event.clientX));
      });

      // Geser indikator
      dotsContainer.addEventListener("pointermove", function (event) {
        if (!isDraggingDots) return;

        goToSlide(getNearestDot(event.clientX));
      });

      // Selesai drag indikator
      function finishDotDragging() {
        if (!isDraggingDots) return;

        isDraggingDots = false;

        if (!slider.matches(":hover")) {
          startAutoSlide();
        }
      }

      dotsContainer.addEventListener("pointerup", finishDotDragging);
      dotsContainer.addEventListener("pointercancel", finishDotDragging);
    }


    // Hentikan ketika kursor berada di gambar
    slider.addEventListener("mouseenter", stopAutoSlide);

    slider.addEventListener("mouseleave", function () {
      if (!isDragging) {
        startAutoSlide();
      }
    });

    // Mulai menggeser
    slider.addEventListener("pointerdown", function (event) {
      if (
        event.target.closest(".brand-slider-dots") ||
        event.target.closest(".brand-slider-arrow")
      ) {
        return;
      }

      startX = event.clientX;
      currentX = startX;
      isDragging = true;
      hasMoved = false;

      stopAutoSlide();

      slider.classList.add("is-dragging");
      track.style.transition = "none";

      slider.setPointerCapture(event.pointerId);
    });

    // Gerakan mouse atau sentuhan
    slider.addEventListener("pointermove", function (event) {
      if (!isDragging) return;

      currentX = event.clientX;

      const distance = currentX - startX;

      if (Math.abs(distance) > 5) {
        hasMoved = true;
      }

      const percentage =
        (distance / slider.offsetWidth) * 100;

      track.style.transform =
        `translate3d(calc(-${currentIndex * 100}% + ${percentage}%), 0, 0)`;
    });

    // Selesaikan geseran
    function finishDragging() {
      if (!isDragging) return;

      const distance = currentX - startX;
      const threshold = slider.offsetWidth * 0.12;

      isDragging = false;
      slider.classList.remove("is-dragging");

      // Kembalikan animasi smooth
      track.style.transition = "";

      if (distance < -threshold) {
        goToSlide(currentIndex + 1);
      } else if (distance > threshold) {
        goToSlide(currentIndex - 1);
      } else {
        updateSlider();
      }

      if (!slider.matches(":hover")) {
        startAutoSlide();
      }
    }

    slider.addEventListener("pointerup", finishDragging);
    slider.addEventListener("pointercancel", finishDragging);

    slider.addEventListener("lostpointercapture", function () {
      if (isDragging) {
        finishDragging();
      }
    });

    // Posisi awal
    updateSlider();
    startAutoSlide();
  });
});