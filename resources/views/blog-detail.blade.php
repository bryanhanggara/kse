@extends('layouts.app')

@section('title', $blog->title . ' - KSE Universitas Sriwijaya')

@section('content')
    <!-- Detail Blog Section -->
    <section class="news-section deco">
        <svg class="orn o-soft" style="width:120px;height:120px;right:-34px;top:40px;transform:rotate(14deg)" aria-hidden="true"><use href="#ast-pink"/></svg>
        <svg class="orn hide-sm" style="width:30px;height:30px;left:3%;top:130px" aria-hidden="true"><use href="#m-spark"/></svg>
        <div class="container">
            <div class="d-flex justify-content-center mb-4" data-aos="fade-down">
                <span class="news-tag">News & Blog</span>
            </div>

            <div class="news-title-wrapper mb-4" data-aos="fade-up">
                <h1 class="proker-title-news">{{ $blog->title }}</h1>
                <p class="proker-date-news">{{ optional($blog->activity_date)->translatedFormat('F Y') ?? $blog->created_at->translatedFormat('F Y') }}</p>
            </div>

            <!-- Image -->
            <div class="news-cards">
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-10 col-12" data-aos="fade-up" data-aos-delay="100">
                        <div class="news-card">
                            <div class="news-card-image" style="aspect-ratio: 16/9; max-height: 520px;">
                                @if($blog->photos->isNotEmpty())
                                    <img src="{{ asset('storage/' . $blog->photos->first()->path) }}" alt="{{ $blog->title }}">
                                @else
                                    <img src="{{ asset('FE_KSE/asset/img/FRAME BPH (1).png') }}" alt="{{ $blog->title }}">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description Section -->
            <div class="detail-news-description" data-aos="fade-up" data-aos-delay="180">
                <p class="detail-proker-text">
                    <span style="font-weight: 700; color: var(--navy)">{{ optional($blog->activity_date)->translatedFormat('F Y') ?? $blog->created_at->translatedFormat('F Y') }} — </span>
                    {!! nl2br(e($blog->content ?? 'Tidak ada deskripsi.')) !!}
                </p>
                <div class="mt-4">
                    <a href="{{ route('blog') }}" class="btn btn-primary">← Kembali ke Daftar Blog</a>
                </div>
            </div>
        </div>
    </section>
@endsection
