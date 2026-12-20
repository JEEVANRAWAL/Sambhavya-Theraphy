{{-- resources/views/gallery/show.blade.php --}}
@extends('layout.main')
@section('title', 'Videos')
@section('description', 'Watch videos from Sambhavya Wellness Clinic.')


@push('css')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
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

    .video-title {
      font-family: var(--font-heading) !important;
      font-weight: 500 !important;
      color: #011d49 !important;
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

      .video-title {
        font-weight: 300 !important;
      }

      .photos-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        padding: 0 12px;
      }
    }

    @media (min-width: 1024px) {
      .photo-card {
        width: 350px;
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
            <h1 class="page-title-heading">Videos</h1>
            <div role="navigation" aria-label="Breadcrumbs" class="breadcrumb-trail breadcrumbs">
              <div class="trail-items"><span class="trail-item trail-begin"><a href="{{ route('home.index') }}"
                    rel="home"><span>Home</span></a></span><span class="sep">/</span><span
                  class="trail-item trail-end"><span><span>Videos</span></span></span></div>
            </div>
          </div><!-- /.col-md-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </div><!-- /.page-title -->
  </header><!-- /.page-header -->

  <section class="photos-section">

    {{-- Photos grid --}}
    <div class="photos-grid" id="photosGrid">
      @forelse($videos as $index => $video)
        <a href="{{ asset($video->url) }}" class="glightbox" data-type="video">
          <div class="photo-card" data-index="{{ $index }}" data-src="{{ asset($video->url) }}"
            data-caption="{{ $video->title ?? '' }}" title="{{ $video->title ?? '' }}" style="background-color: #FFFFFF;">
            @if (isset($video->url))
              <div style="width: 100%; height: 100%;" style="background-color: #FFFFFF !important;">
                <x-admin.video-view :url="$video->url" title="Video" width="100%" height="80%" />
                <p class="video-title" style="margin: 5px; margin-left: 10px; font-weight: 900; color: #FFFFFF;">
                  {{ $video->title ?? 'No title available' }}
                </p>
              </div>
            @endif
          </div>
        </a>
      @empty
        <div class="photos-empty">
          <svg viewBox="0 0 24 24">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
            <circle cx="8.5" cy="8.5" r="1.5" />
            <polyline points="21 15 16 10 5 21" />
          </svg>
          <p>No videos in this section yet.</p>
        </div>
      @endforelse
    </div>

  </section>
@endsection
@push('js')
  <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

  <script>
    const lightbox = GLightbox({
      selector: '.glightbox'
    });
  </script>
@endpush
