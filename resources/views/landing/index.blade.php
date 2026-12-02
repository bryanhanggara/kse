@extends('layouts.app')

@section('title', 'KSE Universitas Sriwijaya')

@section('content')
<!-- Hero Section -->
<section id="home" class="hero">
  <div class="collage" aria-hidden="true">
    <div class="tile t1" style="--fb:linear-gradient(135deg,#BFD8FF,#9FEAFF)"><img src="{{ asset('img/pkse/IMG_3553-lg.webp') }}" alt="Rapat Kerja Kabinet Suluh Nusa" fetchpriority="high" decoding="async" onerror="this.remove()"></div>
    <div class="tile t2" style="--fb:linear-gradient(135deg,#FFC2DC,#DDD8FE)"><img src="{{ asset('img/pkse/IMG_0972-lg.webp') }}" alt="Welcoming Party Beswan PKSE UNSRI" decoding="async" onerror="this.remove()"></div>
    <div class="tile t3" style="--fb:linear-gradient(160deg,#9FEAFF,#20BCED)"><img src="{{ asset('img/pkse/IMG_3527-lg.webp') }}" alt="Pembicara Rapat Kerja Suluh Nusa" fetchpriority="high" decoding="async" onerror="this.remove()"></div>
    <div class="tile t4" style="--fb:linear-gradient(135deg,#FF9ACB,#FC6C9C)"><img src="{{ asset('img/pkse/IMG_2878-lg.webp') }}" alt="Beswan PKSE UNSRI" decoding="async" onerror="this.remove()"></div>
    <div class="tile t5" style="--fb:linear-gradient(135deg,#7C8CE0,#072499)"><img src="{{ asset('img/pkse/IMG_3553-lg.webp') }}" alt="Pengurus PKSE UNSRI" decoding="async" onerror="this.remove()"></div>
  </div>
  <svg class="orn orn-ast o-soft" aria-hidden="true"><use href="#ast-pink"/></svg>
  <svg class="orn o-soft hide-sm" style="z-index:2;width:92px;height:92px;left:43%;top:-26px;transform:rotate(14deg)" aria-hidden="true"><use href="#ast-ice"/></svg>
  <svg class="orn o-soft hide-sm" style="z-index:2;width:58px;height:58px;right:23%;top:46%;transform:rotate(-12deg)" aria-hidden="true"><use href="#ast-indigo"/></svg>
  <svg class="orn o-glow" style="z-index:2;width:30px;height:30px;right:31%;top:18%;transform:rotate(18deg)" aria-hidden="true"><use href="#p-spark"/></svg>
  <svg class="orn hide-sm" style="z-index:2;width:26px;height:26px;right:9%;top:62%" aria-hidden="true"><use href="#m-spark"/></svg>
  <svg class="orn hide-sm" style="z-index:2;width:34px;height:34px;left:4%;top:9%;transform:rotate(10deg)" aria-hidden="true"><use href="#m-flower"/></svg>

  <div class="container">
    <div class="hero-copy" data-aos="fade-up" data-aos-duration="850">
      <h1 class="hero-subtitle">SHARING, NETWORKING, DEVELOPING</h1>
      <h2 class="hero-title">
        <img src="{{ asset('img/pkse/wordmark-suluh-nusa.png') }}" alt="Suluh Nusa" width="520" height="106">
        <svg class="orn orn-spark o-glow" aria-hidden="true"><use href="#m-spark"/></svg>
      </h2>
      <p class="hero-cabinet">Kabinet PKSE UNSRI 2026/2027</p>
      <a href="{{ route('about') }}" class="btn-primary btn-large">Learn More</a>
      @include('partials.pkse-logo-strip')
    </div>
  </div>
</section>

<!-- Statistics Section -->
<section class="statistics deco">
  <svg class="orn hide-sm" style="width:22px;height:22px;left:2.5%;top:40%" aria-hidden="true"><use href="#m-spark"/></svg>
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item" data-aos="fade-up" data-aos-delay="0"><div class="stat-number">73+</div><div class="stat-label">Beswan Aktif</div></div>
      <div class="stat-item" data-aos="fade-up" data-aos-delay="100"><div class="stat-number">4</div><div class="stat-label">Departemen</div></div>
      <div class="stat-item" data-aos="fade-up" data-aos-delay="200"><div class="stat-number">3</div><div class="stat-label">Program Comdev</div><div class="stat-sublabel">Bank Sampah Pelangi, Diwash, Budidaya Cacing</div></div>
      <div class="stat-item" data-aos="fade-up" data-aos-delay="300"><div class="stat-number">40+</div><div class="stat-label">Nasabah Aktif</div><div class="stat-sublabel">Bank Sampah Pelangi (4 RT)</div></div>
    </div>
  </div>
</section>

<!-- About Section -->
<section id="about" class="about-section deco">
  <svg class="orn o-soft" style="width:130px;height:130px;right:-38px;top:50px;transform:rotate(-10deg)" aria-hidden="true"><use href="#ast-pink"/></svg>
  <svg class="orn o-glow hide-sm" style="width:28px;height:28px;left:46%;bottom:70px" aria-hidden="true"><use href="#p-spark"/></svg>
  <div class="container">
    <div class="about-content">
      <div class="about-images" data-aos="fade-right" data-aos-duration="800">
        <div class="image-stack">
          <div class="tile image-back" style="--fb:linear-gradient(135deg,#BFD8FF,#20BCED)"><img src="{{ asset('img/pkse/IMG_0972-lg.webp') }}" alt="Welcoming Party PKSE UNSRI" loading="lazy" decoding="async" onerror="this.remove()"></div>
          <div class="tile image-front" style="--fb:linear-gradient(135deg,#FFC2DC,#FC6C9C)"><img src="{{ asset('img/pkse/IMG_3553-lg.webp') }}" alt="Rapat Kerja PKSE UNSRI" loading="lazy" decoding="async" onerror="this.remove()"></div>
          <svg class="orn o-soft" style="z-index:3;width:80px;height:80px;left:-24px;top:-20px;transform:rotate(12deg)" aria-hidden="true"><use href="#ast-ice"/></svg>
          <svg class="orn" style="z-index:3;width:32px;height:32px;right:-12px;top:8%" aria-hidden="true"><use href="#m-spark"/></svg>
          <div class="about-badge" data-aos="zoom-in" data-aos-delay="300">
            <div class="badge-icon">
              <img src="{{ asset('img/pkse/logo-pkse.png') }}" alt="KSE Logo">
            </div>
            <div class="badge-info">
              <span class="badge-name">PKSE UNSRI</span>
              <span class="badge-tag">Suluh Nusa 2026/2027</span>
            </div>
          </div>
        </div>
      </div>
      <div class="about-text" data-aos="fade-left" data-aos-duration="800" data-aos-delay="150">
        <p>Dengan landasan Sharing, Networking, and Developing, PKSE UNSRI berkomitmen menciptakan ekosistem organisasi yang prestatif, inklusif, dan harmonis demi mencetak karakter mahasiswa yang berintegritas dan peduli terhadap isu sosial-kemasyarakatan.</p>
      </div>
    </div>
  </div>
</section>

<!-- Community Development Section -->
<section id="programs" class="comdev-section deco">
  <svg class="orn o-soft hide-sm" style="width:110px;height:110px;right:-30px;top:120px;transform:rotate(15deg)" aria-hidden="true"><use href="#ast-ice"/></svg>
  <svg class="orn o-glow hide-sm" style="width:24px;height:24px;left:3%;bottom:18%" aria-hidden="true"><use href="#p-spark"/></svg>
  <div class="container">
    <h2 class="section-title" data-aos="fade-up">COMMUNITY DEVELOPMENT<svg class="mini" aria-hidden="true"><use href="#m-spark"/></svg></h2>
    <div class="cards-grid">
      @foreach(config('comdev') as $slug => $p)
      <a href="{{ route('comdev.show', $slug) }}" class="comdev-card-link" data-aos="fade-up" data-aos-delay="{{ 50 + $loop->index * 130 }}">
        <div class="card-photo" style="--fb:{{ $p['card_fb'] }}">
          <img src="{{ asset($p['image'] . '-sm.webp') }}" alt="{{ $p['title'] }}" loading="lazy" decoding="async" width="640" height="480" onerror="this.remove()">
        </div>
        <span class="comdev-card-tag @if(!empty($p['card_tag_sdg'])) cd-pill-sdg @endif">{!! $p['card_tag'] !!}</span>
        <h3 class="card-title">{{ $p['title'] }}</h3>
        <p class="card-description">{!! $p['card_text'] !!}</p>
        <span class="comdev-card-cta">{!! $p['card_cta'] !!} &rarr;</span>
      </a>
      @endforeach
    </div>
  </div>
</section>

<!-- Transformation Journey Section -->
<section class="journey-section deco">
  <svg class="orn" style="width:170px;height:170px;right:-46px;top:-40px;opacity:.9;transform:rotate(18deg)" aria-hidden="true"><use href="#ast-pink"/></svg>
  <svg class="orn hide-sm" style="width:90px;height:90px;left:-30px;bottom:30px;transform:rotate(-14deg)" aria-hidden="true"><use href="#ast-indigo"/></svg>
  <svg class="orn o-glow hide-sm" style="width:24px;height:24px;right:22%;top:70px" aria-hidden="true"><use href="#p-spark"/></svg>
  <svg class="orn hide-sm" style="width:30px;height:30px;left:46%;bottom:50px" aria-hidden="true"><use href="#m-spark"/></svg>
  <div class="container">
    <h2 class="section-title" data-aos="fade-up">TRANSFORMATION JOURNEY</h2>
    <p class="section-subtitle" data-aos="fade-up" data-aos-delay="80">Dari Mahasiswa Biasa, Menjadi Luar Biasa</p>
    <div class="journey-cards">
      <div class="journey-card" data-aos="fade-up" data-aos-delay="100">
        <div class="journey-node"><svg aria-hidden="true"><use href="#m-flower"/></svg><span class="journey-number">01</span></div>
        <h3 class="journey-title">The Foundation (Character Building)</h3>
        <p class="journey-description">Mengikuti Sriwijaya Camp, pelatihan kepemimpinan intensif untuk membangun mentalitas, kedisiplinan, dan ikatan batch.</p>
      </div>
      <div class="journey-card" data-aos="fade-up" data-aos-delay="220">
        <div class="journey-node"><svg aria-hidden="true"><use href="#m-flower"/></svg><span class="journey-number">02</span></div>
        <h3 class="journey-title">The Skillset (Research &amp; Entrepreneurship)</h3>
        <p class="journey-description">Mengasah daya nalar kritis melalui Webinar &amp; Kompetisi Karya Tulis Ilmiah (KTI), atau membangun jiwa entrepreneur dalam Entrepreneur Academy (EA).</p>
      </div>
      <div class="journey-card" data-aos="fade-up" data-aos-delay="340">
        <div class="journey-node"><svg aria-hidden="true"><use href="#m-flower"/></svg><span class="journey-number">03</span></div>
        <h3 class="journey-title">The Exposure (Career Readiness)</h3>
        <p class="journey-description">Persiapan kerja dunia nyata melalui Company Visit (Ex: Telkomsel, Nutrihub) dan sharing session "Secangkir Kopi with Alumni".</p>
      </div>
    </div>
  </div>
</section>

<!-- Contact Us Section -->
<section class="contact-section deco">
  <svg class="orn o-soft" style="width:140px;height:140px;right:-44px;bottom:40px;transform:rotate(-8deg)" aria-hidden="true"><use href="#ast-pink"/></svg>
  <svg class="orn hide-sm" style="width:30px;height:30px;left:40%;top:80px;transform:rotate(12deg)" aria-hidden="true"><use href="#m-flower"/></svg>
  <svg class="orn o-glow hide-sm" style="width:22px;height:22px;left:6%;bottom:22%" aria-hidden="true"><use href="#p-spark"/></svg>
  <div class="container">
    <div class="contact-content">
      <div class="contact-info" data-aos="fade-right" data-aos-duration="800">
        <svg class="orn orn-bolt" aria-hidden="true"><use href="#m-bolt"/></svg>
        <h2 class="contact-title">Contact Us!</h2>
        <p class="contact-description">Give us feedback and contact us for more information</p>
      </div>
      <form class="contact-form" data-aos="fade-left" data-aos-duration="800" data-aos-delay="150">
        <input type="text" placeholder="Name" aria-label="Name" required>
        <input type="email" placeholder="Email" aria-label="Email" required>
        <textarea placeholder="Tuliskan pesanmu..." aria-label="Pesan" rows="5" required></textarea>
        <button type="submit" class="btn-primary">Send Message</button>
      </form>
    </div>
  </div>
</section>
@endsection
