@extends('layouts.app')

@section('title', $program['title'] . ' - Community Development PKSE UNSRI')

@section('content')
<div class="cd-hero deco">
  <svg class="orn o-soft" style="width:120px;height:120px;right:-30px;top:30px;transform:rotate(14deg)" aria-hidden="true">
    <use href="{{ $slug === 'diwash' ? '#ast-ice' : '#ast-pink' }}"/>
  </svg>
  <svg class="orn o-glow hide-sm" style="width:28px;height:28px;left:4%;bottom:15%" aria-hidden="true">
    <use href="{{ $slug === 'diwash' ? '#p-spark' : '#m-spark' }}"/>
  </svg>
  <div class="container">
    <nav class="cd-breadcrumb" aria-label="Breadcrumb">
      <a href="{{ route('landing') }}">Home</a>
      <span aria-hidden="true">/</span>
      <a href="{{ route('landing') }}#programs">Community Development</a>
      <span aria-hidden="true">/</span>
      <span>{{ $program['title'] }}</span>
    </nav>

    <div class="cd-hero-grid">
      <div>
        <span class="cd-pill">{!! $program['pill'] !!}</span>
        <h1 class="cd-title">{!! $program['heading'] !!}</h1>
        <p class="cd-lead">{!! $program['lead'] !!}</p>

        @if(!empty($program['meta']))
        <div class="cd-meta-list">
          @foreach($program['meta'] as $m)
          <div class="cd-meta-item">
            @include('comdev.partials.icon', ['name' => $m['icon']])
            <div><strong>{{ $m['label'] }}</strong> {!! $m['text'] !!}</div>
          </div>
          @endforeach
        </div>
        @endif

        @if(!empty($program['sdg']))
        <div class="cd-sdg-box">
          <img src="{{ asset('img/pkse/sdg/sdg-12.svg') }}" alt="SDG 12: Responsible Consumption and Production" width="58" height="58">
          <div>
            <div class="cd-sdg-title">{!! $program['sdg']['title'] !!}</div>
            <div class="cd-sdg-desc">{!! $program['sdg']['desc'] !!}</div>
          </div>
        </div>
        @endif

        @if(!empty($program['metrics']))
        <div class="cd-metrics">
          @foreach($program['metrics'] as $metric)
          <div class="cd-metric-card">
            <div class="cd-metric-val">{!! $metric['val'] !!}</div>
            <div class="cd-metric-label">{!! $metric['label'] !!}</div>
            <div class="cd-metric-sub">{!! $metric['sub'] !!}</div>
          </div>
          @endforeach
        </div>
        @endif
      </div>

      <div class="cd-hero-photo">
        <img
          src="{{ asset($program['image'] . '.webp') }}"
          srcset="{{ asset($program['image'] . '-sm.webp') }} 640w, {{ asset($program['image'] . '.webp') }} 1600w"
          sizes="(max-width: 991px) 100vw, 45vw"
          fetchpriority="high"
          decoding="async"
          width="1600"
          height="1200"
          alt="{{ $program['title'] }}">
      </div>
    </div>
  </div>
</div>

@if(!empty($program['story']) || !empty($program['faq']) || !empty($program['timeline']))
<section class="cd-section alt">
  <div class="container">
    @if(!empty($program['story']))
    <h2 class="cd-section-head" data-aos="fade-up">Tentang Program</h2>
    <div class="cd-story">
      @foreach($program['story'] as $para)
      <p>{!! $para !!}</p>
      @endforeach
    </div>
    @endif

    @if(!empty($program['faq']))
    <h2 class="cd-section-head" data-aos="fade-up">Mengenal Program (5W + 1H)</h2>
    <div class="cd-accordion">
      @foreach($program['faq'] as $i => $item)
      <details class="cd-acc-item" @if($loop->first) open @endif>
        <summary class="cd-acc-btn">{{ $i + 1 }}. {!! $item['q'] !!} <span class="icon" aria-hidden="true">+</span></summary>
        <div class="cd-acc-panel">
          @foreach($item['paragraphs'] as $p)
          <p>{!! $p !!}</p>
          @endforeach
        </div>
      </details>
      @endforeach
    </div>
    @endif

    @if(!empty($program['timeline']))
    <h2 class="cd-section-head" @if(!empty($program['story']) || !empty($program['faq'])) style="margin-top:3.5rem;" @endif data-aos="fade-up">{!! $program['timeline_title'] !!}</h2>
    <div class="cd-timeline">
      @foreach($program['timeline'] as $tl)
      <div class="cd-tl-item">
        <div class="cd-tl-date">{!! $tl['date'] !!}</div>
        <div class="cd-tl-title">{!! $tl['title'] !!}</div>
        @if(!empty($tl['note']))
        <div class="cd-tl-note">{!! $tl['note'] !!}</div>
        @endif
      </div>
      @endforeach
    </div>
    @endif
  </div>
</section>
@endif

@if(!empty($program['gallery']))
<section class="cd-section">
  <div class="container">
    <h2 class="cd-section-head" data-aos="fade-up">{{ $program['gallery_title'] }}</h2>
    @foreach($program['gallery'] as $group)
    <div class="cd-gallery-group" data-aos="fade-up">
      @if(!empty($group['title']))
      <h3 class="cd-gallery-title">{{ $group['title'] }}</h3>
      @endif
      <div class="cd-gallery-grid">
        @foreach($group['photos'] as $ph)
        <button type="button" class="cd-photo-tile" data-full="{{ asset($ph . '.webp') }}">
          <img
            src="{{ asset($ph . '-sm.webp') }}"
            loading="lazy"
            decoding="async"
            width="640"
            height="480"
            alt="{{ $program['title'] }} – {{ $group['title'] ?? 'Dokumentasi' }} {{ $loop->iteration }}">
        </button>
        @endforeach
      </div>
    </div>
    @endforeach
  </div>
</section>
@endif

<div id="cd-lightbox" class="cd-lightbox" role="dialog" aria-modal="true" aria-label="Pratinjau Foto Dokumentasi">
  <button type="button" class="cd-lightbox-close" aria-label="Tutup">&times;</button>
  <img id="cd-lightbox-img" src="" alt="Preview Foto">
</div>
@endsection

@section('scripts')
<script>
  (function () {
    const lb = document.getElementById('cd-lightbox');
    const lbImg = document.getElementById('cd-lightbox-img');
    if (!lb || !lbImg) return;

    function openLightbox(src, alt) {
      lbImg.src = src;
      lbImg.alt = alt || 'Preview Foto';
      lb.classList.add('open');
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
      lb.classList.remove('open');
      document.body.style.overflow = '';
    }

    document.addEventListener('click', function (e) {
      const tile = e.target.closest('.cd-photo-tile');
      if (tile && tile.dataset.full) {
        const img = tile.querySelector('img');
        openLightbox(tile.dataset.full, img ? img.alt : '');
        return;
      }
      if (e.target === lb || e.target.closest('.cd-lightbox-close')) {
        closeLightbox();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && lb.classList.contains('open')) {
        closeLightbox();
      }
    });
  })();
</script>
@endsection
