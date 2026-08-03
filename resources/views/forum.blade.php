@extends('layouts.app')

@section('title', 'Criticare - KSE Universitas Sriwijaya')

@section('content')
    <!-- Criticare Section -->
    <section class="criticare-section">
        <div class="container">
            <div class="d-flex justify-content-center mb-4">
                <span class="criticare-tag">Criticare</span>
            </div>

            <div class="row align-items-start mb-5">
                <div class="col-lg-4 col-md-12 mb-4 mb-lg-0">
                    <h1 class="criticare-title">
                        <span class="text-dark">CRITIC</span><br>CARE
                    </h1>
                </div>
                <div class="col-lg-8 col-md-12">
                    <div class="criticare-description">
                        <p>
                            DI CRITICARE PKSE UNSRI, kami percaya bahwa setiap Beswan berhak merasa nyaman dan didengar. 
                            Apakah kamu memiliki kendala dalam berorganisasi? Ide baru untuk proker? Atau masukan untuk paguyuban?
                        </p>
                        <p>
                            Kami menyediakan ruang aman (safe space) bagi seluruh beswan PKSE UNSRI untuk menyuarakan aspirasinya. 
                            Aspirasimu bukan sekadar catatan, melainkan amanah yang akan kami tindak lanjuti demi menciptakan lingkungan 
                            paguyuban yang hangat, suportif, dan berkeadilan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="criticare-form-section">
                <div class="criticare-instruction-box">
                    <h3 class="criticare-instruction-title">SUARAKAN TANPA RASA RAGU</h3>
                    <p class="criticare-instruction-text">
                        Kolom identitas bersifat opsional. Biarkan kosong jika kamu ingin mengirimkan pesan secara anonim (tanpa nama).
                    </p>
                </div>

                @if(session('criticare_success'))
                    <div class="alert alert-success">{{ session('criticare_success') }}</div>
                @endif

                <form class="criticare-form" id="criticareForm" method="POST" action="{{ route('criticare.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email">
                        </div>
                        <div class="col-md-6">
                            <label for="angkatan" class="form-label">Angkatan</label>
                            <select class="form-select" id="angkatan" name="angkatan">
                                <option value="">Pilih Angkatan</option>
                                @foreach(range(2024, 2020) as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="fakultas" class="form-label">Fakultas</label>
                            <select class="form-select" id="fakultas" name="fakultas">
                                <option value="">Pilih Fakultas</option>
                                <option value="FKIP">FKIP</option>
                                <option value="FASILKOM">FASILKOM</option>
                                <option value="FMIPA">FMIPA</option>
                                <option value="FE">FE</option>
                                <option value="FISIP">FISIP</option>
                                <option value="FK">FK</option>
                                <option value="FT">FT</option>
                                <option value="FH">FH</option>
                                <option value="FP">FP</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="jurusan" class="form-label">Jurusan</label>
                            <input type="text" class="form-control" id="jurusan" name="jurusan" placeholder="Masukkan jurusan">
                        </div>
                        <div class="col-md-6">
                            <label for="gen" class="form-label">Gen</label>
                            <input type="text" class="form-control" id="gen" name="gen" placeholder="Masukkan Gen Berapa">
                        </div>
                        <div class="col-12">
                            <label for="pesan" class="form-label">Pesan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="pesan" name="pesan" rows="6" placeholder="Tuliskan pesan atau aspirasi kamu di sini..." required></textarea>
                        </div>
                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-submit">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

