@extends('layouts.app')

@section('title', $program->title . ' - KSE Universitas Sriwijaya')

@section('content')
    <!-- Detail Program Kerja Section -->
    <section class="proker-section deco">
        <svg class="orn o-soft" style="width:120px;height:120px;right:-34px;top:40px;transform:rotate(14deg)" aria-hidden="true"><use href="#ast-pink"/></svg>
        <svg class="orn hide-sm" style="width:30px;height:30px;left:3%;top:130px" aria-hidden="true"><use href="#m-spark"/></svg>
        <div class="container">
            <div class="d-flex justify-content-center mb-4" data-aos="fade-down">
                <span class="proker-tag">Program Kerja</span>
            </div>

            <div class="proker-title-wrapper mb-4" data-aos="fade-up">
                <h1 class="proker-title">
                    PROGRAM KERJA <span class="highlight-pink">&</span>
                </h1>
                <h2 class="proker-subtitle">
                    KEGIATAN PAGUYUBAN
                </h2>
            </div>

            <!-- Image Gallery -->
            <div class="proker-cards">
                <div class="row g-4">
                    @php $photos = $program->photos; @endphp
                    @if($photos->isNotEmpty())
                        @foreach($photos as $index => $photo)
                        <div class="col-lg-{{ $index === 0 ? '12' : '4' }} col-md-6 col-12" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                            <div class="proker-card">
                                <div class="proker-card-image" style="{{ $index === 0 ? 'aspect-ratio: 16/9; max-height: 500px;' : 'aspect-ratio: 4/3;' }}">
                                    <img src="{{ asset('storage/' . $photo->path) }}" alt="{{ $program->title }}">
                                    <div class="image-overlay-content">
                                        <h3 class="proker-card-title">{{ $program->title }}</h3>
                                        <p class="proker-card-date">{{ $program->created_at->format('F Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="col-12" data-aos="fade-up">
                            <div class="proker-card">
                                <div class="proker-card-image" style="aspect-ratio: 16/9; max-height: 500px;">
                                    <img src="{{ asset('FE_KSE/asset/img/FRAME BPH (1).png') }}" alt="{{ $program->title }}">
                                    <div class="image-overlay-content">
                                        <h3 class="proker-card-title">{{ $program->title }}</h3>
                                        <p class="proker-card-date">{{ $program->created_at->format('F Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Description Section -->
            <div class="detail-proker-description" data-aos="fade-up" data-aos-delay="150">
                <h3 class="detail-proker-title">{{ $program->title }}</h3>
                <p class="detail-proker-text">
                    {!! nl2br(e($program->content ?? 'Tidak ada deskripsi.')) !!}
                </p>
                <div class="mt-4">
                    <a href="{{ route('programs') }}" class="btn btn-primary">← Kembali ke Daftar Program</a>
                </div>
            </div>
        </div>
    </section>
@endsection
