@extends('layouts.app')

@section('title', 'Program Kerja - KSE Universitas Sriwijaya')

@section('content')
    <!-- Program Kerja Section -->
    <section class="proker-section deco">
        <svg class="orn o-soft" style="width:120px;height:120px;right:-34px;top:40px;transform:rotate(14deg)" aria-hidden="true"><use href="#ast-pink"/></svg>
        <svg class="orn hide-sm" style="width:30px;height:30px;left:3%;top:130px" aria-hidden="true"><use href="#m-spark"/></svg>
        <div class="container">
            <div class="d-flex justify-content-center mb-4" data-aos="fade-down">
                <span class="proker-tag">Program Kerja</span>
            </div>

            <div class="proker-title-wrapper" data-aos="fade-up">
                <h1 class="proker-title">
                    PROGRAM KERJA <span class="highlight-pink">&</span>
                </h1>
                <h2 class="proker-subtitle">
                    KEGIATAN PAGUYUBAN
                </h2>
            </div>

            <div class="proker-cards">
                <div class="row g-4">
                    @forelse($programs as $program)
                    <div class="col-lg-4 col-md-6 col-12" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 120 }}">
                        <a href="{{ route('programs.show', $program) }}" class="text-decoration-none">
                            <div class="proker-card">
                                <div class="proker-card-image">
                                    @if($program->photos->isNotEmpty())
                                        <img src="{{ asset('storage/' . $program->photos->first()->path) }}" alt="{{ $program->title }}">
                                    @else
                                        <img src="{{ asset('FE_KSE/asset/img/FRAME BPH (1).png') }}" alt="{{ $program->title }}">
                                    @endif
                                    <div class="image-overlay-content">
                                        <h3 class="proker-card-title">{{ $program->title }}</h3>
                                        <p class="proker-card-date">{{ $program->created_at->format('d F Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5 text-muted">
                        <p>Belum ada program kerja.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
