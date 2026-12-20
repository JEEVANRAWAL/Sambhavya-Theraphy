@extends('layout.main')
@section('title', 'Our Experts')
@section('description', 'Meet the mental health and wellness professionals at Sambhavya Wellness Clinic in Kathmandu.')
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
  <header class="page-header" style="margin-bottom: 100px !important;">
    <div class="page-title default center " style="display: block">

      <div class="overlay"></div>
      <div class="container">
        <div class="row">
          <div class="page-title-container">
            <h1 class="page-title-heading">Our Experts</h1>
            <div role="navigation" aria-label="Breadcrumbs" class="breadcrumb-trail breadcrumbs">
              <div class="trail-items"><span class="trail-item trail-begin"><a href="{{ route('home.index') }}"
                    rel="home"><span>Home</span></a></span><span class="sep">/</span><span
                  class="trail-item trail-end"><span><span>Our Experts</span></span></span></div>
            </div>
          </div><!-- /.col-md-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </div><!-- /.page-title -->
  </header><!-- /.page-header -->

  <div id="main-content" class="site-main clearfix">
    <div id="themesflat-content" class="page-wrap ">
      <div data-elementor-type="wp-page" data-elementor-id="1565" class="elementor elementor-1565">
        <div class="elementor-element elementor-element-ada0336 e-flex e-con-boxed e-con e-parent" data-id="ada0336"
          data-element_type="container">
          @if (isset($departments) && count($departments) > 0)
            @foreach ($departments as $department)
              @if (!empty($department->teams) && count($department->teams) > 0)
                <div class="elementor-element elementor-element-8b96c65 e-flex e-con-boxed e-con e-parent"
                  data-id="8b96c65" data-element_type="container">
                  <div class="e-con-inner">
                    <div class="elementor-element elementor-element-d5e9738 elementor-widget elementor-widget-heading"
                      data-id="d5e9738" data-element_type="widget" data-widget_type="heading.default">
                      <div class="elementor-widget-container">
                        <h2 class="elementor-heading-title elementor-size-default">{{ $department->name }}</h2>
                      </div>
                    </div>
                    <div
                      class="elementor-element elementor-element-48e6088 elementor-widget elementor-widget-tf-therapists"
                      data-id="48e6088" data-element_type="widget" data-widget_type="tf-therapists.default"
                      style="margin-top: 60px;">
                      <div class="elementor-widget-container">
                        <div class="tf-therapists-wrap themesflat-therapists-taxonomy" data-tabid="48e6088">

                          <div class="wrap-therapists-post row column-4 ">
                            @if (isset($department->teams) && count($department->teams) > 0)
                              @foreach ($department->teams as $team)
                                <div class="item" style="margin-bottom: 40px;">
                                  <div class="therapists-post">
                                    <div class="features-post">
                                      <img decoding="async" src="{{ asset($team->image) }}" alt="image">
                                      <ul class="list-social">
                                        <li>
                                          <a href="{{ $team->facebook ? 'https://' . ltrim($team->facebook, 'https://') : 'https://www.facebook.com' }}"
                                            target="_blank"><i class="icon-healingy-facebook"></i></a>
                                        </li>
                                        <li>
                                          <a href="{{ $team->twitter ? 'https://' . ltrim($team->twitter, 'https://') : 'https://www.twitter.com' }}"
                                            target="_blank"><i class="icon-healingy-twitter"></i></a>
                                        </li>
                                        <li>
                                          <a href="{{ $team->linkedIn ? 'https://' . ltrim($team->linkedIn, 'https://') : 'https://www.linkedin.com' }}"
                                            target="_blank">
                                            <i class="icon-healingy-linkedin2"></i>
                                          </a>
                                        </li>
                                      </ul>
                                    </div>
                                    <div class="content">
                                      <h5 class="title">
                                        <a href="{{ route('web.team.show', $team->id) }}">{{ $team->name }}</a>
                                      </h5>
                                      <div class="category-therapists">
                                        <a href="{{ route('web.team.show', $team->id) }}"
                                          rel="tag">{{ $team->position }}</a>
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
              @endif
            @endforeach
          @endif
        </div>
        <div class="elementor-element elementor-element-5ec0a66 e-flex e-con-boxed e-con e-parent" data-id="5ec0a66"
          data-element_type="container">
          <div class="e-con-inner">
            <div
              class="elementor-element elementor-element-3c1e7b5 e-con-full e-flex e-con e-child contact-container-wrapper"
              data-id="3c1e7b5" data-element_type="container"
              data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
              <div class="elementor-element elementor-element-4545e84 e-con-full e-flex e-con e-child" data-id="4545e84"
                data-element_type="container">
                <div
                  class="elementor-element elementor-element-085f754 elementor-widget elementor-widget-tf-title-section"
                  data-id="085f754" data-element_type="widget" data-widget_type="tf-title-section.default">
                  <div class="elementor-widget-container">
                    <div id="tf-title-section-085f754" class="tf-title-section" data-tabid="085f754">

                      <div class="title-section">
                        <div class="sub-title">Book a Consultation</div>
                        <h2 class="heading">Free Consultation - Begin Your Sambhavya Journey</h2>
                        <p class="descrition">Connect with a dedicated specialist today and take
                          the first step towards a healthier, more
                          fulfilling life.</p>
                      </div>
                    </div>
                  </div>
                </div>
                <div
                  class="elementor-element elementor-element-df81cba elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                  data-id="df81cba" data-element_type="widget" data-widget_type="divider.default">
                  <div class="elementor-widget-container">
                    <div class="elementor-divider">
                      <span class="elementor-divider-separator">
                      </span>
                    </div>
                  </div>
                </div>
                <div
                  class="elementor-element elementor-element-4cbead5 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                  data-id="4cbead5" data-element_type="widget" data-widget_type="icon-list.default">
                  <div class="elementor-widget-container">
                    <ul class="elementor-icon-list-items">
                      <li class="elementor-icon-list-item">
                        <span class="elementor-icon-list-icon">
                          <i aria-hidden="true" class=" icon-healingy-mail"></i> </span>
                        <span class="elementor-icon-list-text">{{ $global_organization[0]['email'] }}</span>
                      </li>
                      <li class="elementor-icon-list-item">
                        <span class="elementor-icon-list-icon">
                          <i aria-hidden="true" class=" icon-healingy-phone"></i> </span>
                        <span class="elementor-icon-list-text">{{ $global_organization[0]['phone'] }}</span>
                      </li>
                      <li class="elementor-icon-list-item">
                        <span class="elementor-icon-list-icon">
                          <i aria-hidden="true" class=" icon-healingy-map"></i> </span>
                        <span class="elementor-icon-list-text">{{ $global_organization[0]['address'] }}</span>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="elementor-element elementor-element-0e03533 elementor-widget elementor-widget-button"
                  data-id="0e03533" data-element_type="widget" data-widget_type="button.default">
                  <div class="elementor-widget-container">
                    <div class="elementor-button-wrapper">
                      <a class="elementor-button elementor-button-link elementor-size-sm"
                        href="{{ $global_organization[0]['extra']['map_link'] ?? 'https://maps.app.goo.gl/GVgpgjbGfknhsP1u9' }}"
                        target="_blank">
                        <span class="elementor-button-content-wrapper">
                          <span class="elementor-button-icon">
                            <i aria-hidden="true" class=" icon-healingy-right"></i> </span>
                          <span class="elementor-button-text">Open map</span>
                        </span>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-4562f80 e-con-full e-flex e-con e-child" data-id="4562f80"
                data-element_type="container">
                <div class="elementor-element elementor-element-b6272ff e-con-full e-flex e-con e-child"
                  data-id="b6272ff" data-element_type="container"
                  data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                  <div class="elementor-element elementor-element-539f134 elementor-widget elementor-widget-heading"
                    data-id="539f134" data-element_type="widget" data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                      <h3 class="elementor-heading-title elementor-size-default">Connect With Us</h3>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-bdc1acb elementor-widget elementor-widget-shortcode"
                    data-id="bdc1acb" data-element_type="widget" data-widget_type="shortcode.default">
                    <div class="elementor-widget-container">
                      <div class="elementor-shortcode">
                        <div class="screen-reader-response">
                          <p role="status" aria-live="polite" aria-atomic="true"></p>
                          <ul></ul>
                        </div>
                        <form action="{{ route('web.contact.store') }}" method="post">
                          <div class="form-tf-healingy form-service">
                            <span class="wpcf7-form-control-wrap" data-name="text-395"><input size="40"
                                maxlength="400" class="wpcf7-form-control wpcf7-text input-group" aria-invalid="false"
                                placeholder="Your Name" type="text" name="name" /></span>
                            <span class="wpcf7-form-control-wrap" data-name="tel-694"><input size="40"
                                maxlength="400"
                                class="wpcf7-form-control wpcf7-tel wpcf7-text wpcf7-validates-as-tel input-group"
                                aria-invalid="false" placeholder="Your Email" type="tel" name="email" /></span>
                            <span class="wpcf7-form-control-wrap" data-name="tel-694"><input size="40"
                                maxlength="400"
                                class="wpcf7-form-control wpcf7-tel wpcf7-text wpcf7-validates-as-tel input-group"
                                aria-invalid="false" placeholder="Phone Number" type="tel"
                                name="phone" /></span>
                            <span class="wpcf7-form-control-wrap" data-name="tel-694"><input size="40"
                                maxlength="400"
                                class="wpcf7-form-control wpcf7-tel wpcf7-text wpcf7-validates-as-tel input-group"
                                aria-invalid="false" placeholder="Subject" type="tel" name="subject" /></span>
                            <span class="wpcf7-form-control-wrap" data-name="textarea-872">
                              <textarea cols="40" rows="10" maxlength="2000" class="wpcf7-form-control wpcf7-textarea input-group"
                                aria-invalid="false" placeholder="Your mesage" name="message"></textarea>
                            </span>
                            <input class="btn-submit" type="submit" value="submit"
                              style="color: white !important;" />
                          </div>
                        </form>
                      </div>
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
