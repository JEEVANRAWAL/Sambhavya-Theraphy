{{-- resources/views/gallery/index.blade.php --}}
@extends('layout.main')
@section('title', 'Gallery')
@section('description', 'Photos from Sambhavya Wellness Clinic in Kathmandu.')

@push('css')
  <style>
    /* ── Design tokens ─────────────────────────────────────── */
    :root {
      /* --cream: #faf7f3; */
      --warm-white: #f5f0ea;
      --sage: #8aab8f;
      --sage-dark: #5e7d63;
      --clay: #c4896b;
      --charcoal: #2c2c2c;
      --mid: #6b6b6b;
      --light: #a8a8a8;
      --border: #e4ddd4;
      --shadow: 0 4px 24px rgba(44, 44, 44, .07);
      --shadow-hover: 0 12px 40px rgba(44, 44, 44, .13);
      --radius: 4px;
      --transition: .35s cubic-bezier(.4, 0, .2, 1);
    }

    /* ── Base ──────────────────────────────────────────────── */
    .gallery-section {
      min-height: 100vh;
      padding: 10px 0 100px;
      font-family: 'DM Sans', sans-serif;
    }

    /* ── Grid ──────────────────────────────────────────────── */
    .albums-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 28px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* ── Album card ────────────────────────────────────────── */
    .album-card {
      display: block;
      text-decoration: none;
      position: relative;
      background: #fff;
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: var(--shadow);
      transition: transform var(--transition), box-shadow var(--transition);
      cursor: pointer;
    }

    .album-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-hover);
    }

    /* Square thumbnail */
    .album-thumb {
      position: relative;
      width: 100%;
      aspect-ratio: 1 / 1;
      overflow: hidden;
      background: var(--warm-white);
    }

    .album-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform .55s cubic-bezier(.4, 0, .2, 1),
        filter .55s ease;
      filter: saturate(.88);
    }

    .album-card:hover .album-thumb img {
      transform: scale(1.06);
      filter: saturate(1.05);
    }

    /* Overlay on hover */
    .album-thumb-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(160deg,
          rgba(94, 125, 99, .0) 40%,
          rgba(94, 125, 99, .55) 100%);
      opacity: 0;
      transition: opacity var(--transition);
      display: flex;
      align-items: flex-end;
      padding: 20px;
    }

    .album-card:hover .album-thumb-overlay {
      opacity: 1;
    }

    .overlay-cta {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      font-family: 'DM Sans', sans-serif;
      font-size: .78rem;
      font-weight: 500;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: #fff;
      background: rgba(255, 255, 255, .18);
      border: 1px solid rgba(255, 255, 255, .45);
      border-radius: 2px;
      padding: 7px 14px;
      backdrop-filter: blur(4px);
      transition: background var(--transition);
    }

    .overlay-cta svg {
      width: 13px;
      height: 13px;
      stroke: #fff;
      stroke-width: 2.2;
      fill: none;
      flex-shrink: 0;
      transition: transform var(--transition);
    }

    .album-card:hover .overlay-cta svg {
      transform: translateX(3px);
    }

    /* Photo count badge */
    .album-badge {
      position: absolute;
      top: 12px;
      right: 12px;
      background: rgba(255, 255, 255, .85);
      backdrop-filter: blur(6px);
      border: 1px solid rgba(255, 255, 255, .6);
      border-radius: 20px;
      padding: 4px 10px;
      font-size: .72rem;
      font-weight: 500;
      color: var(--charcoal);
      letter-spacing: .03em;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .album-badge svg {
      width: 11px;
      height: 11px;
      stroke: var(--sage-dark);
      stroke-width: 2;
      fill: none;
    }

    /* Card info */
    .album-info {
      padding: 18px 18px 20px;
      border-top: 1px solid var(--border);
      background: #fff;
    }

    .album-info h3 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.2rem;
      font-weight: 500;
      color: var(--charcoal);
      margin: 0 0 5px;
      letter-spacing: .01em;
      line-height: 1.3;
      transition: color var(--transition);
    }

    .album-card:hover .album-info h3 {
      color: var(--sage-dark);
    }

    .album-info .album-meta {
      font-size: .8rem;
      color: var(--light);
      font-weight: 300;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .album-info .album-meta span {
      display: flex;
      align-items: center;
      gap: 4px;
    }

    .album-meta svg {
      width: 12px;
      height: 12px;
      stroke: var(--light);
      stroke-width: 1.8;
      fill: none;
    }

    /* Placeholder (no cover image) */
    .album-thumb-placeholder {
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 12px;
      background: linear-gradient(135deg, var(--warm-white) 0%, #e8e0d5 100%);
    }

    .album-thumb-placeholder svg {
      width: 40px;
      height: 40px;
      stroke: var(--light);
      stroke-width: 1.2;
      fill: none;
      opacity: .7;
    }

    .album-thumb-placeholder span {
      font-size: .75rem;
      color: var(--light);
      letter-spacing: .06em;
      text-transform: uppercase;
    }

    /* ── Empty state ───────────────────────────────────────── */
    .gallery-empty {
      text-align: center;
      padding: 80px 24px;
      color: var(--light);
    }

    .gallery-empty svg {
      width: 52px;
      height: 52px;
      stroke: var(--border);
      stroke-width: 1;
      fill: none;
      margin-bottom: 20px;
    }

    .gallery-empty p {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.3rem;
      font-weight: 300;
      color: var(--mid);
    }

    /* ── Fade-in animation ─────────────────────────────────── */
    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(22px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .album-card {
      opacity: 0;
      animation: fadeUp .5s ease forwards;
    }

    .album-card:nth-child(1) {
      animation-delay: .00s;
    }

    .album-card:nth-child(2) {
      animation-delay: .07s;
    }

    /* etc */

    /* Pure CSS fallback for Blade (no SCSS loop) */
    .album-card:nth-child(1) {
      animation-delay: .00s;
    }

    .album-card:nth-child(2) {
      animation-delay: .07s;
    }

    .album-card:nth-child(3) {
      animation-delay: .14s;
    }

    .album-card:nth-child(4) {
      animation-delay: .21s;
    }

    .album-card:nth-child(5) {
      animation-delay: .28s;
    }

    .album-card:nth-child(6) {
      animation-delay: .35s;
    }

    .album-card:nth-child(7) {
      animation-delay: .42s;
    }

    .album-card:nth-child(8) {
      animation-delay: .49s;
    }

    .album-card:nth-child(9) {
      animation-delay: .56s;
    }

    .album-card:nth-child(10) {
      animation-delay: .63s;
    }

    .album-card:nth-child(11) {
      animation-delay: .70s;
    }

    .album-card:nth-child(12) {
      animation-delay: .77s;
    }

    /* ── Responsive ────────────────────────────────────────── */
    @media (max-width: 600px) {
      .gallery-section {
        padding: 52px 0 72px;
      }

      .albums-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        padding: 0 16px;
      }

      .album-info h3 {
        font-size: 1rem;
      }
    }
  </style>
@endpush
@section('content')
  <header class="page-header" style="margin-bottom: 100px !important;">
    <div class="page-title default center " style="display: block">

      <div class="overlay"></div>
      <div class="container">
        <div class="row">
          <div class="page-title-container">
            <h1 class="page-title-heading">Gallery</h1>
            <div role="navigation" aria-label="Breadcrumbs" class="breadcrumb-trail breadcrumbs">
              <div class="trail-items"><span class="trail-item trail-begin"><a href="{{ route('home.index') }}"
                    rel="home"><span>Home</span></a></span><span class="sep">/</span><span
                  class="trail-item trail-end"><span><span>Gallery</span></span></span></div>
            </div>
          </div><!-- /.col-md-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </div><!-- /.page-title -->
  </header><!-- /.page-header -->
  <section class="gallery-section">

    {{-- Albums grid --}}
    @if ($albums->count())
      <div class="albums-grid">
        @foreach ($albums as $album)
          <a href="{{ route('web.gallery.album.show', $album->id) }}" class="album-card" title="{{ $album->name }}">


            <div class="album-thumb">
              @if ($album->galleries->first()->image)
                <img src="{{ asset($album->galleries->first()->image) }}" alt="{{ $album->name }}" loading="lazy">
              @else
                <div class="album-thumb-placeholder">
                  <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                    <circle cx="8.5" cy="8.5" r="1.5" />
                    <polyline points="21 15 16 10 5 21" />
                  </svg>
                  <span>No cover</span>
                </div>
              @endif

              {{-- Photo count badge --}}
              <div class="album-badge">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                  <circle cx="8.5" cy="8.5" r="1.5" />
                  <polyline points="21 15 16 10 5 21" />
                </svg>
                {{ $album->galleries ? $album->galleries->count() : 0 }}
              </div>

              {{-- Hover overlay --}}
              <div class="album-thumb-overlay">
                <span class="overlay-cta">
                  View Album
                  <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <line x1="5" y1="12" x2="19" y2="12" />
                    <polyline points="12 5 19 12 12 19" />
                  </svg>
                </span>
              </div>
            </div>

            {{-- Card info --}}
            <div class="album-info">
              <h3>{{ $album->name }}</h3>
              <div class="album-meta">
                <span>
                  <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                  </svg>
                  {{ $album->created_at->format('M Y') }}
                </span>
              </div>
            </div>

          </a>
        @endforeach
      </div>
    @else
      <div class="gallery-empty">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
          <circle cx="8.5" cy="8.5" r="1.5" />
          <polyline points="21 15 16 10 5 21" />
        </svg>
        <p>No albums yet. Check back soon.</p>
      </div>
    @endif

  </section>
@endsection
