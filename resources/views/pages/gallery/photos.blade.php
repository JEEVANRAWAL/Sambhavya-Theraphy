{{-- resources/views/gallery/show.blade.php --}}
@extends('layout.main')
@section('title', $album->name . ' Photos')
@section('description', 'Photos from ' . $album->name . ' at ' . config('app.name') . '.')


@push('css')
  <link href="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/css/lightbox.min.css" rel="stylesheet">
  <style>
    /* ── Tokens (same as index) ────────────────────────────── */
    :root {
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

    /* ── Section wrap ──────────────────────────────────────── */
    .photos-section {
      background: var(--cream);
      min-height: 100vh;
      padding: 60px 0 100px;
      font-family: 'DM Sans', sans-serif;
    }


    /* ── Photos grid ───────────────────────────────────────── */
    .photos-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 16px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* ── Photo card ────────────────────────────────────────── */
    .photo-card {
      position: relative;
      aspect-ratio: 1 / 1;
      overflow: hidden;
      background: var(--warm-white);
      border-radius: var(--radius);
      cursor: pointer;
      box-shadow: var(--shadow);
      transition: transform var(--transition), box-shadow var(--transition);
    }

    .photo-card:hover {
      transform: translateY(-4px);
      box-shadow: var(--shadow-hover);
    }

    .photo-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform .55s cubic-bezier(.4, 0, .2, 1),
        filter .4s ease;
      filter: saturate(.85);
    }

    .photo-card:hover img {
      transform: scale(1.07);
      filter: saturate(1.1);
    }

    /* Overlay */
    .photo-card-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(160deg,
          rgba(44, 44, 44, .0) 40%,
          rgba(44, 44, 44, .55) 100%);
      opacity: 0;
      transition: opacity var(--transition);
      display: flex;
      align-items: flex-end;
      padding: 14px;
    }

    .photo-card:hover .photo-card-overlay {
      opacity: 1;
    }

    .photo-card-caption {
      font-size: .78rem;
      color: rgba(255, 255, 255, .9);
      font-weight: 400;
      line-height: 1.4;
      overflow: hidden;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
    }


    /* ── Fade-in ───────────────────────────────────────────── */
    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .photo-card {
      opacity: 0;
      animation: fadeUp .45s ease forwards;
    }

    .photo-card:nth-child(1) {
      animation-delay: .00s;
    }

    .photo-card:nth-child(2) {
      animation-delay: .05s;
    }

    .photo-card:nth-child(3) {
      animation-delay: .10s;
    }

    .photo-card:nth-child(4) {
      animation-delay: .15s;
    }

    .photo-card:nth-child(5) {
      animation-delay: .20s;
    }

    .photo-card:nth-child(6) {
      animation-delay: .25s;
    }

    .photo-card:nth-child(7) {
      animation-delay: .30s;
    }

    .photo-card:nth-child(8) {
      animation-delay: .35s;
    }

    .photo-card:nth-child(9) {
      animation-delay: .40s;
    }

    .photo-card:nth-child(10) {
      animation-delay: .45s;
    }

    .photo-card:nth-child(11) {
      animation-delay: .50s;
    }

    .photo-card:nth-child(12) {
      animation-delay: .55s;
    }

    /* ── Empty state ───────────────────────────────────────── */
    .photos-empty {
      grid-column: 1 / -1;
      text-align: center;
      padding: 80px 24px;
    }

    .photos-empty svg {
      width: 48px;
      height: 48px;
      stroke: var(--border);
      stroke-width: 1;
      fill: none;
      margin-bottom: 18px;
    }

    .photos-empty p {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.2rem;
      font-weight: 300;
      color: var(--mid);
    }



    /* ── Responsive ────────────────────────────────────────── */
    @media (max-width: 640px) {
      .photos-section {
        padding: 44px 0 72px;
      }

      .photos-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        padding: 0 12px;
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
            <h1 class="page-title-heading">{{ $album->name }}</h1>
            <div role="navigation" aria-label="Breadcrumbs" class="breadcrumb-trail breadcrumbs">
              <div class="trail-items"><span class="trail-item trail-begin"><a href="{{ route('home.index') }}"
                    rel="home"><span>Home</span></a></span><span class="sep">/</span><span
                  class="trail-item trail-end"><a
                    href="{{ route('web.gallery.index') }}"><span><span>Gallery</span></span></a></span><span
                  class="sep">/</span><span
                  class="trail-item trail-end"><span><span>{{ $album->name }}</span></span></span></div>
            </div>
          </div><!-- /.col-md-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </div><!-- /.page-title -->
  </header><!-- /.page-header -->

  <section class="photos-section">

    {{-- Photos grid --}}
    <div class="photos-grid" id="photosGrid">
      @forelse($photos as $index => $photo)
        <a href="{{ asset($photo->image) }}" data-lightbox="gallery">
          <div class="photo-card" data-index="{{ $index }}" data-src="{{ asset($photo->image) }}"
            data-caption="{{ $photo->caption ?? '' }}" title="{{ $photo->caption ?? $album->name }}">
            <img src="{{ asset($photo->image) }}" alt="{{ $photo->caption ?? $album->name . ' photo ' . ($index + 1) }}"
              loading="lazy">
          </div>
        </a>
      @empty
        <div class="photos-empty">
          <svg viewBox="0 0 24 24">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
            <circle cx="8.5" cy="8.5" r="1.5" />
            <polyline points="21 15 16 10 5 21" />
          </svg>
          <p>No photos in this album yet.</p>
        </div>
      @endforelse
    </div>

  </section>
@endsection
@push('js')
  <script src="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/js/lightbox-plus-jquery.min.js"></script>
@endpush
