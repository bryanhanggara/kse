@extends('layouts.app')

@section('title', 'About Us - KSE Universitas Sriwijaya')

@section('content')
    <!-- About Us Section -->
    <section id="about" class="about-us-section">
        <div class="d-flex justify-content-center mb-5">
            <span class="btn btn-primary text-center">About Us</span>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h2 class="section-title-about" style="text-align: left;">
                        ABOUT <span class="highlight-pink">US</span>
                    </h2>
                </div>
                <div class="col-md-8">
                    <div class="about-description">
                        <p>
                            Beasiswa KSE diberikan oleh Yayasan Karya Salemba Empat (KSE) yang tersebar di 35 universitas 
                            di seluruh Indonesia. Beasiswa ini dapat diikuti oleh mahasiswa minimal semester 2 dan telah 
                            memberikan manfaat kepada lebih dari 12.000 penerima beasiswa. Paguyuban KSE (PKSE) adalah 
                            wadah bagi seluruh penerima beasiswa KSE untuk saling berkolaborasi dan membangun ikatan 
                            kekeluargaan.
                        </p>
                    </div>
                </div>
            </div>
            <div class="about-us-content">
                <div class="vision-mission-cards">
                    <div class="vm-card">
                        <div class="vm-icon">✨</div>
                        <h3 class="vm-title">Vision</h3>
                        <p class="vm-text">
                            Mewujudkan Paguyuban Karya Salemba Empat sebagai organisasi yang profesional dan 
                            berintegritas dengan berasaskan kekeluargaan.
                        </p>
                    </div>
                    <div class="vm-card">
                        <div class="vm-icon">🎯</div>
                        <h3 class="vm-title">Mission</h3>
                        <ul class="vm-text">
                            <li>Mengukurkan komitmen, integritas, dan kepedulian sosial</li>
                            <li>Membentuk lingkungan kolaboratif yang positif</li>
                            <li>Menegakkan tata kelola organisasi yang sehat berbasis musyawarah mufakat</li>
                            <li>Mewujudkan ruang opini serta evaluasi sebagai sarana membangun transparansi dan keberlanjutan paguyuban</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Struktur Kepengurusan Section -->
    <section id="structure" class="structure-section">
        <div class="container">
            <h2 class="section-title-structure">
                STRUKTUR <span class="highlight-pink">KEPENGURUSAN</span>
            </h2>
            <div class="profile-bph">
                <div class="row justify-content-center">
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
                <div class="row justify-content-center mt-5">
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
                <div class="row justify-content-center mt-5">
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
                <div class="row justify-content-center mt-5">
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
                <div class="row justify-content-center mt-5">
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
                <div class="row justify-content-center mt-5">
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
                <div class="row justify-content-center mt-5">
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
                <div class="row justify-content-center mt-5">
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
