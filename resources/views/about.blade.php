@extends('layouts.app')

@section('title', 'About Us - KSE Universitas Sriwijaya')

@section('content')
  <!-- About Us Section -->
  <section class="about-us-section deco">
    <svg class="orn o-soft" style="width:120px;height:120px;right:-34px;top:40px;transform:rotate(14deg)" aria-hidden="true"><use href="#ast-pink"/></svg>
    <svg class="orn hide-sm" style="width:30px;height:30px;left:3%;top:130px" aria-hidden="true"><use href="#m-spark"/></svg>
    <svg class="orn o-glow hide-sm" style="width:24px;height:24px;left:36%;top:60px" aria-hidden="true"><use href="#p-spark"/></svg>
    <div class="container">
      <div class="about-head" data-aos="fade-up">
        <div>
          <span class="tag-pill">About Us</span><br>
          <h2 class="page-title">ABOUT <span class="highlight-pink">US</span></h2>
        </div>
        <div class="about-description">
          <p>Beasiswa KSE diberikan oleh Yayasan Karya Salemba Empat (KSE) yang tersebar di 35 universitas di seluruh Indonesia. Beasiswa ini dapat diikuti oleh mahasiswa minimal semester 2 dan telah memberikan manfaat kepada lebih dari 12.000 penerima beasiswa. Paguyuban KSE (PKSE) adalah wadah bagi seluruh penerima beasiswa KSE untuk saling berkolaborasi dan membangun ikatan kekeluargaan.</p>
        </div>
      </div>
      <div class="photo-strip" aria-hidden="true" style="position:relative" data-aos="fade-up" data-aos-delay="100">
        <svg class="orn o-soft" style="z-index:2;width:96px;height:96px;left:-30px;bottom:-34px;transform:rotate(-12deg)" aria-hidden="true"><use href="#ast-ice"/></svg>
        <svg class="orn o-soft hide-sm" style="z-index:2;width:64px;height:64px;right:30%;top:-30px;transform:rotate(10deg)" aria-hidden="true"><use href="#ast-indigo"/></svg>
        <div class="tile" style="--fb:linear-gradient(135deg,#BFD8FF,#9FEAFF)"><img src="{{ asset('img/pkse/IMG_0972-lg.webp') }}" alt="Welcoming Party Beswan PKSE UNSRI" loading="lazy" decoding="async" onerror="this.remove()"></div>
        <div class="tile" style="--fb:linear-gradient(135deg,#FFC2DC,#FC6C9C)"><img src="{{ asset('img/pkse/IMG_3527-lg.webp') }}" alt="Rapat Kerja Suluh Nusa" loading="lazy" decoding="async" onerror="this.remove()"></div>
        <div class="tile" style="--fb:linear-gradient(135deg,#C9B8F2,#072499)"><img src="{{ asset('img/pkse/IMG_3553-lg.webp') }}" alt="Kabinet Suluh Nusa" loading="lazy" decoding="async" onerror="this.remove()"></div>
      </div>
      <div class="about-us-content">
        <div class="vision-mission-cards">
          <div class="vm-card" data-aos="fade-up" data-aos-delay="80">
            <h3 class="vm-title"><svg aria-hidden="true"><use href="#m-spark"/></svg>Vision</h3>
            <p class="vm-text">Mewujudkan Paguyuban Karya Salemba Empat sebagai organisasi yang profesional dan berintegritas dengan berasaskan kekeluargaan.</p>
          </div>
          <div class="vm-card" data-aos="fade-up" data-aos-delay="220">
            <h3 class="vm-title"><svg aria-hidden="true"><use href="#m-flower"/></svg>Mission</h3>
            <ul class="vm-text">
              <li><svg aria-hidden="true"><use href="#m-flower"/></svg><span>Mengukurkan komitmen, integritas, dan kepedulian sosial</span></li>
              <li><svg aria-hidden="true"><use href="#m-flower"/></svg><span>Membentuk lingkungan kolaboratif yang positif</span></li>
              <li><svg aria-hidden="true"><use href="#m-flower"/></svg><span>Menegakkan tata kelola organisasi yang sehat berbasis musyawarah mufakat</span></li>
              <li><svg aria-hidden="true"><use href="#m-flower"/></svg><span>Mewujudkan ruang opini serta evaluasi sebagai sarana membangun transparansi dan keberlanjutan paguyuban</span></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Struktur Kepengurusan Section -->
  <section id="structure" class="structure-section deco">
    <svg class="orn o-soft hide-sm" style="width:120px;height:120px;left:-40px;top:140px;transform:rotate(-10deg)" aria-hidden="true"><use href="#ast-pink"/></svg>
    <svg class="orn o-soft hide-sm" style="width:100px;height:100px;right:-30px;top:45%;transform:rotate(16deg)" aria-hidden="true"><use href="#ast-ice"/></svg>
    <svg class="orn hide-sm" style="width:28px;height:28px;right:12%;top:70px" aria-hidden="true"><use href="#m-flower"/></svg>
    <svg class="orn o-glow hide-sm" style="width:24px;height:24px;left:10%;bottom:12%" aria-hidden="true"><use href="#p-spark"/></svg>
    <div class="container">
      <h2 class="section-title section-title-structure" data-aos="fade-up">STRUKTUR <span class="highlight-pink">KEPENGURUSAN</span><svg class="mini" aria-hidden="true"><use href="#m-spark"/></svg></h2>
      <div class="profile-bph" id="bph">
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="100">
            <div class="col-md-3 col-sm-6 col-12 mb-4">
                <div class="profile-card" data-department="BPH">
                    <div class="profile-image">
                        <img src="{{ asset('FE_KSE/asset/img/FRAME BPH.png') }}" alt="BPH Member">
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-12 mb-4">
                <div class="profile-card" data-department="BPH">
                    <div class="profile-image">
                        <img src="{{ asset('FE_KSE/asset/img/FRAME BPH (1).png') }}" alt="BPH Member">
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-3 col-sm-6 col-12 mb-4">
                <div class="profile-card" data-department="BPH">
                    <div class="profile-image">
                        <img src="{{ asset('FE_KSE/asset/img/FRAME BPH (2).png') }}" alt="BPH Member">
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 col-12 mb-4">
                <div class="profile-card" data-department="BPH">
                    <div class="profile-image">
                        <img src="{{ asset('FE_KSE/asset/img/FRAME BPH (3).png') }}" alt="BPH Member">
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            @foreach([4, 5, 6] as $i)
            <div class="col-md-3 col-sm-6 col-12 mb-4">
                <div class="profile-card" data-department="BPH">
                    <div class="profile-image">
                        <img src="{{ asset("FE_KSE/asset/img/FRAME BPH ($i).png") }}" alt="BPH Member">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="row justify-content-center">
            @foreach([7, 11, 12] as $i)
            <div class="col-md-3 col-sm-6 col-12 mb-4">
                <div class="profile-card" data-department="BPH">
                    <div class="profile-image">
                        <img src="{{ asset("FE_KSE/asset/img/FRAME BPH ($i).png") }}" alt="BPH Member">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="row justify-content-center">
            @foreach([13, 14, 15] as $i)
            <div class="col-md-3 col-sm-6 col-12 mb-4">
                <div class="profile-card" data-department="BPH">
                    <div class="profile-image">
                        <img src="{{ asset("FE_KSE/asset/img/FRAME BPH ($i).png") }}" alt="BPH Member">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="row justify-content-center">
            @foreach([16, 22] as $i)
            <div class="col-md-3 col-sm-6 col-12 mb-4">
                <div class="profile-card" data-department="BPH">
                    <div class="profile-image">
                        <img src="{{ asset("FE_KSE/asset/img/FRAME BPH ($i).png") }}" alt="BPH Member">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="row justify-content-center">
            @foreach([17, 18] as $i)
            <div class="col-md-3 col-sm-6 col-12 mb-4">
                <div class="profile-card" data-department="BPH">
                    <div class="profile-image">
                        <img src="{{ asset("FE_KSE/asset/img/FRAME BPH ($i).png") }}" alt="BPH Member">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="row justify-content-center">
            @foreach([19, 20, 21] as $i)
            <div class="col-md-3 col-sm-6 col-12 mb-4">
                <div class="profile-card" data-department="BPH">
                    <div class="profile-image">
                        <img src="{{ asset("FE_KSE/asset/img/FRAME BPH ($i).png") }}" alt="BPH Member">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
      </div>
    </div>
  </section>
@endsection
