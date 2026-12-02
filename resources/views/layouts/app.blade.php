<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KSE Universitas Sriwijaya')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('FE_KSE/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    @php
        $assetVer = function (string $rel): string {
            $p = public_path($rel);
            return file_exists($p) ? (string) filemtime($p) : '20261203';
        };
    @endphp
    <link rel="stylesheet"
        href="{{ asset('css/pkse-theme.css') }}?v={{ $assetVer('css/pkse-theme.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/pkse-comdev.css') }}?v={{ $assetVer('css/pkse-comdev.css') }}">
    <!-- AOS (Animate On Scroll) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
    <!-- Preloader Kabinet Suluh Nusa (sekali per sesi) -->
    <link rel="stylesheet"
        href="{{ asset('css/snp-preloader.css') }}?v={{ $assetVer('css/snp-preloader.css') }}">
    <script>
        (function () {
            try {
                // Aktifkan preloader sekali per sesi (per tab) agar navigasi antar halaman tetap instan
                if (!sessionStorage.getItem('snp-preloader-seen')) {
                    document.documentElement.classList.add('snp-active', 'snp-lock');
                }
                // Pengaman bila script preloader gagal dimuat
                setTimeout(function () {
                    if (!window.snpPreloaderReady) document.documentElement.classList.remove('snp-active', 'snp-lock');
                }, 5000);
            } catch (e) { }
        })();
    </script>
    <script src="{{ asset('js/snp-preloader.js') }}?v={{ $assetVer('js/snp-preloader.js') }}" defer></script>
    @yield('styles')
</head>

<body>
    @include('partials.pkse-ornaments')
    @include('partials.preloader')

    <!-- Header -->
    <header class="header">
        <div class="container">
            <a href="{{ route('landing') }}" class="logo">
                <span class="logo-marks">
                    <img src="{{ asset('img/pkse/logo-pkse.png') }}" alt="Logo PKSE UNSRI">
                    <span class="sep"></span>
                    <img src="{{ asset('img/pkse/logo-kabinet-suluh-nusa.png') }}" alt="Logo Kabinet Suluh Nusa">
                </span>
                <span class="logo-text">PKSE UNIVERSITAS<br>SRIWIJAYA</span>
            </a>
            <button class="menu-toggle" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <nav class="nav">
                <a href="{{ route('landing') }}" @if(Route::currentRouteName() == 'landing') class="active-link"
                @endif>Home</a>
                <a href="{{ route('about') }}" @if(Route::currentRouteName() == 'about') class="active-link" @endif>About
                    Us</a>
                <a href="{{ route('programs') }}" @if(Route::currentRouteName() == 'programs') class="active-link"
                @endif>Programs</a>
                <div class="nav-dropdown" id="comdev-dropdown">
                    <button type="button"
                        class="nav-drop-btn @if(request()->routeIs('comdev.*')) active-link @endif"
                        aria-expanded="false" aria-haspopup="true">
                        Comdev
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="nav-drop-menu" role="menu">
                        @foreach(config('comdev') as $slug => $p)
                        <a href="{{ route('comdev.show', $slug) }}" class="nav-drop-item" role="menuitem">
                            <img class="nav-drop-thumb" src="{{ asset($p['image'] . '-sm.webp') }}" loading="lazy" decoding="async" width="42" height="42" alt="{{ $p['title'] }}">
                            <div>
                                <div class="nav-drop-title">{{ $p['title'] }}</div>
                                <div class="nav-drop-sub">{!! $p['nav_sub'] !!}</div>
                            </div>
                        </a>
                        @endforeach
                        <div class="nav-drop-foot">
                            <a href="{{ route('landing') }}#programs">Lihat Semua Program Comdev &rarr;</a>
                        </div>
                    </div>
                </div>
                <a href="{{ route('blog') }}" @if(Route::currentRouteName() == 'blog') class="active-link" @endif>Blog</a>
                <a href="{{ route('dokumen') }}" @if(Route::currentRouteName() == 'dokumen') class="active-link"
                @endif>Dokumen</a>
            </nav>
        </div>
    </header>

    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <svg class="orn" style="width:200px;height:200px;right:-50px;bottom:-60px;opacity:.18;transform:rotate(12deg)"
            aria-hidden="true">
            <use href="#ast-ice" />
        </svg>
        <svg class="orn hide-sm" style="width:26px;height:26px;right:24%;top:150px" aria-hidden="true">
            <use href="#m-spark" />
        </svg>
        <div class="logo-band">
            <div class="container">@include('partials.pkse-logo-strip')</div>
        </div>
        <div class="container">
            <div class="footer-content">
                <div class="footer-left">
                    <p class="footer-org-name">PAGUYUBAN KARYA SALEMBA EMPAT UNIVERSITAS SRIWIJAYA</p>
                    <p class="footer-address">
                        JL. Sarjana, Timbangan, Kecamatan Indralaya Utara, Kabupaten Ogan Ilir,
                        Sumatera Selatan 30862
                    </p>
                    <div class="social-icons">
                        <a href="#" class="social-icon" aria-label="Instagram"><svg width="18" height="18"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" />
                                <circle cx="12" cy="12" r="4" />
                                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" />
                            </svg></a>
                    </div>
                    <p class="footer-version mt-2 mb-0">V.1.0.0</p>
                </div>
                <div class="footer-right">
                    <!-- Footer right content can be added here -->
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>
    <script>
        // Mobile menu toggle
        const menuToggle = document.querySelector('.menu-toggle');
        const nav = document.querySelector('.nav');

        if (menuToggle && nav) {
            menuToggle.addEventListener('click', function () {
                nav.classList.toggle('active');
                menuToggle.classList.toggle('active');
            });

            const navLinks = nav.querySelectorAll('a');
            navLinks.forEach(link => {
                link.addEventListener('click', function () {
                    nav.classList.remove('active');
                    menuToggle.classList.remove('active');
                });
            });

            document.addEventListener('click', function (event) {
                const isClickInsideNav = nav.contains(event.target);
                const isClickOnToggle = menuToggle.contains(event.target);
                if (!isClickInsideNav && !isClickOnToggle && nav.classList.contains('active')) {
                    nav.classList.remove('active');
                    menuToggle.classList.remove('active');
                }
            });
        }

        // Navbar Comdev dropdown
        const comdevDrop = document.getElementById('comdev-dropdown');
        if (comdevDrop) {
            const dropBtn = comdevDrop.querySelector('.nav-drop-btn');
            function closeComdevMenu() {
                comdevDrop.classList.remove('open');
                if (dropBtn) dropBtn.setAttribute('aria-expanded', 'false');
            }
            if (dropBtn) {
                dropBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isOpen = comdevDrop.classList.toggle('open');
                    dropBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            }
            document.addEventListener('click', function (e) {
                if (!comdevDrop.contains(e.target)) closeComdevMenu();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeComdevMenu();
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            AOS.init({
                duration: 750,
                easing: 'ease-out-cubic',
                once: true,
                offset: 50,
                delay: 40
            });
        });
    </script>
    @yield('scripts')
</body>

</html>