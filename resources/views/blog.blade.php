@extends('layouts.app')

@section('title', 'Blog & News - KSE Universitas Sriwijaya')

@section('content')
    <!-- Blog & News Section -->
    <section class="news-section deco">
        <svg class="orn o-soft" style="width:120px;height:120px;right:-34px;top:40px;transform:rotate(14deg)" aria-hidden="true"><use href="#ast-pink"/></svg>
        <svg class="orn hide-sm" style="width:30px;height:30px;left:3%;top:130px" aria-hidden="true"><use href="#m-spark"/></svg>
        <div class="container">
            <div class="d-flex justify-content-center mb-4" data-aos="fade-down">
                <span class="news-tag">Informasi</span>
            </div>

            <div class="news-title-wrapper" data-aos="fade-up">
                <h1 class="news-title">
                    BLOG <span class="highlight-pink">&</span>
                </h1>
                <h2 class="news-subtitle">
                    NEWS
                </h2>
            </div>

            <div class="news-cards">
                <div class="row g-4">
                    @forelse($blogs as $blog)
                    <div class="col-lg-4 col-md-6 col-12" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 120 }}">
                        <a href="{{ route('blog.show', $blog) }}" class="text-decoration-none">
                            <div class="news-card">
                                <div class="news-card-image">
                                    @if($blog->photos->isNotEmpty())
                                        <img src="{{ asset('storage/' . $blog->photos->first()->path) }}" alt="{{ $blog->title }}">
                                    @else
                                        <img src="{{ asset('FE_KSE/asset/img/FRAME BPH (1).png') }}" alt="{{ $blog->title }}">
                                    @endif
                                    <div class="news-date-overlay">
                                        <span class="news-date-month">{{ optional($blog->activity_date)->format('M') ?? $blog->created_at->format('M') }}</span>
                                        <span class="news-date-day">{{ optional($blog->activity_date)->format('d') ?? $blog->created_at->format('d') }}</span>
                                    </div>
                                </div>
                                <div class="news-card-content">
                                    <h3 class="news-card-title">{{ $blog->title }}</h3>
                                </div>
                            </div>
                        </a>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5 text-muted">
                        <p>Belum ada blog.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
