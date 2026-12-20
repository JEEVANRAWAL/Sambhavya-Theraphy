@extends('layout.main')
@section('title', $team->name . ($team->position ? ', ' . $team->position : ''))
@section('description', $team->description ?: $team->name . ' is part of the ' . $team->department->name . ' team at ' . config('app.name') . '.')
@section('image', asset($team->image))
@push('css')
  <link rel='stylesheet' id='themesflat-magnific.popup-css'
    href='{{ asset('wp-content/themes/healingy/css/magnific.popupb34e.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='themesflat-responsive-css'
    href='{{ asset('wp-content/themes/healingy/css/responsiveb34e.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='elementor-frontend-css'
    href='{{ asset('wp-content/uploads/elementor/css/custom-frontend.min1d47.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='elementor-post-17-css' href='{{ asset('wp-content/uploads/elementor/css/post-170197.css') }}'
    type='text/css' media='all' />
  <link rel='stylesheet' id='widget-image-css'
    href='{{ asset('wp-content/plugins/elementor/assets/css/widget-image.min4a4c.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='tf-title-section-css'
    href='{{ asset('wp-content/plugins/plugin-core/assets/css/title-section/tf-title-sectionb34e.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='widget-divider-css'
    href='{{ asset('wp-content/plugins/elementor/assets/css/widget-divider.min4a4c.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='widget-icon-list-css'
    href='{{ asset('wp-content/uploads/elementor/css/custom-widget-icon-list.min1d47.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='widget-heading-css'
    href='{{ asset('wp-content/plugins/elementor/assets/css/widget-heading.min4a4c.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='elementor-post-1565-css'
    href='{{ asset('wp-content/uploads/elementor/css/post-15654f97.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='tf-main-post-type-css'
    href='{{ asset('wp-content/plugins/plugin-core/assets/css/tf-main-post-type68b3.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='elementor-gf-local-archivo-css'
    href='{{ asset('wp-content/uploads/elementor/google-fonts/css/archivo4702.css') }}' type='text/css' media='all' />





  <link rel='stylesheet' id='e-animation-fadeIn-css'
    href='{{ asset('wp-content/plugins/elementor/assets/lib/animations/styles/fadeIn.min4a4c.css') }}' type='text/css'
    media='all' />

  <link rel='stylesheet' id='tf-therapists-css'
    href='{{ asset('wp-content/plugins/plugin-core/assets/css/therapists/tf-therapistsb34e.css') }}' type='text/css'
    media='all' />

  <link rel='stylesheet' id='elementor-post-1205-css'
    href='{{ asset('wp-content/uploads/elementor/css/post-1205efe8.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='tf-toolbar-font-css'
    href='https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans%3Aital%2Cwght%400%2C200..800%3B1%2C200..800&amp;display=swap&amp;ver=1.0'
    type='text/css' media='all' />
@endpush
@section('content')
  <header class="page-header">
    <div class="page-title default center " style="display: block;">

      <div class="overlay"></div>
      <div class="container">
        <div class="row">
          <div class="page-title-container">
            <h1 class="page-title-heading">{{ $team->name }}</h1>
            <div role="navigation" aria-label="Breadcrumbs" class="breadcrumb-trail breadcrumbs">
              <div class="trail-items"><span class="trail-item trail-begin"><a href="{{ route('home.index') }}"
                    rel="home"><span>Home</span></a></span><span class="sep">/</span><span class="trail-item"><a
                    href="{{ route('web.department.index') }}"><span>Teams</span></a></span><span
                  class="sep">/</span><span
                  class="trail-item trail-end"><span><span>{{ $team->name }}</span></span></span></div>
            </div>
          </div><!-- /.col-md-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </div><!-- /.page-title -->
  </header><!-- /.page-header -->

  <div id="main-content" class="site-main clearfix" style="margin-top: 100px;">
    <div id="themesflat-content" class="page-wrap fullwidth">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="wrap-content-area">
              <div id="primary" class="content-area">
                <main id="main" class="main-content" role="main">
                  <div class="entry-content">

                    <div class="single-information-author" style="margin-bottom: 150px;">
                      <div class="featured-post"><img fetchpriority="high" width="450" height="600"
                          src="{{ asset($team->image) }}"
                          class="attachment-themesflat-therapists-single size-themesflat-therapists-single wp-post-image"
                          alt="" decoding="async" /> </div>

                      <div class="content-author">
                        <div class="category-therapists">
                          <a href="{{ route('web.department.teams', $team->department_id) }}"
                            rel="tag">{{ $team->department->name }}</a>
                        </div>
                        <h3 class="post-title">{{ $team->name }}</h3>
                        <ul class="list-social">
                          <li>
                            <a href="{{ $team->facebook ? 'https://' . ltrim($team->facebook, 'https://') : 'https://www.facebook.com' }}"
                              target="_blank"><i class="icon-healingy-facebook"></i></a>
                          </li>
                          <li>
                            <a href="{{ $team->twitter ? 'https://' . ltrim($team->twitter, 'https://') : 'https://twitter.com' }}"
                              target="_blank"><i class="icon-healingy-twitter"></i></a>
                          </li>
                          <li>
                            <a href="{{ $team->linkedIn ? 'https://' . ltrim($team->linkedIn, 'https://') : 'https://www.linkedin.com' }}"
                              target="_blank">
                              <i class="icon-healingy-linkedin2"></i>
                            </a>
                          </li>
                        </ul>
                        <p class="desc"> {!! $team->description ?? '' !!} </p>
                        <h4>Infomation</h4>
                        <ul class="group-infor">

                          @if (filled($team->email))
                            <li class="inner">
                              <span>Email</span>
                              <h6>{{ $team->email }}</h6>
                            </li>
                          @endif

                          @if (filled($team->phone))
                            <li class="inner">
                              <span>Phone Number</span>
                              <h6>{{ $team->phone }}</h6>
                            </li>
                          @endif

                          @if (filled($team->nmc_no))
                            <li class="inner">
                              <span>NMC No.</span>
                              <h6>{{ $team->nmc_no }}</h6>
                            </li>
                          @endif

                          @if (filled($team->qualifications))
                            <li class="inner">
                              <span>Qualifications</span>
                              <h6>{{ $team->qualifications }}</h6>
                            </li>
                          @endif

                          <li class="inner">
                            <span>Position</span>
                            <h6>{{ $team->position ?? '' }}</h6>
                          </li>

                          <li class="inner">
                            <span>Expertise</span>
                            <h6>{{ $team->expertise ?? '' }}</h6>
                          </li>

                        </ul>
                      </div>
                    </div>
                  </div><!-- ./entry-content -->
                </main><!-- #main -->
              </div><!-- #primary -->
            </div>
          </div>
        </div>
      </div>


    </div><!-- #content -->
  </div><!-- #main-content -->
@endsection
