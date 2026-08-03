@extends('layouts.app')

@section('title', $program->title . ' - KSE Universitas Sriwijaya')

@section('content')
    <!-- Detail Program Kerja Section -->
    <section class="proker-section">
        <div class="container">
            <div class="d-flex justify-content-center mb-4">
                <span class="proker-tag">Program Kerja</span>
            </div>

            <div class="proker-title-wrapper">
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
                        <div class="col-lg-{{ $index === 0 ? '12' : '4' }} col-md-6 col-12 {{ $index === 0 ? 'proker-col' : '' }}">
                            <div class="proker-card" style="{{ $index === 0 ? 'height: 500px;' : '' }}">
                                <div class="proker-card-image" style="{{ $index === 0 ? 'height: 500px;' : 'height: 100%;' }}">
                                    <img src="{{ asset('storage/' . $photo->path) }}" alt="{{ $program->title }}" style="{{ $index === 0 ? 'height: 500px; object-fit: cover;' : '' }}">
                                    <div class="image-overlay-content">
                                        <h3 class="proker-card-title">{{ $program->title }}</h3>
                                        <p class="proker-card-date">{{ $program->created_at->format('F Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="col-lg-12 col-md-6 col-12 proker-col">
                            <div class="proker-card" style="height: 500px;">
                                <div class="proker-card-image" style="height: 500px;">
                                    <img src="{{ asset('FE_KSE/asset/img/FRAME BPH (1).png') }}" alt="{{ $program->title }}" style="height: 500px; object-fit: cover;">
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
            <div class="detail-proker-description">
                <h3 class="detail-proker-title">{{ $program->title }}</h3>
                <p class="detail-proker-text">
                    {!! nl2br(e($program->content ?? 'Tidak ada deskripsi.')) !!}
                </p>
                <a href="{{ route('programs') }}" class="btn btn-outline-primary mt-3">← Kembali ke Daftar Program</a>
            </div>
        </div>
    </section>
@endsection
