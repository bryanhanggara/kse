@extends('layouts.app')

@section('title', $blog->title . ' - KSE Universitas Sriwijaya')

@section('content')
    <!-- Detail Blog Section - dari news-detail.html -->
    <section class="proker-section">
        <div class="container">
            <div class="d-flex justify-content-center mb-4">
                <span class="proker-tag">News & Blog</span>
            </div>

            <div class="proker-title-news">
                <h2 class="proker-title-news">{{ $blog->title }}</h2>
                <p class="proker-date-news">{{ optional($blog->activity_date)->translatedFormat('F Y') ?? $blog->created_at->translatedFormat('F Y') }}</p>
            </div>

            <!-- Image -->
            <div class="proker-cards">
                <div class="row g-4">
                    <div class="col-lg-12 col-md-6 col-12 proker-col">
                        <div class="proker-card" style="height: 500px;">
                            <div class="proker-card-image" style="height: 500px;">
                                @if($blog->photos->isNotEmpty())
                                    <img src="{{ asset('storage/' . $blog->photos->first()->path) }}" alt="{{ $blog->title }}" style="height: 500px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('FE_KSE/asset/img/FRAME BPH (1).png') }}" alt="{{ $blog->title }}" style="height: 500px; object-fit: cover;">
                                @endif
                                <div class="image-overlay-content">
                                    <h3 class="proker-card-title">{{ $blog->title }}</h3>
                                    <p class="proker-card-date">{{ optional($blog->activity_date)->translatedFormat('F Y') ?? $blog->created_at->translatedFormat('F Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description Section -->
            <div class="detail-news-description" style="margin-top: 50px;">
                <p class="detail-proker-text">
                    <span style="font-weight: 600;">{{ optional($blog->activity_date)->translatedFormat('F Y') ?? $blog->created_at->translatedFormat('F Y') }} --</span>
                    {!! nl2br(e($blog->content ?? 'Tidak ada deskripsi.')) !!}
                </p>
                <a href="{{ route('blog') }}" class="btn btn-outline-primary mt-3">← Kembali ke Daftar Blog</a>
            </div>
        </div>
    </section>
@endsection
