<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KSE Universitas Sriwijaya')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('FE_KSE/style.css') }}">
    @yield('styles')
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <a href="{{ route('landing') }}" class="logo" style="text-decoration: none; color: inherit;">
                <img src="{{ asset('FE_KSE/asset/img/LOGO POLOSAN.png') }}" alt="KSE UNSRI Logo" class="logo-img">
                <span class="logo-text">KSE UNIVERSITAS SRIWIJAYA</span>
            </a>
            <button class="menu-toggle" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <nav class="nav">
                <a href="{{ route('landing') }}" @if(Route::currentRouteName() == 'landing') class="active-link" @endif>Home</a>
                <a href="{{ route('about') }}" @if(Route::currentRouteName() == 'about') class="active-link" @endif>About Us</a>
                <a href="{{ route('programs') }}" @if(Route::currentRouteName() == 'programs') class="active-link" @endif>Programs</a>
                <a href="{{ route('blog') }}" @if(Route::currentRouteName() == 'blog') class="active-link" @endif>Blog</a>
                <a href="{{ route('dokumen') }}" @if(Route::currentRouteName() == 'dokumen') class="active-link" @endif>Dokumen</a>
                <a href="{{ route('absen') }}" @if(Route::currentRouteName() == 'absen') class="active-link" @endif>Absen Kegiatan</a>
                <a href="{{ route('forum') }}" @if(Route::currentRouteName() == 'forum') class="active-link" @endif>Criticare Forum</a>
                <a href="{{ route('forum') }}" class="btn-primary nav-btn">CritiCare</a>
            </nav>
        </div>
    </header>

    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-left">
                    <div class="logo">
                        <img src="{{ asset('FE_KSE/asset/img/LOGO POLOSAN.png') }}" alt="KSE UNSRI Logo" class="logo-img">
                        <span class="logo-text">KSE UNIVERSITAS SRIWIJAYA</span>
                    </div>
                    <p class="footer-org-name">PAGUYUBAN KARYA SALEMBA EMPAT UNIVERSITAS SRIWIJAYA</p>
                    <p class="footer-address">
                        JL. Sarjana, Timbangan, Kecamatan Indralaya Utara, Kabupaten Ogan Ilir, 
                        Sumatera Selatan 30862
                    </p>
                    <div class="social-icons">
                        <a href="#" class="social-icon">📷</a>
                    </div>
                    <p class="footer-version mt-2 mb-0 small opacity-75">V.1.0.0</p>
                </div>
                <div class="footer-right">
                    <!-- Footer right content can be added here -->
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <script>
        // Mobile menu toggle
        const menuToggle = document.querySelector('.menu-toggle');
        const nav = document.querySelector('.nav');

        if (menuToggle && nav) {
            menuToggle.addEventListener('click', function() {
                nav.classList.toggle('active');
                menuToggle.classList.toggle('active');
            });

            const navLinks = nav.querySelectorAll('a');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    nav.classList.remove('active');
                    menuToggle.classList.remove('active');
                });
            });

            document.addEventListener('click', function(event) {
                const isClickInsideNav = nav.contains(event.target);
                const isClickOnToggle = menuToggle.contains(event.target);
                if (!isClickInsideNav && !isClickOnToggle && nav.classList.contains('active')) {
                    nav.classList.remove('active');
                    menuToggle.classList.remove('active');
                }
            });
        }
    </script>
    @yield('scripts')
</body>
</html>
