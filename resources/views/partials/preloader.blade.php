{{--
    Preloader tirai Kabinet Suluh Nusa 2026/2027.
    Include sekali di layouts/app.blade.php tepat setelah @include('partials.pkse-ornaments').
    CSS: public/css/snp-preloader.css | JS: public/js/snp-preloader.js
    Tampil hanya bila <html> punya class .snp-active (diset inline script di <head>, sekali per sesi).
--}}
<div id="snp-preloader" class="snp-preloader" role="status" aria-live="polite" aria-label="Memuat halaman">
    <div class="snp-preloader__valance" aria-hidden="true"></div>
    <div class="snp-preloader__curtain snp-preloader__curtain--left" aria-hidden="true"></div>
    <div class="snp-preloader__curtain snp-preloader__curtain--right" aria-hidden="true"></div>

    <div class="snp-preloader__stage">
        <div class="snp-preloader__emblem">
            <div class="snp-preloader__glow" aria-hidden="true"></div>
            <div class="snp-preloader__deco" aria-hidden="true">
                <svg class="snp-preloader__spark snp-preloader__spark--1" focusable="false"><use href="#m-spark"/></svg>
                <svg class="snp-preloader__spark snp-preloader__spark--2" focusable="false"><use href="#m-spark"/></svg>
                <svg class="snp-preloader__spark snp-preloader__spark--3" focusable="false"><use href="#m-spark"/></svg>
                <svg class="snp-preloader__spark snp-preloader__spark--4" focusable="false"><use href="#m-spark"/></svg>
            </div>
            <img class="snp-preloader__logo" src="{{ asset('img/pkse/logo-kabinet-suluh-nusa.png') }}"
                alt="Logo Kabinet Suluh Nusa" width="563" height="800" decoding="async" fetchpriority="high">
        </div>

        <div class="snp-preloader__meta">
            <div class="snp-preloader__bar" role="progressbar" aria-label="Progres memuat halaman"
                aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                <span class="snp-preloader__bar-fill"></span>
            </div>
            <p class="snp-preloader__caption">Kabinet Suluh Nusa 2026/2027</p>
        </div>
    </div>
</div>
