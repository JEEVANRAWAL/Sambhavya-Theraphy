@extends('layout.main')
@section('title', $resource->title)
@section('meta')
  <meta name="description" content="{{ Str::limit(strip_tags($resource->description), 150) }}">

  <!-- Open Graph -->
  <meta property="og:title" content="{{ $resource->title }}">

  <meta property="og:description" content="{{ Str::limit(strip_tags($resource->description), 150) }}">

  <meta property="og:image" content="{{ asset($resource->thumbnail) }}">

  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">

  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:type" content="article">
  <meta property="og:site_name" content="{{ config('app.name') }}">

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $resource->title }}">

  <meta name="twitter:description" content="{{ Str::limit(strip_tags($resource->description), 150) }}">

  <meta name="twitter:image" content="{{ asset($resource->thumbnail) }}">

  <!-- Canonical -->
  <link rel="canonical" href="{{ url()->current() }}">
@endsection
@push('css')
  <link href="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/css/lightbox.min.css" rel="stylesheet">
  <style>
    .share-label {
      font-size: 11px;
      letter-spacing: 2.5px;
      text-transform: uppercase;
      color: #6b7280;
      margin-bottom: 14px;
    }

    .share-buttons {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .share-buttons a,
    .share-buttons button {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 9px 18px;
      border-radius: 6px;
      font-size: 13px;
      font-weight: 500;
      text-decoration: none;
      cursor: pointer;
      border: none;
      font-family: inherit;
      transition: opacity 0.15s, transform 0.12s;
    }

    .share-buttons a:hover,
    .share-buttons button:hover {
      opacity: 0.85;
      transform: translateY(-1px);
    }

    .share-buttons a:active,
    .share-buttons button:active {
      transform: scale(0.97);
    }

    .share-buttons a.facebook {
      background: #1877f2;
      color: #fff;
    }

    .share-buttons a.messenger {
      background: #0099ff;
      color: #fff;
    }

    .share-buttons a.twitter {
      background: #000;
      color: #fff;
    }

    .share-buttons a.whatsapp {
      background: #25d366;
      color: #fff;
    }

    .share-buttons a.linkedin {
      background: #0a66c2;
      color: #fff;
    }

    .share-buttons button.copy-link {
      background: #0d2137;
      color: #fff;
    }

    .share-buttons button.copy-link.copied {
      background: #2d6a4f;
      color: #fff;
    }
  </style>
@endpush
@section('content')
  <div id="main-content" class="site-main clearfix" style="margin-top: 50px; margin-bottom: 50px;">
    <div id="themesflat-content" class="page-wrap sidebar-right">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="wrap-content-area">
              @if (!empty($resource))
                <div id="primary" class="content-area">
                  <main id="main" class="main-content" role="main">
                    <div class="entry-content">

                      <div class="featured-post" style="width: 100%; max-width: 704.72px;"><img fetchpriority="high"
                          width="100%" height="399" src="{{ asset($resource->thumbnail) }}"
                          class="attachment-themesflat-service-single size-themesflat-service-single wp-post-image"
                          alt="" decoding="async" style="object-fit: cover;" /></div>


                      <h4 class="post-title">{{ $resource->title }}</h4>

                      <div data-elementor-type="wp-post" data-elementor-id="1500" class="elementor elementor-1500">
                        <div class="elementor-element elementor-element-1a3ecb29 e-flex e-con-boxed e-con e-parent"
                          data-id="1a3ecb29" data-element_type="container">
                          <div class="e-con-inner">
                            <div
                              class="elementor-element elementor-element-e05e21e elementor-widget elementor-widget-text-editor"
                              data-id="e05e21e" data-element_type="widget" data-widget_type="text-editor.default">
                              <div class="elementor-widget-container">
                                @if ($resource->description != null)
                                  <p>{!! $resource->description !!}</p>
                                @endif

                                @if ($resource->extra != null && isset($resource->extra['file']) && $resource->extra['file'] !== null)
                                  <iframe src="{{ asset($resource->extra['file']) }}" width="auto" height="900px"
                                    style="border: 1px solid #ccc; margin-top: 100px;">
                                  </iframe>
                                @endif
                                @if (
                                    $resource->extra != null &&
                                        isset($resource->extra['images']) &&
                                        is_array($resource->extra['images']) &&
                                        count($resource->extra['images']) > 0)
                                  <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 50px;">
                                    @foreach ($resource->extra['images'] as $image)
                                      <a href="{{ asset($image) }}" data-lightbox="gallery">
                                        <div style="width: 250px; height: 200px;">
                                          <img src="{{ asset($image) }}" alt="image"
                                            style="width: 100%; height: 100%; object-fit: cover;" />
                                        </div>
                                      </a>
                                    @endforeach
                                  </div>
                                @endif
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                    </div><!-- ./entry-content -->
                  </main><!-- #main -->
                  <p class="share-label" style="margin-top: 30px;">Share this resource</p>
                  <div class="share-buttons">

                    {{-- Facebook --}}
                    <a class="facebook" target="_blank"
                      href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094
                                         10.125 24v-8.437H7.078v-3.49h3.047V9.413c0-3.025 1.791-4.697 4.533-4.697
                                         1.312 0 2.686.235 2.686.235v2.97h-1.513c-1.491 0-1.956.93-1.956 1.874v2.25
                                         h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z" />
                      </svg>
                      Facebook
                    </a>

                    {{-- Facebook Messenger --}}
                    <a class="messenger" target="_blank"
                      href="https://www.facebook.com/dialog/send?link={{ urlencode(url()->current()) }}&app_id=YOUR_FACEBOOK_APP_ID&redirect_uri={{ urlencode(url()->current()) }}">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 0C5.373 0 0 4.975 0 11.111c0 3.497 1.745 6.616 4.472 8.652V24l4.086-2.242c1.09.301
                                   2.246.464 3.442.464 6.627 0 12-4.974 12-11.111S18.627 0 12 0zm1.193 14.963l-3.056-3.259
                                   -5.963 3.259 6.559-6.963 3.13 3.259 5.889-3.259-6.559 6.963z" />
                      </svg>
                      Messenger
                    </a>

                    {{-- X / Twitter --}}
                    <a class="twitter" target="_blank"
                      href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($resource->title) }}">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99
                                         21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833
                                         L7.084 4.126H5.117z" />
                      </svg>
                      X / Twitter
                    </a>

                    {{-- WhatsApp --}}
                    <a class="whatsapp" target="_blank"
                      href="https://wa.me/?text={{ urlencode($resource->title . ' ' . url()->current()) }}">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15
                                         -.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463
                                         -2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606
                                         .134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371
                                         -.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51
                                         -.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016
                                         -1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487
                                         .709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758
                                         -.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57
                                         -.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982
                                         .998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884
                                         9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994
                                         c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0
                                         0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588
                                         5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554
                                         0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                      </svg>
                      WhatsApp
                    </a>

                    {{-- Copy Link --}}
                    <button class="copy-link" id="copyBtn" onclick="copyShareLink()">
                      <svg id="copyIcon" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2" />
                        <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1" />
                      </svg>
                      <span id="copyText">Copy Link</span>
                    </button>

                  </div>
                </div><!-- #primary -->
              @endif

              <div id="secondary" class="widget-area" role="complementary">
                <div class="sidebar">
                  <div id="widget_recent_services-7" class="widget widget-recent-services">
                    <div class="info" style="margin-bottom: 50px;">
                      <h5>Infomation</h5>
                      <ul class="list-info" style="margin-bottom: 20px;">
                        <li><i class="icon-healingy-mail"></i><a href="mailto:{{ $global_organization[0]['email'] }}"
                            style="margin-left: 10px;">{{ $global_organization[0]['email'] }}
                          </a></li>
                        <li><i class="icon-healingy-phone"></i><a href="tel:{{ $global_organization[0]['phone'] }}"
                            style="margin-left: 10px;">{{ $global_organization[0]['phone'] }}</a></li>
                        <li><i class="icon-healingy-map"></i><a href=""
                            style="margin-left: 10px;">{{ $global_organization[0]['address'] }}</a></li>
                      </ul>
                      <a class="wpcf7-form-control wpcf7-submit has-spinner btn-submit"
                        style="color: white !important; cursor: pointer;" href="{{ route('web.funnel.types') }}">Get
                        Your
                        Consult </a>
                    </div>
                    <h4 class="widget-title">More Resources</h4>
                    <ul class="recent-services clearfix">
                      @if (isset($resources) && count($resources) > 0)
                        @foreach ($resources as $resource)
                          <li class="item">
                            <div class="text">
                              <h6><a href="{{ route('web.resource.show', $resource->slug) }}"
                                  rel="bookmark">{{ $resource->title }}</a></h6>
                            </div><!-- /.text -->
                          </li>
                        @endforeach
                      @else
                        <li class="item">
                          <div class="text">
                            <h6><a href="{{ route('web.resourceCategory.index') }}" rel="bookmark">No Resources</a>
                            </h6>
                          </div><!-- /.text -->
                        </li>
                      @endif


                    </ul>
                  </div>
                </div>
              </div><!-- #secondary -->
            </div>
          </div>
        </div>
      </div>


    </div><!-- #content -->
  </div><!-- #main-content -->
@endsection
@push('js')
  <script src="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/js/lightbox-plus-jquery.min.js"></script>
  <script>
    function copyShareLink() {
      const url = '{{ url()->current() }}';
      navigator.clipboard.writeText(url).then(function() {
        const btn = document.getElementById('copyBtn');
        const txt = document.getElementById('copyText');
        const icon = document.getElementById('copyIcon');

        btn.classList.add('copied');
        txt.textContent = 'Copied!';
        icon.innerHTML = '<polyline points="20 6 9 17 4 12" stroke-width="2.5"/>';

        setTimeout(function() {
          btn.classList.remove('copied');
          txt.textContent = 'Copy Link';
          icon.innerHTML = '<rect x="9" y="9" width="13" height="13" rx="2"/>' +
            '<path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>';
        }, 2000);
      });
    }
  </script>
@endpush
