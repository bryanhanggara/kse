@extends('layouts.app')

@section('title', 'KSE Universitas Sriwijaya')

@section('content')
    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <h1 class="hero-subtitle">SHARING, NETWORKING, DEVELOPING</h1>
            <h2 class="hero-title">KABINET KOLABORATIF</h2>
            <p class="hero-description">
                PKSE UNSRI berkomitmen untuk menyatukan para penerima beasiswa dalam ikatan kekeluargaan serta 
                menciptakan ruang akselerasi dalam Leadership, Entrepreneurship, dan Community Development.
            </p>
            <a href="{{ route('about') }}" class="btn-primary btn-large">Learn More</a>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="statistics">
        <div class="container">
            <div class="stat-item">
                <div class="stat-number">56+</div>
                <div class="stat-label">Beswan Aktif</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">4</div>
                <div class="stat-label">Departemen</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">3</div>
                <div class="stat-label">Desa Binaan Comdev</div>
                <div class="stat-sublabel">Sukodadi, Payakabung, Cumanis Farm</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">50+</div>
                <div class="stat-label">Siswa Terbimbing di Rumbels</div>
            </div>
        </div>
    </section>

    <!-- Image and Description Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-images">
                    <div class="image-stack">
                        <img src="{{ asset('FE_KSE/asset/img/Frame 44377.png') }}" alt="Welcoming Party" class="image-back">
                        <img src="{{ asset('FE_KSE/asset/img/Frame 44380.png') }}" alt="PKSE Camp" class="image-front">
                        <div class="logo-overlay">
                            <img src="{{ asset('FE_KSE/asset/img/LOGO POLOSAN.png') }}" alt="KSE Logo" class="overlay-logo">
                        </div>
                    </div>
                </div>
                <div class="about-text">
                    <p>
                        Dengan landasan Sharing, Networking, and Developing, PKSE UNSRI berkomitmen menciptakan 
                        ekosistem organisasi yang prestatif, inklusif, dan harmonis demi mencetak karakter mahasiswa 
                        yang berintegritas dan peduli terhadap isu sosial-kemasyarakatan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Community Development Section -->
    <section id="programs" class="comdev-section">
        <div class="container">
            <h2 class="section-title">COMMUNITY DEVELOPMENT</h2>
            <div class="cards-grid">
                <div class="card">
                    <h3 class="card-title">Bank Sampah Pelangi</h3>
                    <p class="card-description">
                        Kolaborasi dengan warga Sukodadi dan Bank BTN untuk merevitalisasi sistem pengelolaan sampah 
                        menjadi nilai ekonomi, dilengkapi dengan motor pengangkut.
                    </p>
                </div>
                <div class="card">
                    <h3 class="card-title">KRIWESS (Keripik Jamur)</h3>
                    <p class="card-description">
                        Pemberdayaan para ibu di Desa Payakabung, mulai dari budidaya jamur tiram hingga produksi 
                        "Kriwees" (keripik jamur) yang tersertifikasi Halal dan siap dipasarkan.
                    </p>
                </div>
                <div class="card">
                    <h3 class="card-title">Eco-Enzyme</h3>
                    <p class="card-description">
                        Edukasi masyarakat untuk mengolah limbah organik rumah tangga menjadi cairan fermentasi 
                        multi guna dengan berbagai manfaat.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Transformation Journey Section -->
    <section class="journey-section">
        <div class="container">
            <h2 class="section-title">TRANSFORMATION JOURNEY</h2>
            <p class="section-subtitle">Dari Mahasiswa Biasa, Menjadi Luar Biasa</p>
            <div class="journey-cards">
                <div class="journey-card">
                    <div class="journey-number">01</div>
                    <h3 class="journey-title">The Foundation (Character Building)</h3>
                    <p class="journey-description">
                        Mengikuti Sriwijaya Camp, pelatihan kepemimpinan intensif untuk membangun mentalitas, 
                        kedisiplinan, dan ikatan batch.
                    </p>
                </div>
                <div class="journey-card">
                    <div class="journey-number">02</div>
                    <h3 class="journey-title">The Skillset (Research & Entrepreneurship)</h3>
                    <p class="journey-description">
                        Mengasah daya nalar kritis melalui Webinar & Kompetisi Karya Tulis Ilmiah (KTI), atau 
                        membangun jiwa entrepreneur dalam Entrepreneur Academy (EA).
                    </p>
                </div>
                <div class="journey-card">
                    <div class="journey-number">03</div>
                    <h3 class="journey-title">The Exposure (Career Readiness)</h3>
                    <p class="journey-description">
                        Persiapan kerja dunia nyata melalui Company Visit (Ex: Telkomsel, Nutrihub) dan sharing 
                        session "Secangkir Kopi with Alumni".
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Us Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-content">
                <div class="contact-info">
                    <h2 class="contact-title">Contact Us!</h2>
                    <p class="contact-description">Give us feedback and contact us for more information</p>
                </div>
                <form class="contact-form">
                    <input type="text" placeholder="Name" required>
                    <input type="email" placeholder="Email" required>
                    <textarea placeholder="Tuliskan pesanmu..." rows="5" required></textarea>
                    <button type="submit" class="btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </section>
@endsection
