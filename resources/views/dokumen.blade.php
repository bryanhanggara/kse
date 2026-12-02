@extends('layouts.app')

@section('title', 'Publikasi & Dokumen - KSE Universitas Sriwijaya')

@section('content')
    <!-- Publikasi & Dokumen Section -->
    <section class="dokumen-section deco">
        <svg class="orn o-soft" style="width:120px;height:120px;right:-34px;top:40px;transform:rotate(14deg)" aria-hidden="true"><use href="#ast-pink"/></svg>
        <svg class="orn hide-sm" style="width:30px;height:30px;left:3%;top:130px" aria-hidden="true"><use href="#m-spark"/></svg>
        <div class="container">
            <div class="d-flex justify-content-center mb-4" data-aos="fade-down">
                <span class="dokumen-tag">Publikasi & Dokumen</span>
            </div>

            <div class="dokumen-title-wrapper" data-aos="fade-up">
                <h1 class="dokumen-title">
                    PUBLIKASI <span class="highlight-pink">&</span>
                </h1>
                <h2 class="dokumen-subtitle">
                    DOKUMEN
                </h2>
            </div>

            <div class="dokumen-list">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10 col-12">
                        @forelse($documents as $document)
                        <div class="dokumen-card" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 5) * 80 }}">
                            <div class="dokumen-card-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14 2H6C5.46957 2 4.96086 2.21071 4.58579 2.58579C4.21071 2.96086 4 3.46957 4 4V20C4 20.5304 4.21071 21.0391 4.58579 21.4142C4.96086 21.7893 5.46957 22 6 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V8L14 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M14 2V8H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16 13H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16 17H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10 9H8H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="dokumen-card-content">
                                <h3 class="dokumen-card-title">{{ $document->title }}</h3>
                            </div>
                            <div class="dokumen-card-download">
                                <a href="{{ $document->url }}" target="_blank" class="download-icon" aria-label="Buka PDF" title="Buka PDF">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M21 15V19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M7 10L12 15L17 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12 15V3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5 text-muted">
                            <p>Belum ada dokumen.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
