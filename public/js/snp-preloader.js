/* ==========================================================
   snp-preloader.js — Preloader tirai Kabinet Suluh Nusa 2026/2027
   Vanilla JS, tanpa library. Dimuat dengan `defer` dari layouts/app.blade.php.
   - Progres mengikuti event nyata: DOMContentLoaded, gambar (eager), font, window 'load'
   - Batas maksimum 4 detik sejak navigasi dimulai
   - Sekali per sesi (sessionStorage key: snp-preloader-seen)
   - Hormati prefers-reduced-motion
   ========================================================== */
(function () {
  'use strict';

  window.snpPreloaderReady = true;

  var root = document.documentElement;
  var el = document.getElementById('snp-preloader');
  if (!el) return;

  // Inline script di <head> memutuskan apakah preloader aktif sesi ini.
  if (!root.classList.contains('snp-active')) {
    if (el.parentNode) el.parentNode.removeChild(el);
    return;
  }

  // Simpan status agar preloader hanya tampil sekali per sesi
  try { sessionStorage.setItem('snp-preloader-seen', '1'); } catch (e) {}
  var reduce = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

  var MIN_VISIBLE = reduce ? 400 : 900;  // ms minimum agar logo dan progres tampil elegan tanpa memperlambat
  var MAX_WAIT = 3500;                   // ms batas maksimum pengaman
  var LOGO_OUT = 260;                    // jeda logo naik+fade sebelum tirai terbuka
  var CURTAIN = 1100 + 120;              // durasi animasi tirai

  var fill = el.querySelector('.snp-preloader__bar-fill');
  var bar = el.querySelector('.snp-preloader__bar');

  var startFallback = Date.now();
  function now() {
    return (window.performance && typeof performance.now === 'function')
      ? performance.now()
      : Date.now() - startFallback;
  }

  /* ---------- Pelacakan progres nyata ---------- */
  var total = 0;
  var done = 0;
  var loaded = false;
  var finished = false;
  var target = 0;
  var shown = 0;

  function recompute() {
    if (loaded) { target = 1; return; }
    var ratio = total ? done / total : 0;
    target = Math.max(target, ratio * 0.9); // 10% terakhir menunggu window 'load'
  }

  function task() {
    var called = false;
    total++;
    return function () {
      if (called) return;
      called = true;
      done++;
      recompute();
    };
  }

  // 1) DOM selesai di-parse
  var domTask = task();
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', domTask, { once: true });
  } else {
    domTask();
  }

  // 2) Gambar non-lazy di halaman
  Array.prototype.forEach.call(document.images, function (img) {
    if (img.loading === 'lazy' || el.contains(img)) return;
    var t = task();
    if (img.complete) {
      t();
    } else {
      img.addEventListener('load', t, { once: true });
      img.addEventListener('error', t, { once: true });
    }
  });

  // 3) Web font
  if (document.fonts && document.fonts.ready) {
    var fontTask = task();
    document.fonts.ready.then(fontTask, fontTask);
  }

  // 4) Halaman benar-benar selesai dimuat
  function onLoad() {
    loaded = true;
    recompute();
  }
  if (document.readyState === 'complete') {
    onLoad();
  } else {
    window.addEventListener('load', onLoad, { once: true });
  }

  recompute();

  /* ---------- Render loop ---------- */
  function render(value) {
    if (fill) fill.style.transform = 'scaleX(' + value.toFixed(4) + ')';
    if (bar) bar.setAttribute('aria-valuenow', String(Math.round(value * 100)));
  }

  function tick() {
    if (finished) return;
    shown += (target - shown) * (reduce ? 1 : 0.12);
    if (target - shown < 0.002) shown = target;
    render(shown);

    var t = now();
    if ((loaded && shown >= 1 && t >= MIN_VISIBLE) || t >= MAX_WAIT) {
      finish();
      return;
    }
    window.requestAnimationFrame(tick);
  }

  // Cadangan bila rAF tertahan (mis. tab di latar belakang)
  var hardStop = window.setTimeout(finish, Math.max(0, MAX_WAIT - now()));

  /* ---------- Urutan keluar ---------- */
  function finish() {
    if (finished) return;
    finished = true;
    window.clearTimeout(hardStop);
    render(1);

    el.classList.add('is-leaving'); // logo naik + fade + blur ringan

    window.setTimeout(function () {
      el.classList.add('is-opening'); // tirai kiri/kanan terbuka (kanan sedikit tertunda via CSS)
      root.classList.add('snp-reveal'); // konten fade-in
    }, reduce ? 0 : LOGO_OUT);

    window.setTimeout(cleanup, reduce ? 700 : LOGO_OUT + CURTAIN + 120);
  }

  function cleanup() {
    el.style.display = 'none';
    if (el.parentNode) el.parentNode.removeChild(el);
    root.classList.remove('snp-active', 'snp-lock', 'snp-reveal');
    try {
      document.dispatchEvent(new CustomEvent('snp:preloader-done'));
    } catch (e) { /* abaikan */ }
  }

  window.requestAnimationFrame(tick);
})();
