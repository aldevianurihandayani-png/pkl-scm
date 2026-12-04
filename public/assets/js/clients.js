/* =========================================================
   Our Clients: logo berkedip dan berganti secara acak
   - Setiap kotak punya jadwal acak sendiri (tidak serentak)
   - Pergantian memakai fade opacity, layout tidak bergeser
   - Berhenti saat section tidak terlihat atau tab tidak aktif
   - Dimatikan bila pengguna memilih "kurangi gerakan"
   Data: assets/js/clients-data.js
   ========================================================= */
(function () {
  "use strict";

  var grid = document.querySelector("[data-client-rotator]");
  var data = window.SCM_CLIENTS;
  if (!grid || !Array.isArray(data) || !data.length) return;     // tanpa data: tampilan statis tetap dipakai

  var cfg = {
    intervalMin: 25000, intervalMax: 60000,
    startDelayMin: 2500, startDelayMax: 20000,
    fadeOut: 700, hold: 140, fadeIn: 850,
    minGap: 3000, maxBusy: 2
  };
  var user = window.SCM_CLIENTS_SETTINGS || {};
  Object.keys(user).forEach(function (k) { if (typeof user[k] === "number") cfg[k] = user[k]; });

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function rand(min, max) { return min + Math.random() * (max - min); }
  function pick(arr) { return arr[Math.floor(Math.random() * arr.length)]; }

  /* ---------- Bangun node logo (dibuat sekali, dipindah-pindah) ---------- */
  function buildNode(client) {
    var node = document.createElement("div");
    node.className = "client-logo";

    function showName() {
      var t = document.createElement("span");
      t.className = "asset-name";
      t.textContent = client.name;
      if (client.logo) t.title = "Logo belum tersedia: assets/img/" + client.logo;
      return t;
    }

    if (client.logo) {
      var img = new Image();
      img.alt = client.name;
      img.decoding = "async";
      img.addEventListener("error", function () { img.replaceWith(showName()); }, { once: true });
      img.src = "assets/img/" + client.logo;
      node.appendChild(img);
    } else {
      node.appendChild(showName());
    }
    return node;
  }

  /* ---------- Pasang ke kotak grid ---------- */
  var lis = Array.prototype.filter.call(grid.children, function (el) { return el.tagName === "LI"; });
  var slotCount = Math.min(lis.length, data.length);
  var nodes = data.map(buildNode);

  var slots = [];
  lis.forEach(function (li, i) {
    if (i >= slotCount) { li.hidden = true; return; }       // data lebih sedikit dari kotak
    var el = document.createElement("div");
    el.className = "client-slot";
    li.textContent = "";
    li.appendChild(el);
    el.appendChild(nodes[i]);
    slots.push({ el: el, node: nodes[i], busy: false, nextAt: 0 });
  });

  // Logo cadangan: sudah "memudar" agar muncul halus saat dipakai
  var hidden = nodes.slice(slotCount);
  hidden.forEach(function (n) { n.classList.add("is-fading"); });

  if (reduceMotion || slots.length < 2) return;             // tampilan statis

  /* ---------- Transisi ---------- */
  var busyCount = 0;
  var lastStart = 0;

  function fadeOut(node) { node.style.transitionDuration = cfg.fadeOut + "ms"; node.classList.add("is-fading"); }
  function fadeIn(node)  { node.style.transitionDuration = cfg.fadeIn + "ms";  node.classList.remove("is-fading"); }

  function finish(slot) {
    slot.busy = false;
    busyCount = Math.max(0, busyCount - 1);
    slot.nextAt = Date.now() + rand(cfg.intervalMin, cfg.intervalMax);
  }

  // Mode 1: ada logo cadangan -> logo yang tampil diganti logo cadangan acak
  function replace(slot) {
    var incoming = hidden.splice(Math.floor(Math.random() * hidden.length), 1)[0];
    var outgoing = slot.node;
    slot.busy = true; busyCount++;
    fadeOut(outgoing);
    setTimeout(function () {
      slot.el.replaceChild(incoming, outgoing);
      slot.node = incoming;
      hidden.push(outgoing);                                // tetap berstatus "memudar"
      void incoming.offsetWidth;                            // pastikan keadaan awal tercat
      setTimeout(function () {
        fadeIn(incoming);
        setTimeout(function () { finish(slot); }, cfg.fadeIn);
      }, cfg.hold);
    }, cfg.fadeOut);
  }

  // Mode 2: semua klien sudah tampil -> dua logo bertukar posisi
  function swap(a, b) {
    a.busy = true; b.busy = true; busyCount += 2;
    fadeOut(a.node); fadeOut(b.node);
    setTimeout(function () {
      var na = a.node, nb = b.node;
      a.el.appendChild(nb); b.el.appendChild(na);
      a.node = nb; b.node = na;
      void nb.offsetWidth; void na.offsetWidth;
      setTimeout(function () {
        fadeIn(a.node); fadeIn(b.node);
        setTimeout(function () { finish(a); finish(b); }, cfg.fadeIn);
      }, cfg.hold);
    }, cfg.fadeOut);
  }

  /* ---------- Penjadwal ---------- */
  var running = false;
  var timer = null;

  function seed() {
    var now = Date.now();
    slots.forEach(function (s) {
      if (!s.busy) s.nextAt = now + rand(cfg.startDelayMin, cfg.startDelayMax);
    });
  }

  function tick() {
    if (!running) return;
    var now = Date.now();
    if (busyCount >= cfg.maxBusy) return;                   // batasi yang bergerak bersamaan
    if (now - lastStart < cfg.minGap) return;               // jangan serentak
    var due = slots.filter(function (s) { return !s.busy && s.nextAt <= now; });
    if (!due.length) return;

    var slot = pick(due);
    if (hidden.length) {
      replace(slot);
    } else {
      var partners = slots.filter(function (s) { return s !== slot && !s.busy; });
      if (!partners.length) return;
      swap(slot, pick(partners));
    }
    lastStart = now;
  }

  function start() {
    if (running) return;
    running = true;
    seed();
    timer = setInterval(tick, 250);
  }
  function stop() {
    running = false;
    clearInterval(timer);
    timer = null;
  }

  var inView = false;
  function sync() {
    if (inView && !document.hidden) start(); else stop();
  }

  var section = grid.closest(".clients") || grid;
  if ("IntersectionObserver" in window) {
    new IntersectionObserver(function (entries) {
      inView = entries[0].isIntersecting;
      // beri waktu animasi muncul section selesai sebelum logo mulai berganti
      if (inView) setTimeout(sync, 1200); else sync();
    }, { threshold: 0.25 }).observe(section);
  } else {
    inView = true;
    sync();
  }
  document.addEventListener("visibilitychange", sync);
})();
