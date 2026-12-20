@extends('layout.main')
@section('title', 'Contact Us')
@section('description', 'Contact Sambhavya Wellness Clinic in Kathmandu to ask a question or arrange a consultation.')
@push('css')
  <link rel='stylesheet' id='contact-form-7-css'
    href='{{ asset('wp-content/plugins/contact-form-7/includes/css/styles658f.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='themesflat-theme-slug-fonts-css'
    href='https://fonts.googleapis.com/css?family=Archivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C400%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C500%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C500%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C600%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C400%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C400%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C500%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C600%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C600%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C500%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C500%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C500%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C500%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C500%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C400%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C600%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C600%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C400%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C400%7CArchivo%3A100%2C200%2C300%2C400%2C500%2C600%2C700%2C900%2C400'
    type='text/css' media='all' />
  <link rel='stylesheet' id='icon-healingy-css' href='{{ asset('wp-content/themes/healingy/css/icon-healingyb34e.css') }}'
    type='text/css' media='all' />
  <link rel='stylesheet' id='owl-carousel-css'
    href='{{ asset('wp-content/plugins/plugin-core/assets/css/owl.carousel.minb34e.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='themesflat-animated-css'
    href='{{ asset('wp-content/themes/healingy/css/animatedb34e.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='themesflat-main-css' href='{{ asset('wp-content/themes/healingy/css/mainb34e.css') }}'
    type='text/css' media='all' />
  <link rel='stylesheet' id='themesflat-inline-css-css'
    href='{{ asset('wp-content/themes/healingy/css/inline-cssb34e.css') }}' type='text/css' media='all' />

  <link rel='stylesheet' id='themesflat-magnific.popup-css'
    href='{{ asset('wp-content/themes/healingy/css/magnific.popupb34e.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='themesflat-responsive-css'
    href='{{ asset('wp-content/themes/healingy/css/responsiveb34e.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='elementor-frontend-css'
    href='{{ asset('wp-content/uploads/elementor/css/custom-frontend.min1d47.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='elementor-post-17-css' href='{{ asset('wp-content/uploads/elementor/css/post-170197.css') }}'
    type='text/css' media='all' />
  <link rel='stylesheet' id='widget-google_maps-css'
    href='{{ asset('wp-content/plugins/elementor/assets/css/widget-google_maps.min4a4c.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='widget-heading-css'
    href='{{ asset('wp-content/plugins/elementor/assets/css/widget-heading.min4a4c.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='widget-divider-css'
    href='{{ asset('wp-content/plugins/elementor/assets/css/widget-divider.min4a4c.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='widget-icon-list-css'
    href='{{ asset('wp-content/uploads/elementor/css/custom-widget-icon-list.min1d47.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='elementor-post-1841-css'
    href='{{ asset('wp-content/uploads/elementor/css/post-1841d5e9.css') }}' type='text/css' media='all' />
  <link rel='stylesheet' id='tf-toolbar-font-css'
    href='https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans%3Aital%2Cwght%400%2C200..800%3B1%2C200..800&amp;display=swap&amp;ver=1.0'
    type='text/css' media='all' />
  <link rel='stylesheet' id='tf-main-post-type-css'
    href='{{ asset('wp-content/plugins/plugin-core/assets/css/tf-main-post-type68b3.css') }}' type='text/css'
    media='all' />
  <link rel='stylesheet' id='elementor-gf-local-archivo-css'
    href='{{ asset('wp-content/uploads/elementor/google-fonts/css/archivo4702.css') }}' type='text/css' media='all' />
@endpush
@section('content')
  <header class="page-header">
    <div class="page-title default center " style="display: block;">

      <div class="overlay"></div>
      <div class="container">
        <div class="row">
          <div class="page-title-container">
            <h1 class="page-title-heading">Contact</h1>
            <div role="navigation" aria-label="Breadcrumbs" class="breadcrumb-trail breadcrumbs">
              <div class="trail-items"><span class="trail-item trail-begin"><a href="{{ route('home.index') }}"
                    rel="home"><span>Home</span></a></span><span class="sep">/</span><span
                  class="trail-item trail-end"><span><span>Contact</span></span></span></div>
            </div>
          </div><!-- /.col-md-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </div><!-- /.page-title -->
  </header><!-- /.page-header -->

  <div id="main-content" class="site-main clearfix">
    <div id="themesflat-content" class="page-wrap ">
      <div data-elementor-type="wp-page" data-elementor-id="1841" class="elementor elementor-1841">
        <div class="elementor-element elementor-element-a1d2355 e-con-full e-flex e-con e-parent" data-id="a1d2355"
          data-element_type="container">
          <div class="elementor-element elementor-element-94464d5 elementor-widget elementor-widget-google_maps"
            data-id="94464d5" data-element_type="widget" data-widget_type="google_maps.default">
            <div class="elementor-widget-container">
              <div class="elementor-custom-embed">
                @if ($global_organization[0]['extra']['map'])
                  {!! html_entity_decode($global_organization[0]['extra']['map']) !!}
                @else
                  <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d56516.317136178586!2d85.28493305316962!3d27.708954252217314!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb198a307baabf%3A0xb5137c1bf18db1ea!2sKathmandu%2044600!5e0!3m2!1sen!2snp!4v1777281206500!5m2!1sen!2snp"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                @endif
              </div>
            </div>
          </div>
        </div>
        <div class="elementor-element elementor-element-41d77cc e-flex e-con-boxed e-con e-parent" data-id="41d77cc"
          data-element_type="container">
          <div class="e-con-inner">
            <div
              class="elementor-element elementor-element-755b150 e-con-full e-flex e-con e-child contact-container-wrapper"
              data-id="755b150" data-element_type="container"
              data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
              <div class="elementor-element elementor-element-d55b45c e-con-full e-flex e-con e-child" data-id="d55b45c"
                data-element_type="container">
                <div class="elementor-element elementor-element-4bd95dd e-con-full e-flex e-con e-child"
                  data-id="4bd95dd" data-element_type="container">
                  <div class="elementor-element elementor-element-a788467 elementor-widget elementor-widget-heading"
                    data-id="a788467" data-element_type="widget" data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                      <h2 class="elementor-heading-title elementor-size-default sub-title">Book a Consultation</h2>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-cf60804 elementor-widget elementor-widget-heading"
                    data-id="cf60804" data-element_type="widget" data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                      <h3 class="elementor-heading-title elementor-size-default heading">Free Consultation - Begin Your
                        Sambhavya
                        Journey</h3>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-441bc25 elementor-widget elementor-widget-text-editor"
                    data-id="441bc25" data-element_type="widget" data-widget_type="text-editor.default">
                    <div class="elementor-widget-container">
                      <p class="descrition">Connect with a dedicated specialist today and take the first step towards a
                        healthier, more
                        fulfilling life.</p>
                    </div>
                  </div>
                </div>
                <div
                  class="elementor-element elementor-element-f327cef elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                  data-id="f327cef" data-element_type="widget" data-widget_type="divider.default">
                  <div class="elementor-widget-container">
                    <div class="elementor-divider">
                      <span class="elementor-divider-separator">
                      </span>
                    </div>
                  </div>
                </div>
                <div
                  class="elementor-element elementor-element-1e9d555 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list"
                  data-id="1e9d555" data-element_type="widget" data-widget_type="icon-list.default">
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
                <div class="elementor-element elementor-element-acf7528 elementor-widget elementor-widget-button"
                  data-id="acf7528" data-element_type="widget" data-widget_type="button.default">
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
              <div class="elementor-element elementor-element-d5787ac e-con-full e-flex e-con e-child" data-id="d5787ac"
                data-element_type="container">
                <div class="elementor-element elementor-element-ba196f8 e-con-full e-flex e-con e-child"
                  data-id="ba196f8" data-element_type="container"
                  data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                  <div class="elementor-element elementor-element-8339e5d elementor-widget elementor-widget-heading"
                    data-id="8339e5d" data-element_type="widget" data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                      <h3 class="elementor-heading-title elementor-size-default">Contact With Us</h3>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-eb5dada elementor-widget elementor-widget-shortcode"
                    data-id="eb5dada" data-element_type="widget" data-widget_type="shortcode.default">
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
