{{-- Definisi ornamen Kabinet Suluh Nusa. Include SEKALI tepat setelah <body> di layouts/app.blade.php: @include('partials.pkse-ornaments') --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <defs>
    {{-- Smooth pastel: gradasi pink-biru lembut tanpa raster filter agar tidak pernah ada artifact kotak/petak --}}
    <linearGradient id="sx-pink" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#FFD1E3"/><stop offset="50%" stop-color="#FFA8C8"/><stop offset="100%" stop-color="#FF84AF"/></linearGradient>
    <linearGradient id="sx-blue" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#CDE8FF"/><stop offset="55%" stop-color="#A8D6FE"/><stop offset="100%" stop-color="#D7EFFF"/></linearGradient>
    <linearGradient id="sx-duo" x1="0.1" y1="0" x2="0.9" y2="1"><stop offset="0%" stop-color="#DDF0FF"/><stop offset="38%" stop-color="#B8DEFF"/><stop offset="70%" stop-color="#FFAFCB"/><stop offset="100%" stop-color="#FF84AF"/></linearGradient>
    <linearGradient id="sx-rim" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#ffffff" stop-opacity="0.95"/><stop offset="45%" stop-color="#ffffff" stop-opacity="0.4"/><stop offset="100%" stop-color="#ffffff" stop-opacity="0.1"/></linearGradient>
    <linearGradient id="sx-pill" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#ffffff" stop-opacity="0.75"/><stop offset="100%" stop-color="#ffffff" stop-opacity="0"/></linearGradient>

    {{-- Path sparkle 4 sudut melengkung halus (sudut membulat, padding luas dalam viewBox -56 -56 112 112) --}}
    <path id="sx-star-d" d="M 0 -44 C 4.5 -13 13 -4.5 44 0 C 13 4.5 4.5 13 0 44 C -4.5 13 -13 4.5 -44 0 C -13 -4.5 -4.5 -13 0 -44 Z"/>
    {{-- Clover 4 kelopak smooth plump (proporsional penuh dalam viewBox -60 -60 120 120) --}}
    <g id="sx-fl">
      <rect x="-48" y="-48" width="50" height="50" rx="20"/>
      <rect x="-2" y="-48" width="50" height="50" rx="20"/>
      <rect x="-48" y="-2" width="50" height="50" rx="20"/>
      <rect x="-2" y="-2" width="50" height="50" rx="20"/>
      <rect x="-24" y="-24" width="48" height="48"/>
    </g>
    {{-- Path blob awan melengkung halus --}}
    <path id="sx-blob-d" d="M -24 32 C -40 32 -48 16 -40 4 C -46 -10 -34 -24 -16 -22 C -6 -38 18 -38 24 -20 C 38 -22 48 -6 40 6 C 48 20 36 34 22 30 C 10 38 -10 38 -24 32 Z"/>

    <linearGradient id="g-pink" gradientUnits="userSpaceOnUse" x1="-50" y1="-50" x2="50" y2="50"><stop offset="0" stop-color="#FF9ACB"/><stop offset=".55" stop-color="#FFB8D8"/><stop offset="1" stop-color="#FC6C9C"/></linearGradient>
    <g id="arms"><rect x="-15" y="-52" width="30" height="104" rx="6"/><rect x="-15" y="-52" width="30" height="104" rx="6" transform="rotate(45)"/><rect x="-15" y="-52" width="30" height="104" rx="6" transform="rotate(90)"/><rect x="-15" y="-52" width="30" height="104" rx="6" transform="rotate(135)"/></g>
  </defs>
  {{-- m-spark: sparkle smooth duo (biru pastel -> pink pastel), rim highlight halus, bebas filter kotak --}}
  <symbol id="m-spark" viewBox="-56 -56 112 112" overflow="visible">
    <use href="#sx-star-d" fill="url(#sx-duo)" stroke="url(#sx-duo)" stroke-width="4" stroke-linejoin="round"/>
    <use href="#sx-star-d" fill="none" stroke="url(#sx-rim)" stroke-width="2.2" stroke-linejoin="round"/>
  </symbol>
  {{-- m-flower: clover smooth pink pastel, ukuran proporsional penuh --}}
  <symbol id="m-flower" viewBox="-60 -60 120 120" overflow="visible">
    <use href="#sx-fl" fill="url(#sx-pink)" stroke="url(#sx-pink)" stroke-width="3" stroke-linejoin="round"/>
    <use href="#sx-fl" fill="none" stroke="url(#sx-rim)" stroke-width="2.5" stroke-linejoin="round"/>
  </symbol>
  {{-- m-bolt: blob awan smooth biru pastel --}}
  <symbol id="m-bolt" viewBox="-58 -58 116 116" overflow="visible">
    <use href="#sx-blob-d" fill="url(#sx-blue)" stroke="url(#sx-blue)" stroke-width="3" stroke-linejoin="round"/>
    <use href="#sx-blob-d" fill="none" stroke="url(#sx-rim)" stroke-width="2.2" stroke-linejoin="round"/>
  </symbol>
  <linearGradient id="g-ice-l" gradientUnits="userSpaceOnUse" x1="-50" y1="-50" x2="50" y2="50"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#BFE6F7"/></linearGradient>
  <linearGradient id="g-indigo" gradientUnits="userSpaceOnUse" x1="-40" y1="-50" x2="40" y2="50"><stop offset="0" stop-color="#8B3FA8"/><stop offset="1" stop-color="#072499"/></linearGradient>
  <symbol id="ast-ice" viewBox="-62 -62 124 124"><use href="#arms" fill="#fff" stroke="#fff" stroke-width="9" stroke-linejoin="round"/><use href="#arms" fill="url(#g-ice-l)"/></symbol>
  <symbol id="ast-indigo" viewBox="-62 -62 124 124"><use href="#arms" fill="#fff" stroke="#fff" stroke-width="9" stroke-linejoin="round"/><use href="#arms" fill="url(#g-indigo)"/></symbol>
  <symbol id="p-spark" viewBox="-56 -56 112 112"><path d="M0-50C3-10 10-3 50 0 10 3 3 10 0 50-3 10-10 3-50 0-10-3-3-10 0-50Z" fill="#FF9ACB" stroke="#fff" stroke-width="5" stroke-linejoin="round" paint-order="stroke fill"/></symbol>
  <symbol id="ast-pink" viewBox="-62 -62 124 124"><use href="#arms" fill="#fff" stroke="#fff" stroke-width="9" stroke-linejoin="round"/><use href="#arms" fill="url(#g-pink)"/></symbol>
</svg>
