@extends('layout.main')
@push('css')
  <link rel='stylesheet' id='themesflat-magnific.popup-css'
    href='{{ asset('wp-content/themes/healingy/css/magnific.popupb34e.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='themesflat-responsive-css'
    href='{{ asset('wp-content/themes/healingy/css/responsiveb34e.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='elementor-frontend-css'
    href='{{ asset('wp-content/uploads/elementor/css/custom-frontend.min1d47.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='elementor-post-17-css' href='{{ asset('wp-content/uploads/elementor/css/post-170197.css') }}'
    type='text/css' media='all' />
  <link rel='stylesheet' id='tf-title-section-css'
    href='{{ asset('wp-content/plugins/plugin-core/assets/css/title-section/tf-title-sectionb34e.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='e-animation-fadeIn-css'
    href='{{ asset('wp-content/plugins/elementor/assets/lib/animations/styles/fadeIn.min4a4c.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='widget-image-css'
    href='{{ asset('wp-content/plugins/elementor/assets/css/widget-image.min4a4c.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='widget-heading-css'
    href='{{ asset('wp-content/plugins/elementor/assets/css/widget-heading.min4a4c.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='widget-counter-css'
    href='{{ asset('wp-content/plugins/elementor/assets/css/widget-counter.min4a4c.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='tf-therapists-css'
    href='{{ asset('wp-content/plugins/plugin-core/assets/css/therapists/tf-therapistsb34e.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='tf-testimonial-css'
    href='{{ asset('wp-content/plugins/plugin-core/assets/css/testimonial/tf-testimonialb34e.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='tf-accordion-css'
    href='{{ asset('wp-content/plugins/plugin-core/assets/css/accordion/tf-accordionb34e.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='elementor-post-1189-css'
    href='{{ asset('wp-content/uploads/elementor/css/post-1189150c.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='tf-toolbar-font-css'
    href='https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans%3Aital%2Cwght%400%2C200..800%3B1%2C200..800&amp;display=swap&amp;ver=1.0'
    type='text/css' media='all' />
  <link rel='stylesheet' id='tf-main-post-type-css'
    href='{{ asset('wp-content/plugins/plugin-core/assets/css/tf-main-post-type68b3.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='elementor-gf-local-archivo-css'
    href='{{ asset('wp-content/uploads/elementor/google-fonts/css/archivo4702.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='elementor-icons-theme_icon_extend-css'
    href='{{ asset('wp-content/themes/healingy/css/icon-healingy8a54.css') }}' type='text/css' media='all' />
@endpush
@section('content')
  <header class="page-header">
    <div class="page-title default center " style="display: block">

      <div class="overlay"></div>
      <div class="container">
        <div class="row">
          <div class="page-title-container">
            <h1 class="page-title-heading">About</h1>
            <div role="navigation" aria-label="Breadcrumbs" class="breadcrumb-trail breadcrumbs">
              <div class="trail-items"><span class="trail-item trail-begin"><a href="{{ route('home.index') }}"
                    rel="home"><span>Home</span></a></span><span class="sep">/</span><span
                  class="trail-item trail-end"><span><span>About</span></span></span></div>
            </div>
          </div><!-- /.col-md-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </div><!-- /.page-title -->
  </header><!-- /.page-header -->

  <div id="main-content" class="site-main clearfix">
    <div id="themesflat-content" class="page-wrap ">
      <div data-elementor-type="wp-page" data-elementor-id="1189" class="elementor elementor-1189">
        @if (!empty($abouts))
          <div class="elementor-element elementor-element-f5b9726 e-flex e-con-boxed e-con e-parent" data-id="f5b9726"
            data-element_type="container">
            <div class="e-con-inner">
              <div class="elementor-element elementor-element-2ff1541 e-flex e-con-boxed e-con e-child"
                data-id="2ff1541" data-element_type="container">
                <div class="e-con-inner">
                  <div
                    class="elementor-element elementor-element-a785992 elementor-widget elementor-widget-tf-title-section"
                    data-id="a785992" data-element_type="widget" data-widget_type="tf-title-section.default">
                    <div class="elementor-widget-container">
                      <div id="tf-title-section-a785992" class="tf-title-section" data-tabid="a785992">

                        <div class="title-section">

                          <h2 class="heading">{{ $abouts[0]->about_heading }}</h2>
                          <p class="descrition">{{ $abouts[0]->about_content }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div
                class="elementor-element elementor-element-928b59a animated-slow elementor-invisible elementor-widget elementor-widget-image"
                data-id="928b59a" data-element_type="widget"
                data-settings="{&quot;_animation&quot;:&quot;fadeIn&quot;}" data-widget_type="image.default">
                <div class="elementor-widget-container">
                  <img fetchpriority="high" decoding="async" width="624" height="576"
                    src="{{ asset($abouts[0]->thumbnail) }}" class="attachment-large size-large wp-image-951"
                    alt="" sizes="(max-width: 624px) 100vw, 624px"
                    style="max-height: 650px; object-fit: cover;" />
                </div>
              </div>
              <div
                class="elementor-element elementor-element-fe4c764 e-con-full animated-slow e-flex elementor-invisible e-con e-child"
                data-id="fe4c764" data-element_type="container"
                data-settings="{&quot;animation&quot;:&quot;fadeIn&quot;}">
                <div class="elementor-element elementor-element-8dcf93c e-con-full e-flex e-con e-child"
                  data-id="8dcf93c" data-element_type="container">
                  <div class="elementor-element elementor-element-4ecfaa7 elementor-widget elementor-widget-heading"
                    data-id="4ecfaa7" data-element_type="widget" data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                      <h3 class="elementor-heading-title elementor-size-default">Our Mission</h3>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-24945bc elementor-widget elementor-widget-text-editor"
                    data-id="24945bc" data-element_type="widget" data-widget_type="text-editor.default">
                    <div class="elementor-widget-container our-mission-wrapper">
                      <p>{!! $abouts[0]->our_mission !!}
                      </p>
                    </div>
                  </div>
                </div>
                <div class="elementor-element elementor-element-007ab4d e-con-full e-flex e-con e-child"
                  data-id="007ab4d" data-element_type="container">
                  <div class="elementor-element elementor-element-3853cce elementor-widget elementor-widget-heading"
                    data-id="3853cce" data-element_type="widget" data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                      <h3 class="elementor-heading-title elementor-size-default">Our Vision</h3>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-2680903 elementor-widget elementor-widget-text-editor"
                    data-id="2680903" data-element_type="widget" data-widget_type="text-editor.default">
                    <div class="elementor-widget-container our-vision-wrapper">
                      <p>{!! $abouts[0]->our_vision !!}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endif
        <div class="elementor-element elementor-element-fa39909 e-flex e-con-boxed e-con e-parent" data-id="fa39909"
          data-element_type="container">
          <div class="e-con-inner">
            <div class="elementor-element elementor-element-f3f1697 e-con-full e-flex e-con e-child" data-id="f3f1697"
              data-element_type="container">
              <div class="elementor-element elementor-element-d1087b5 elementor-widget elementor-widget-tf-title-section"
                data-id="d1087b5" data-element_type="widget" data-widget_type="tf-title-section.default">
                <div class="elementor-widget-container">
                  <div id="tf-title-section-d1087b5" class="tf-title-section" data-tabid="d1087b5">

                    <div class="title-section">
                      <div class="sub-title">Our Teams</div>
                      <h2 class="heading">Meet Our Expert Therapists</h2>
                      <p class="descrition">A team of licensed therapists focused on your mental health and growth.</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-08aef58 elementor-widget elementor-widget-tf-therapists"
                data-id="08aef58" data-element_type="widget" data-widget_type="tf-therapists.default">
                <div class="elementor-widget-container">
                  <div class="tf-therapists-wrap themesflat-therapists-taxonomy" data-tabid="08aef58">

                    <div class="wrap-therapists-post row column-4 ">
                      @if (isset($teams) && count($teams) > 0)
                        @foreach ($teams as $team)
                          <div class="item">
                            <div class="therapists-post">
                              <div class="features-post">
                                <img decoding="async" src="{{ asset($team->image) }}" alt="image">
                                <ul class="list-social">
                                  <li>
                                    <a href="{{ $team->facebook ?? 'www.facebook.com' }}"><i
                                        class="icon-healingy-facebook"></i></a>
                                  </li>
                                  <li>
                                    <a href="{{ $team->twitter ?? 'www.twitter.com' }}"><i
                                        class="icon-healingy-twitter"></i></a>
                                  </li>
                                  <li>
                                    <a href="{{ $team->linkedin ?? 'www.linkedin.com' }}"><i
                                        class="icon-healingy-linkedin2"></i></a>
                                  </li>
                                </ul>
                              </div>
                              <div class="content">
                                <h5 class="title">
                                  <a href="{{ route('web.team.show', $team->id) }}">{{ $team->name }}</a>
                                </h5>
                                <div class="category-therapists">
                                  <a rel="tag">{{ $team->position }}</a>
                                </div>
                              </div>
                            </div>
                          </div>
                        @endforeach
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div><!-- #content -->
  </div><!-- #main-content -->
@endsection
