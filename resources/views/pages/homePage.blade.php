@extends('layout.main')
@push('css')
  <link rel="stylesheet" href="{{ asset('web/css/qualifiedTherapistHomeSection.css') }}">
  <link rel="stylesheet" href="{{ asset('web/css/qualified-therapist-top-shapedivider.css') }}">
  <link rel="stylesheet" href="{{ asset('web/css/qualified-therapist-buttom-shapedivider.css') }}">
  <link rel="stylesheet" href="{{ asset('web/css/banner-buttom-shapedivider.css') }}">
  <link rel="stylesheet" href="{{ asset('web/css/whatwedo-top-shapedivider.css') }}">
  <link rel="stylesheet" href="{{ asset('web/css/whatwedo-buttom-shapedivider.css') }}">
  <link rel="stylesheet" href="{{ asset('web/css/testimonials-top-shapedivider.css') }}">
  <link rel="stylesheet" href="{{ asset('web/css/testimonials-buttom-shapedivider.css') }}">
  <style>
    @media (min-width: 1220px) {
      .banner-btn-wrapper {
        width: 180px !important;
        font-size: 14px !important;
      }
    }

    @media (min-width: 1024px) {

      .banner-bg {
        padding: 100px !important;
      }
    }

    @media (max-width: 800px) {
      .testimonial-content-wrapper {
        padding-top: 50px !important;
      }
    }

    body.modal-open {
      overflow: hidden;
    }
  </style>
@endpush
@section('content')
  <div id="main-content" class="site-main clearfix">
    <div id="themesflat-content" class="page-wrap">
      <div data-elementor-type="wp-page" data-elementor-id="1168" class="elementor elementor-1168">
        <div class="elementor-element elementor-element-2613898 e-con-full e-flex e-con e-parent" data-id="2613898"
          data-element_type="container">
          @if (isset($heroSection) && Count($heroSection) > 0)
            <!-- HERO -->
            <section class="hero">
              <!-- LEFT -->
              <div class="hero-left">
                <div class="hero-eyebrow">
                  <div class="eyebrow-dot"></div>
                  <span>{{ $heroSection[0]->hero_eyebrow }}</span>
                </div>
                @php
                  $wordsArray = explode(' ', $heroSection[0]->hero_heading);

                  $first = implode(' ', array_slice($wordsArray, 0, 2));
                  $second = implode(' ', array_slice($wordsArray, 2, 2));
                  $third = implode(' ', array_slice($wordsArray, 4));
                @endphp
                <h1 class="hero-heading">
                  {{ $first ?? '' }}<br>
                  {{ $second ?? '' }}
                  @if (!empty($third))
                    <em>{{ $third }}</em>
                  @endif
                </h1>

                <p class="hero-subtext">
                  What type of therapy are you looking for?
                </p>
                @if (isset($theraphy_cards) && Count($theraphy_cards) > 0)
                  <div class="therapy-cards">
                    <p class="therapy-label">Choose your path</p>
                    <div class="cards-row">
                      @foreach ($theraphy_cards as $theraphy_card)
                        <a data-type="{{ strtolower($theraphy_card->name) }}" data-id="{{ $theraphy_card->id }}"
                          href="{{ route('web.funnel.index', ['theraphy_card_id' => $theraphy_card->id]) }}"
                          class="card">
                          <div class="card-icon">
                            @if (strtolower($theraphy_card->name) == 'individual')
                              <svg viewBox="0 0 24 24">
                                <path
                                  d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z" />
                              </svg>
                            @elseif(strtolower($theraphy_card->name) == 'couples' ||
                                    strtolower($theraphy_card->name) == 'family' ||
                                    strtolower($theraphy_card->name) == 'couple')
                              <svg viewBox="0 0 24 24">
                                <path
                                  d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
                              </svg>
                            @else
                              <svg viewBox="0 0 24 24">
                                <path
                                  d="M12 3C8.13 3 5 6.13 5 10c0 2.38 1.19 4.47 3 5.74V17c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-1.26c1.81-1.27 3-3.36 3-5.74 0-3.87-3.13-7-7-7zm1 13h-2v-1h2v1zm0-3H11v-1.08C9.28 11.5 8 9.88 8 8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 1.88-1.28 3.5-3 3.92V13z" />
                              </svg>
                            @endif
                          </div>
                          <div class="card-type">{{ ucfirst($theraphy_card->name) }}</div>
                          <div class="card-desc">{{ $theraphy_card->label }}</div>
                          <div class="card-arrow">
                            <svg viewBox="0 0 24 24">
                              <path d="M8.59 16.58L13.17 12 8.59 7.41 10 6l6 6-6 6z" />
                            </svg>
                          </div>
                        </a>
                      @endforeach
                    </div>
                  </div>
                @else
                  <div class="hero-left">
                    <p>cards coming soon..</p>
                  </div>
                @endif
              </div>

              <!-- RIGHT – illustration -->
              <div class="hero-right">
                <div class="illustration-wrap">
                  <div class="bg-circle"></div>
                  @php
                    $initial = $heroSection[0]->highlighted_doctor[0]['name'][0];
                    $initialLetter = strtoupper($initial);
                    $expertise = explode(',', $heroSection[0]->highlighted_doctor[0]['expertise']);
                  @endphp
                  <!-- Therapist card -->
                  <div class="therapist-card">
                    <div class="therapist-header">
                      <div class="avatarTwo">{{ $initialLetter }}</div>
                      <div class="therapist-info">
                        <div class="therapist-name">{{ $heroSection[0]->highlighted_doctor[0]['name'] }}</div>
                        <div class="therapist-title">
                          {{ $heroSection[0]->highlighted_doctor[0]['position'] }}
                        </div>
                      </div>
                    </div>

                    <div class="online-dot-wrap">
                      <div class="online-dot"></div>
                      <span class="online-label">Available now</span>
                    </div>

                    <div class="stars">
                      <svg viewBox="0 0 24 24">
                        <path
                          d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                      </svg>
                      <svg viewBox="0 0 24 24">
                        <path
                          d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                      </svg>
                      <svg viewBox="0 0 24 24">
                        <path
                          d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                      </svg>
                      <svg viewBox="0 0 24 24">
                        <path
                          d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                      </svg>
                      <svg viewBox="0 0 24 24">
                        <path
                          d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                      </svg>
                    </div>

                    <div class="specialties">
                      @foreach ($expertise as $item)
                        <span class="tag">{{ $item }}</span>
                      @endforeach
                    </div>

                    <!-- <a href="#" class="match-btn">Get matched →</a> -->
                  </div>

                  <!-- Floating pills -->
                  <div class="stat-pill pill-1">
                    <span class="pill-icon">🛡️</span>
                    <div class="pill-text">
                      <span class="pill-value">100% Confidential</span>
                      <span class="pill-label">Private & secure</span>
                    </div>
                  </div>

                  <div class="stat-pill pill-2">
                    <span class="pill-icon">⚡</span>
                    <div class="pill-text">
                      <span class="pill-value">Matched in 48hrs</span>
                      <span class="pill-label">Fast therapist match</span>
                    </div>
                  </div>
                </div>
              </div>
            </section>
          @endif

          @if (isset($bannerSection) && Count($bannerSection) > 0)
            <div class="elementor-element elementor-element-ece5742 e-flex e-con-boxed e-con e-child banner-bg"
              data-id="ece5742" data-element_type="container" data-settings='{"background_background":"classic"}'
              style="padding: 50px;">
              <div class="custom-shape-divider-top-1776759025">
                <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                  preserveAspectRatio="none">
                  <path
                    d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"
                    class="shape-fill"></path>
                </svg>
              </div>
              <div class="e-con-inner">
                <div
                  class="elementor-element elementor-element-7703118 e-con-full animated-slow e-flex elementor-invisible e-con e-child"
                  data-id="7703118" data-element_type="container" data-settings='{"animation":"fadeIn"}'>
                  <div class="elementor-element elementor-element-e9069ee elementor-widget elementor-widget-heading"
                    data-id="e9069ee" data-element_type="widget" data-widget_type="heading.default">
                    <div class="elementor-widget-container">
                      <h2 class="elementor-heading-title elementor-size-default">
                        {{ $bannerSection[0]->banner_heading }}
                      </h2>
                    </div>
                  </div>
                </div>
                <div
                  class="elementor-element elementor-element-742835d e-con-full animated-slow e-flex elementor-invisible e-con e-child"
                  data-id="742835d" data-element_type="container" data-settings='{"animation":"fadeIn"}'>
                  <div
                    class="elementor-element elementor-element-f3324ed animated-slow elementor-invisible elementor-widget elementor-widget-text-editor"
                    data-id="f3324ed" data-element_type="widget"
                    data-settings='{"_animation":"fadeInUp","_animation_delay":100}'
                    data-widget_type="text-editor.default">
                    <div class="elementor-widget-container">
                      <p>
                        {{ $bannerSection[0]->banner_content }}
                      </p>
                    </div>
                  </div>
                  <div
                    class="elementor-element elementor-element-703241e elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                    data-id="703241e" data-element_type="widget" data-widget_type="divider.default">
                    <div class="elementor-widget-container">
                      <div class="elementor-divider">
                        <span class="elementor-divider-separator"> </span>
                      </div>
                    </div>
                  </div>
                  <div class="elementor-element elementor-element-1a94ff3 e-con-full e-flex e-con e-child"
                    data-id="1a94ff3" data-element_type="container">
                    <div class="elementor-element elementor-element-2bb13e8 e-con-full e-flex e-con e-child"
                      data-id="2bb13e8" data-element_type="container">
                      <div
                        class="elementor-element elementor-element-f86a57c elementor-invisible elementor-widget elementor-widget-tf-button"
                        data-id="f86a57c" data-element_type="widget"
                        data-settings='{"_animation":"fadeInUp","_animation_delay":100}'
                        data-widget_type="tf-button.default">
                        <div class="elementor-widget-container">
                          <div id="tf-step-f86a57c" class="wrap-tf-button" data-tabid="f86a57c">
                            <div class="wrap-tf-button2 banner-btn-wrapper">
                              <a href="{{ route('web.funnel.types') }}" class="tf-button2 tf-btn banner-btn">
                                <span>Book a Consultation<i aria-hidden="true" class="icon-healingy-right"></i></span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="elementor-element elementor-element-96380b3 e-con-full e-flex e-con e-child"
                      data-id="96380b3" data-element_type="container">
                      <div
                        class="elementor-element elementor-element-a168d62 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                        data-id="a168d62" data-element_type="widget"
                        data-settings='{"_animation":"fadeInUp","_animation_delay":100}'
                        data-widget_type="heading.default">
                        <div class="elementor-widget-container">
                          <p class="elementor-heading-title elementor-size-default">
                            Or Call Us: {{ $global_organization[0]['phone'] }}
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="custom-shape-divider-bottom-1777891779">
                <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                  preserveAspectRatio="none">
                  <path
                    d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"
                    opacity=".25" class="shape-fill"></path>
                  <path
                    d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z"
                    opacity=".5" class="shape-fill"></path>
                  <path
                    d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"
                    class="shape-fill"></path>
                </svg>
              </div>
            </div>
          @endif
        </div>
        @if (isset($aboutSection) && Count($aboutSection) > 0)
          <div class="elementor-element elementor-element-6f3f308 e-flex e-con-boxed e-con e-parent" data-id="6f3f308"
            data-element_type="container" data-settings='{"background_background":"classic"}'
            style="background-image: none">
            <div class="e-con-inner">
              <div
                class="elementor-element elementor-element-94a193a animated-slow elementor-invisible elementor-widget elementor-widget-tf-title-section"
                data-id="94a193a" data-element_type="widget"
                data-settings='{"_animation":"fadeInUp","_animation_delay":100}'
                data-widget_type="tf-title-section.default">
                <div class="elementor-widget-container">
                  <div id="tf-title-section-94a193a" class="tf-title-section" data-tabid="94a193a">
                    <div class="title-section">
                      <div class="sub-title">About Sambhavya</div>
                      <h2 class="heading">
                        {{ $aboutSection[0]->about_heading }}
                      </h2>
                      <p class="descrition">
                        {{ Str::limit($aboutSection[0]->about_content, 200) }}
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              <div
                class="elementor-element elementor-element-38814ef animated-slow elementor-invisible elementor-widget elementor-widget-tf-button"
                data-id="38814ef" data-element_type="widget"
                data-settings='{"_animation":"fadeInUp","_animation_delay":100}' data-widget_type="tf-button.default">
                <div class="elementor-widget-container">
                  <div id="tf-step-38814ef" class="wrap-tf-button" data-tabid="38814ef">
                    <div class="wrap-tf-button2">
                      <a href="{{ route('web.about.index') }}" class="tf-button2 tf-button3 tf-btn about-us-btn">
                        <span>Learn More About Us</span>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endif
        @if (isset($qualifiedTherapist_content) && count($qualifiedTherapist_content) > 0)
          <div class="section qualified-therapist">
            <div class="custom-shape-divider-top-1777889579">
              <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                preserveAspectRatio="none">
                <path
                  d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"
                  class="shape-fill"></path>
              </svg>
            </div>
            <!-- ════ LEFT ════ -->
            <div class="left">
              <h2 class="heading">
                {{ $qualifiedTherapist_content[0]->title }}
              </h2>

              <p class="body-copy">
                {{ $qualifiedTherapist_content[0]->description }}
              </p>

              <a href="{{ route('web.funnel.types') }}" class="qualified-therapist-btn">Get matched to a therapist</a>
            </div>

            <!-- ════ RIGHT – COLLAGE ════ -->
            <div class="right">

              <!-- 3 radiating tick marks – top-left -->
              <svg class="deco deco-ticks" width="87" height="114" viewBox="0 0 87 114" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path d="M77.7533 48.5693L72.413 12.0916" stroke="#fff" stroke-width="2" />
                <path d="M46.4775 63.7549L21.4149 37.7034" stroke="#fff" stroke-width="2" />
                <path d="M36.8897 95.0246L0.999999 98.0977" stroke="#fff" stroke-width="2" />
              </svg>


              <!-- Curly loop – bottom-right -->
              <svg class="deco deco-curl" width="81" height="50" viewBox="0 0 81 50" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M1 43.7931C15.2037 51.6584 56.9369 54.5912 54.264 22.9964C51.6926 -7.39862 19.7342 27.3957 54.264 30.5952C82.9834 33.2564 80.7123 5.79921 79.243 1"
                  stroke="#fff" stroke-width="2" />
              </svg>


              <!-- Center large -->
              <div class="photo c-center">
                <img
                  src="{{ !empty($qualifiedTherapists[0]) ? $qualifiedTherapists[0]->image : 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500&q=85&fit=crop&crop=faces,top' }}"
                  alt="Therapist" />
              </div>

              <!-- Top-right -->
              <div class="photo c-tr">
                <img
                  src="{{ !empty($qualifiedTherapists[1]) ? $qualifiedTherapists[1]->image : 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=300&q=80&fit=crop&crop=faces,top' }}"
                  alt="Therapist" />
              </div>

              <!-- Mid-right top -->
              <div class="photo c-mr1">
                <img
                  src="{{ !empty($qualifiedTherapists[2]) ? $qualifiedTherapists[2]->image : 'https://images.unsplash.com/photo-1607746882042-944635dfe10e?w=300&q=80&fit=crop&crop=faces,top' }}"
                  alt="Therapist" />
              </div>

              <!-- Mid-right bottom -->
              <div class="photo c-mr2">
                <img
                  src="{{ !empty($qualifiedTherapists[3]) ? $qualifiedTherapists[3]->image : 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=300&q=80&fit=crop&crop=faces,top' }}"
                  alt="Therapist" />
              </div>

              <!-- Bottom-left -->
              <div class="photo c-bl">
                <img
                  src="{{ !empty($qualifiedTherapists[4]) ? $qualifiedTherapists[4]->image : 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=300&q=80&fit=crop&crop=faces,top' }}"
                  alt="Therapist" />
              </div>

              <!-- Bottom-center -->
              <div class="photo c-bc">
                <img
                  src="{{ !empty($qualifiedTherapists[5]) ? $qualifiedTherapists[5]->image : 'https://images.unsplash.com/photo-1531384441138-2736e62e0919?w=300&q=80&fit=crop&crop=faces,top' }}"
                  alt="Therapist" />
              </div>

            </div><!-- /right -->
            <div class="custom-shape-divider-bottom-1777891483">
              <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                preserveAspectRatio="none">
                <path
                  d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"
                  opacity=".25" class="shape-fill"></path>
                <path
                  d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z"
                  opacity=".5" class="shape-fill"></path>
                <path
                  d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"
                  class="shape-fill"></path>
              </svg>
            </div>
          </div>
        @endif
        @if (isset($whyChooseUs) && Count($whyChooseUs) > 0)
          <div class="elementor-element elementor-element-6c22f89 e-flex e-con-boxed e-con e-parent" data-id="6c22f89"
            data-element_type="container">
            <div class="e-con-inner">
              <div
                class="elementor-element elementor-element-c30a5c6 elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                data-id="c30a5c6" data-element_type="widget" data-widget_type="divider.default">
                <div class="elementor-widget-container">
                  <div class="elementor-divider">
                    <span class="elementor-divider-separator"> </span>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-ae625e0 e-con-full e-flex e-con e-child" data-id="ae625e0"
                data-element_type="container">
                <div class="elementor-element elementor-element-4f4c9e4 e-con-full e-flex e-con e-child"
                  data-id="4f4c9e4" data-element_type="container">
                  <div
                    class="elementor-element elementor-element-859f3ec animated-slow elementor-invisible elementor-widget elementor-widget-tf-title-section"
                    data-id="859f3ec" data-element_type="widget" data-settings='{"_animation":"fadeInUp"}'
                    data-widget_type="tf-title-section.default">
                    <div class="elementor-widget-container">
                      <div id="tf-title-section-859f3ec" class="tf-title-section" data-tabid="859f3ec">
                        <div class="title-section">
                          <div class="sub-title">Why Choose Us</div>
                          <h2 class="heading">
                            {{ $whyChooseUs[0]->heading }}
                          </h2>
                          <p class="descrition">
                            {!! $whyChooseUs[0]->description !!}
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div
                    class="elementor-element elementor-element-d33a833 elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                    data-id="d33a833" data-element_type="widget" data-widget_type="divider.default">
                    <div class="elementor-widget-container">
                      <div class="elementor-divider">
                        <span class="elementor-divider-separator"> </span>
                      </div>
                    </div>
                  </div>
                  @if (isset($whyChooseUs[0]->content) && Count($whyChooseUs[0]->content) > 0)
                    @foreach ($whyChooseUs[0]->content as $whychooseitem)
                      <div
                        class="elementor-element elementor-element-722a1f7 animated-slow elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-invisible elementor-widget elementor-widget-icon-list"
                        data-id="722a1f7" data-element_type="widget"
                        data-settings='{"_animation":"fadeInUp","_animation_delay":100}'
                        data-widget_type="icon-list.default">
                        <div class="elementor-widget-container">
                          <ul class="elementor-icon-list-items">
                            <li class="elementor-icon-list-item">
                              <span class="elementor-icon-list-icon">
                                <i aria-hidden="true" class="icon-healingy-check"></i>
                              </span>
                              <span class="elementor-icon-list-text">{{ $whychooseitem['sub_title'] }}</span>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <div
                        class="elementor-element elementor-element-3d123f3 animated-slow elementor-invisible elementor-widget elementor-widget-text-editor"
                        data-id="3d123f3" data-element_type="widget" data-settings='{"_animation":"fadeInUp"}'
                        data-widget_type="text-editor.default">
                        <div class="elementor-widget-container">
                          <p>
                            {!! $whychooseitem['sub_description'] !!}
                          </p>
                        </div>
                      </div>
                    @endforeach
                  @endif
                  <div
                    class="elementor-element elementor-element-ec6ea0a elementor-invisible elementor-widget elementor-widget-tf-button"
                    data-id="ec6ea0a" data-element_type="widget" data-settings='{"_animation":"fadeInUp"}'
                    data-widget_type="tf-button.default">
                    <div class="elementor-widget-container">
                      <div id="tf-step-ec6ea0a" class="wrap-tf-button" data-tabid="ec6ea0a">
                        <div class="wrap-tf-button2">
                          <a href="{{ route('web.funnel.types') }}" class="tf-button2 tf-button3 tf-btn whychoose-btn">
                            <span>Get Your Consult</span>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="elementor-element elementor-element-774ffb3 e-con-full e-flex e-con e-child"
                  data-id="774ffb3" data-element_type="container">
                  <div class="elementor-element elementor-element-89a750f elementor-widget elementor-widget-image"
                    data-id="89a750f" data-element_type="widget" data-widget_type="image.default">
                    <div class="elementor-widget-container">
                      <img fetchpriority="high" decoding="async" width="570" height="680"
                        src="{{ $whyChooseUs[0]->image }}" class="attachment-large size-large wp-image-2941"
                        alt="" sizes="(max-width: 570px) 100vw, 570px" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endif
        @if (isset($serviceBlogs) && Count($serviceBlogs) > 0)
          <div class="elementor-element elementor-element-9bef10b e-flex e-con-boxed e-con e-parent whatwedo-container"
            data-id="9bef10b" data-element_type="container" data-settings='{"background_background":"classic"}'>
            <div class="custom-shape-divider-top-1777892625">
              <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                preserveAspectRatio="none">
                <path
                  d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"
                  opacity=".25" class="shape-fill"></path>
                <path
                  d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z"
                  opacity=".5" class="shape-fill"></path>
                <path
                  d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"
                  class="shape-fill"></path>
              </svg>
            </div>
            <div class="e-con-inner">
              <div class="elementor-element elementor-element-6b2fa4c e-con-full e-flex e-con e-child" data-id="6b2fa4c"
                data-element_type="container">
                <div class="elementor-element elementor-element-3db7779 e-con-full e-flex e-con e-child"
                  data-id="3db7779" data-element_type="container">
                  <div
                    class="elementor-element elementor-element-fe2b7cf elementor-invisible elementor-widget elementor-widget-tf-title-section"
                    data-id="fe2b7cf" data-element_type="widget"
                    data-settings='{"_animation":"fadeInUp","_animation_delay":100}'
                    data-widget_type="tf-title-section.default">
                    <div class="elementor-widget-container">
                      <div id="tf-title-section-fe2b7cf" class="tf-title-section" data-tabid="fe2b7cf">
                        <div class="title-section">
                          <div class="sub-title">What We Do</div>
                          <h2 class="heading">
                            Counseling & Therapy Services
                          </h2>
                          <p class="descrition">
                            We offer a wide range of services to meet your
                            personal needs
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="elementor-element elementor-element-f080086 e-con-full e-flex e-con e-child"
                  data-id="f080086" data-element_type="container">
                  <div
                    class="elementor-element elementor-element-6d7b9e2 elementor-invisible elementor-widget elementor-widget-tf-button"
                    data-id="6d7b9e2" data-element_type="widget"
                    data-settings='{"_animation":"fadeInUp","_animation_delay":100}'
                    data-widget_type="tf-button.default">
                    <div class="elementor-widget-container">
                      <div id="tf-step-6d7b9e2" class="wrap-tf-button" data-tabid="6d7b9e2">
                        <div class="wrap-tf-button2">
                          <a href="{{ route('web.service.index') }}" class="tf-button2 tf-button3 tf-btn whatWeDo-btn">
                            <span>Explore Our Services</span>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-46289de e-con-full e-flex e-con e-child" data-id="46289de"
                data-element_type="container">
                <div class="elementor-element elementor-element-6d72a8d e-con-full e-flex e-con e-child"
                  data-id="6d72a8d" data-element_type="container">
                  <div
                    class="elementor-element elementor-element-5fbb708 elementor-invisible elementor-widget elementor-widget-tf-service"
                    data-id="5fbb708" data-element_type="widget"
                    data-settings='{"_animation":"fadeIn","_animation_delay":100}' data-widget_type="tf-service.default"
                    style="width: 100%;">
                    <div class="elementor-widget-container">
                      <div class="tf-services-wrap themesflat-services-taxonomy style1" data-tabid="5fbb708">
                        <div class="wrap-services-post row owl-carousel column-3">
                          @foreach ($serviceBlogs as $serviceBlog)
                            <div class="item">
                              <div class="services-post has-image">
                                <div class="image-overlay">
                                  <img decoding="async" src="{{ $serviceBlog->thumbnail }}" alt="image" />
                                </div>
                                <div class="content">
                                  <h5 class="title">
                                    <a href="services/trauma-counseling-2/index.html">{{ $serviceBlog->title }}</a>
                                  </h5>
                                  <p class="description">
                                    {!! Str::limit($serviceBlog->description, 80) !!}
                                  </p>
                                  <div class="tf-button-container">
                                    <a href="{{ route('web.service.show', $serviceBlog->id) }}" class="tf-button">
                                      <span>Read more</span>
                                      <i aria-hidden="true" class="icon-healingy-right1"></i>
                                    </a>
                                  </div>
                                </div>
                              </div>
                            </div>
                          @endforeach
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="custom-shape-divider-bottom-1777894638">
              <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                preserveAspectRatio="none">
                <path
                  d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"
                  opacity=".25" class="shape-fill"></path>
                <path
                  d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z"
                  opacity=".5" class="shape-fill"></path>
                <path
                  d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"
                  class="shape-fill"></path>
              </svg>
            </div>
          </div>
        @endif
        @if (isset($howWeWork) && Count($howWeWork) > 0)
          <div class="elementor-element elementor-element-5e353cb e-flex e-con-boxed e-con e-parent" data-id="5e353cb"
            data-element_type="container">
            <div class="e-con-inner">
              <div class="elementor-element elementor-element-eed0256 e-con-full e-flex e-con e-child" data-id="eed0256"
                data-element_type="container">
                <div
                  class="elementor-element elementor-element-ff0e2d5 elementor-invisible elementor-widget elementor-widget-tf-title-section"
                  data-id="ff0e2d5" data-element_type="widget"
                  data-settings='{"_animation":"fadeInUp","_animation_delay":100}'
                  data-widget_type="tf-title-section.default">
                  <div class="elementor-widget-container">
                    <div id="tf-title-section-ff0e2d5" class="tf-title-section" data-tabid="ff0e2d5">
                      <div class="title-section">
                        <div class="sub-title">How WE Work</div>
                        <h2 class="heading">Counseling & Therapy Services</h2>
                        <p class="descrition">
                          Supporting you from consultation to care for a
                          smooth path to mental well-being.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div
                class="elementor-element elementor-element-7183e8c elementor-hidden-mobile elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                data-id="7183e8c" data-element_type="widget" data-widget_type="divider.default">
                <div class="elementor-widget-container">
                  <div class="elementor-divider">
                    <span class="elementor-divider-separator"> </span>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-4ae9890 e-con-full e-flex e-con e-child" data-id="4ae9890"
                data-element_type="container">
                @php
                  $counter = 0;
                  $total = count($howWeWork);
                  $itiration = 0;
                @endphp
                @foreach ($howWeWork as $howWorkItem)
                  @php
                    $itiration++;
                  @endphp
                  @if ($counter == 0)
                    <div class="elementor-element elementor-element-05d8647 e-con-full e-flex e-con e-child"
                      data-id="05d8647" data-element_type="container">
                  @endif
                  <div class="elementor-element elementor-element-2308a92 e-con-full e-flex e-con e-child"
                    data-id="2308a92" data-element_type="container">
                    <div
                      class="elementor-element elementor-element-8ffb8b8 animated-slow elementor-invisible elementor-widget elementor-widget-heading"
                      data-id="8ffb8b8" data-element_type="widget" data-settings='{"_animation":"fadeIn"}'
                      data-widget_type="heading.default">
                      <div class="elementor-widget-container counter-container">
                        <p class="elementor-heading-title elementor-size-default">
                          {{ $howWorkItem->order }}
                        </p>
                      </div>
                    </div>
                    <div
                      class="elementor-element elementor-element-65c6c59 elementor-invisible elementor-widget elementor-widget-image-box"
                      data-id="65c6c59" data-element_type="widget"
                      data-settings='{"_animation":"fadeInUp","_animation_delay":100}'
                      data-widget_type="image-box.default">
                      <div class="elementor-widget-container">
                        <div class="elementor-image-box-wrapper">
                          <div class="elementor-image-box-content">
                            <h4 class="elementor-image-box-title">
                              {{ $howWorkItem->step_title }}
                            </h4>
                            <p class="elementor-image-box-description">
                              {{ $howWorkItem->step_description }}
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  @php
                    $counter++;
                    if ($counter == 2) {
                        $counter = 0;
                    }
                  @endphp
                  @if ($counter == 0 || $itiration == $total)
              </div>
        @endif
        @endforeach
      </div>
    </div>
  </div>
  @endif
  @if (isset($testimonials) && Count($testimonials) > 0)
    <div
      class="elementor-element elementor-element-35eb822 e-flex e-con-boxed e-con e-parent testimonial-content-wrapper"
      data-id="35eb822" data-element_type="container" data-settings='{"background_background":"classic"}'>
      <div class="custom-shape-divider-top-1777896070">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
          <path
            d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"
            class="shape-fill"></path>
        </svg>
      </div>
      <div class="e-con-inner">
        <div class="elementor-element elementor-element-472c0f5 e-con-full e-flex e-con e-child" data-id="472c0f5"
          data-element_type="container">
          <div
            class="elementor-element elementor-element-9ed92fe elementor-invisible elementor-widget elementor-widget-tf-title-section"
            data-id="9ed92fe" data-element_type="widget"
            data-settings='{"_animation":"fadeInUp","_animation_delay":100}'
            data-widget_type="tf-title-section.default">
            <div class="elementor-widget-container">
              <div id="tf-title-section-9ed92fe" class="tf-title-section" data-tabid="9ed92fe">
                <div class="title-section">
                  <div class="sub-title">Client Testimonials</div>
                  <h2 class="heading">What Our Clients Are Saying</h2>
                  <p class="descrition">
                    Hear from our clients about their experiences
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="elementor-element elementor-element-de5410e e-con-full e-flex e-con e-child" data-id="de5410e"
          data-element_type="container" data-settings='{"background_background":"classic"}'>
          <div class="elementor-element elementor-element-def62af e-con-full e-flex e-con e-child" data-id="def62af"
            data-element_type="container">
            <div
              class="elementor-element elementor-element-afd7653 elementor-widget elementor-widget-tf-testimonial-carousel"
              data-id="afd7653" data-element_type="widget" data-widget_type="tf-testimonial-carousel.default">
              <div class="elementor-widget-container">
                <div class="tfc-testimonial-carousel style-1 no-arrow has-bullets" data-loop="" data-auto=""
                  data-column="1" data-column2="1" data-column3="1" data-spacer="30" data-prev_icon=""
                  data-next_icon="" data-arrow="" data-bullets="yes" data-index_active="0">
                  <div class="owl-carousel owl-theme">
                    @foreach ($testimonials as $testimonial)
                      <div class="item">
                        <div class="item-testimonial">
                          <div class="testimonial-image" style="min-height: 550px; max-height: 550px;">
                            <div class="avatar" style="height: 100%; min-height: 550px; max-height: 550px;">
                              <img decoding="async" src="{{ $testimonial->image }}" alt="image"
                                style="height: 100%; min-height: 550px; max-height: 550px; object-fit: cover;" />
                            </div>
                          </div>
                          <div class="testimonial-content">
                            <div class="rating">
                              <span class="testimonial-star-rating"><span style="width: 100%"></span></span>
                            </div>
                            <div class="description">
                              <p>
                                {{ $testimonial->description }}
                              </p>
                            </div>
                            <div class="name">{{ $testimonial->name }}</div>
                            <div class="position">{{ $testimonial->designation }}</div>
                          </div>
                        </div>
                      </div>
                    @endforeach
                  </div>
                </div>
              </div>
            </div>
          </div>
          {{-- <div
            class="elementor-element elementor-element-9cdde29 elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
            data-id="9cdde29" data-element_type="widget" data-widget_type="divider.default">
            <div class="elementor-widget-container">
              <div class="elementor-divider">
                <span class="elementor-divider-separator"> </span>
              </div>
            </div>
          </div> --}}
          {{-- <div class="elementor-element elementor-element-afd5446 e-con-full e-flex e-con e-child" data-id="afd5446"
            data-element_type="container">
            <div class="elementor-element elementor-element-d872d1d e-con-full e-flex e-con e-child" data-id="d872d1d"
              data-element_type="container">
              <div class="elementor-element elementor-element-0fb1a4f e-con-full e-flex e-con e-child" data-id="0fb1a4f"
                data-element_type="container">
                <div
                  class="elementor-element elementor-element-7ef67f5 animated-slow elementor-invisible elementor-widget elementor-widget-counter"
                  data-id="7ef67f5" data-element_type="widget"
                  data-settings='{"_animation":"fadeIn","_animation_delay":100}' data-widget_type="counter.default">
                  <div class="elementor-widget-container">
                    <div class="elementor-counter">
                      <div class="elementor-counter-title">
                        Years experiences
                      </div>
                      <div class="elementor-counter-number-wrapper">
                        <span class="elementor-counter-number-prefix"></span>
                        <span class="elementor-counter-number" data-duration="2000" data-to-value="20"
                          data-from-value="0" data-delimiter=",">0</span>
                        <span class="elementor-counter-number-suffix">Years</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-5310004 e-con-full e-flex e-con e-child" data-id="5310004"
                data-element_type="container">
                <div
                  class="elementor-element elementor-element-91b3d77 animated-slow elementor-invisible elementor-widget elementor-widget-counter"
                  data-id="91b3d77" data-element_type="widget"
                  data-settings='{"_animation":"fadeIn","_animation_delay":200}' data-widget_type="counter.default">
                  <div class="elementor-widget-container">
                    <div class="elementor-counter">
                      <div class="elementor-counter-title">
                        Happy customers
                      </div>
                      <div class="elementor-counter-number-wrapper">
                        <span class="elementor-counter-number-prefix"></span>
                        <span class="elementor-counter-number" data-duration="2000" data-to-value="1.8"
                          data-from-value="0" data-delimiter=",">0</span>
                        <span class="elementor-counter-number-suffix">k</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="elementor-element elementor-element-4e00031 e-con-full e-flex e-con e-child" data-id="4e00031"
              data-element_type="container">
              <div class="elementor-element elementor-element-a1721af e-con-full e-flex e-con e-child" data-id="a1721af"
                data-element_type="container">
                <div
                  class="elementor-element elementor-element-ccec644 animated-slow elementor-invisible elementor-widget elementor-widget-counter"
                  data-id="ccec644" data-element_type="widget"
                  data-settings='{"_animation":"fadeIn","_animation_delay":300}' data-widget_type="counter.default">
                  <div class="elementor-widget-container">
                    <div class="elementor-counter">
                      <div class="elementor-counter-title">
                        Project completed
                      </div>
                      <div class="elementor-counter-number-wrapper">
                        <span class="elementor-counter-number-prefix"></span>
                        <span class="elementor-counter-number" data-duration="2000" data-to-value="46"
                          data-from-value="0" data-delimiter=",">0</span>
                        <span class="elementor-counter-number-suffix"></span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="elementor-element elementor-element-6ce0be0 e-con-full e-flex e-con e-child" data-id="6ce0be0"
                data-element_type="container">
                <div
                  class="elementor-element elementor-element-408577c animated-slow elementor-invisible elementor-widget elementor-widget-counter"
                  data-id="408577c" data-element_type="widget"
                  data-settings='{"_animation":"fadeIn","_animation_delay":400}' data-widget_type="counter.default">
                  <div class="elementor-widget-container">
                    <div class="elementor-counter">
                      <div class="elementor-counter-title">
                        Awards achievement
                      </div>
                      <div class="elementor-counter-number-wrapper">
                        <span class="elementor-counter-number-prefix"></span>
                        <span class="elementor-counter-number" data-duration="2000" data-to-value="15"
                          data-from-value="0" data-delimiter=",">0</span>
                        <span class="elementor-counter-number-suffix"></span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div> --}}
        </div>
      </div>
      <div class="custom-shape-divider-bottom-1777896229">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
          <path
            d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"
            opacity=".25" class="shape-fill"></path>
          <path
            d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z"
            opacity=".5" class="shape-fill"></path>
          <path
            d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"
            class="shape-fill"></path>
        </svg>
      </div>
    </div>
  @endif
  @if (isset($blogs) && count($blogs) > 0)
    <div class="elementor-element elementor-element-67c8549 e-flex e-con-boxed e-con e-parent" data-id="67c8549"
      data-element_type="container">
      <div class="e-con-inner">
        <div class="elementor-element elementor-element-199e882 e-con-full e-flex e-con e-child" data-id="199e882"
          data-element_type="container">
          <div
            class="elementor-element elementor-element-f48fb74 elementor-invisible elementor-widget elementor-widget-tf-title-section"
            data-id="f48fb74" data-element_type="widget"
            data-settings='{"_animation":"fadeInUp","_animation_delay":100}'
            data-widget_type="tf-title-section.default">
            <div class="elementor-widget-container">
              <div id="tf-title-section-f48fb74" class="tf-title-section" data-tabid="f48fb74">
                <div class="title-section">
                  <div class="sub-title">Favourite Topics</div>
                  <h2 class="heading">Sambhavya Blog & Resources</h2>
                  <p class="descrition">
                    Your go-to source for mental health insights, tools,
                    and advice.
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div
            class="elementor-element elementor-element-b00466c elementor-widget__width-initial elementor-widget elementor-widget-tfposts"
            data-id="b00466c" data-element_type="widget" data-widget_type="tfposts.default">
            <div class="elementor-widget-container">
              <div id="tf-posts-b00466c" class="tf-posts style1 column-4 tablet-column-2 mobile-column-1 has-carousel"
                data-tabid="b00466c" data-loop="no" data-auto="no" data-column="4" data-column2="2" data-column3="1"
                data-prev_icon="" data-next_icon="" data-arrow="no" data-bullets="">
                <div class="owl-carousel">
                  @foreach ($blogs as $blog)
                    <div class="item">
                      <div class="entry blog-post">
                        <div class="featured-post">
                          <a href="{{ route('web.blog.details', $blog->slug) }}">
                            <img decoding="async" src="{{ $blog->thumbnail }}" alt="image" />
                          </a>
                          <div class="post-date-item">
                            <a>{{ Date::parse($blog->created_at)->format('d') }}
                              {{ Date::parse($blog->created_at)->format('M') }}</a>
                          </div>
                        </div>

                        <div class="content">
                          <div class="post-category">
                            <a rel="category tag">{{ $blog->tag->name }}</a>
                          </div>

                          <h5 class="title">
                            <a href="{{ route('web.blog.details', $blog->slug) }}"
                              title="{{ $blog->title }}">{{ $blog->title }}</a>
                          </h5>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endif
  <div class="elementor-element elementor-element-ae37c95 e-flex e-con-boxed e-con e-parent" data-id="ae37c95"
    data-element_type="container">
    <div class="e-con-inner">
      <div class="elementor-element elementor-element-26668c5 e-con-full e-flex e-con e-child contact-container-wrapper"
        data-id="26668c5" data-element_type="container" data-settings='{"background_background":"classic"}'>
        <div class="elementor-element elementor-element-eca8b6c e-con-full e-flex e-con e-child" data-id="eca8b6c"
          data-element_type="container">
          <div
            class="elementor-element elementor-element-0a45f56 elementor-invisible elementor-widget elementor-widget-tf-title-section"
            data-id="0a45f56" data-element_type="widget" data-settings='{"_animation":"fadeIn","_animation_delay":100}'
            data-widget_type="tf-title-section.default">
            <div class="elementor-widget-container">
              <div id="tf-title-section-0a45f56" class="tf-title-section" data-tabid="0a45f56">
                <div class="title-section">
                  <div class="sub-title">Book a Consultation</div>
                  <h2 class="heading">
                    Free Consultation - Begin Your Sambhavya Journey
                  </h2>
                  <p class="descrition">
                    Connect with a dedicated specialist today and take
                    the first step towards a healthier, more
                    fulfilling life.
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div
            class="elementor-element elementor-element-03af594 elementor-widget-divider--view-line elementor-invisible elementor-widget elementor-widget-divider"
            data-id="03af594" data-element_type="widget" data-settings='{"_animation":"fadeIn","_animation_delay":100}'
            data-widget_type="divider.default">
            <div class="elementor-widget-container">
              <div class="elementor-divider">
                <span class="elementor-divider-separator"> </span>
              </div>
            </div>
          </div>
          <div
            class="elementor-element elementor-element-145ba62 elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-invisible elementor-widget elementor-widget-icon-list"
            data-id="145ba62" data-element_type="widget" data-settings='{"_animation":"fadeIn","_animation_delay":100}'
            data-widget_type="icon-list.default">
            <div class="elementor-widget-container">
              <ul class="elementor-icon-list-items">
                <li class="elementor-icon-list-item">
                  <span class="elementor-icon-list-icon">
                    <i aria-hidden="true" class="icon-healingy-mail"></i>
                  </span>
                  <span class="elementor-icon-list-text">{{ $global_organization[0]['email'] }}</span>
                </li>
                <li class="elementor-icon-list-item">
                  <span class="elementor-icon-list-icon">
                    <i aria-hidden="true" class="icon-healingy-phone"></i>
                  </span>
                  <span class="elementor-icon-list-text">{{ $global_organization[0]['phone'] }}</span>
                </li>
                <li class="elementor-icon-list-item">
                  <span class="elementor-icon-list-icon">
                    <i aria-hidden="true" class="icon-healingy-map"></i>
                  </span>
                  <span class="elementor-icon-list-text">{{ $global_organization[0]['address'] }}
                  </span>
                </li>
              </ul>
            </div>
          </div>
          <div
            class="elementor-element elementor-element-3fab534 elementor-invisible elementor-widget elementor-widget-button"
            data-id="3fab534" data-element_type="widget" data-settings='{"_animation":"fadeIn","_animation_delay":100}'
            data-widget_type="button.default">
            <div class="elementor-widget-container">
              <div class="elementor-button-wrapper">
                <a class="elementor-button elementor-button-link elementor-size-sm"
                  href="{{ $global_organization[0]['extra']['map_link'] ?? 'https://maps.app.goo.gl/GVgpgjbGfknhsP1u9' }}"
                  target="_blank">
                  <span class="elementor-button-content-wrapper">
                    <span class="elementor-button-icon">
                      <i aria-hidden="true" class="icon-healingy-right"></i>
                    </span>
                    <span class="elementor-button-text">Open map</span>
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="elementor-element elementor-element-38b5b68 e-con-full e-flex e-con e-child" data-id="38b5b68"
          data-element_type="container">
          <div class="elementor-element elementor-element-29904ef e-con-full e-flex e-con e-child" data-id="29904ef"
            data-element_type="container" data-settings='{"background_background":"classic"}'>
            <div class="elementor-element elementor-element-b5307f4 elementor-widget elementor-widget-heading"
              data-id="b5307f4" data-element_type="widget" data-widget_type="heading.default">
              <div class="elementor-widget-container">
                <h3 class="elementor-heading-title elementor-size-default">
                  Connect With Us
                </h3>
              </div>
            </div>
            <div class="elementor-element elementor-element-4ec8295 elementor-widget elementor-widget-shortcode"
              data-id="4ec8295" data-element_type="widget" data-widget_type="shortcode.default">
              <div class="elementor-widget-container">
                <div class="elementor-shortcode">
                  <div class="screen-reader-response">
                    <p role="status" aria-live="polite" aria-atomic="true"></p>
                    <ul></ul>
                  </div>
                  <form action="{{ route('web.contact.store') }}" method="post">
                    <div class="form-tf-healingy form-service">
                      <span class="wpcf7-form-control-wrap" data-name="text-395"><input size="40" maxlength="400"
                          class="wpcf7-form-control wpcf7-text input-group" aria-invalid="false"
                          placeholder="Your Name" type="text" name="name" /></span>
                      <span class="wpcf7-form-control-wrap" data-name="tel-694"><input size="40" maxlength="400"
                          class="wpcf7-form-control wpcf7-tel wpcf7-text wpcf7-validates-as-tel input-group"
                          aria-invalid="false" placeholder="Your Email" type="tel" name="email" /></span>
                      <span class="wpcf7-form-control-wrap" data-name="tel-694"><input size="40" maxlength="400"
                          class="wpcf7-form-control wpcf7-tel wpcf7-text wpcf7-validates-as-tel input-group"
                          aria-invalid="false" placeholder="Phone Number" type="tel" name="phone" /></span>
                      <span class="wpcf7-form-control-wrap" data-name="tel-694"><input size="40" maxlength="400"
                          class="wpcf7-form-control wpcf7-tel wpcf7-text wpcf7-validates-as-tel input-group"
                          aria-invalid="false" placeholder="Subject" type="tel" name="subject" /></span>
                      <span class="wpcf7-form-control-wrap" data-name="textarea-872">
                        <textarea cols="40" rows="10" maxlength="2000" class="wpcf7-form-control wpcf7-textarea input-group"
                          aria-invalid="false" placeholder="Your mesage" name="message"></textarea>
                      </span>
                      <input class="btn-submit" type="submit" value="submit" style="color: white !important;" />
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
  </div>
  <!-- #content -->
  </div>
  <!-- #main-content -->

  {{-- Notices Modal --}}
  @if (isset($notices) && count($notices) > 0)
    @foreach ($notices as $index => $notice)
      <div class="modal overlay-{{ $index }}" id="overlay-{{ $index }}" role="dialog"
        aria-modal="true" aria-label="Notices">
        <div class="modal-content">

          <div class="modal-head">
            <div class="head-left">
              <div class="bell-wrap" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
              </div>
              <span class="modal-title">Notices</span>
            </div>
            <button class="btn-close" onclick="closeModal('overlay-{{ $index }}')" aria-label="Close">
              <svg viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="modal-body" id="noticeList">
            <div class="notice">
              @if ($notice->type == 'text')
                <div class="notice-text-inner">
                  <div class="notice-content">
                    <div class="notice-header">
                      <div style="display:flex;align-items:center;gap:.45rem;">
                        <div class="unread-dot"></div><span class="notice-date">{{ $notice->created_at }}</span>
                      </div>
                    </div>
                    <div class="notice-body-text">{!! $notice->text !!}</div>
                  </div>
                </div>
              @elseif($notice->type == 'image')
                <div class="notice-img-wrap">
                  <a href="{{ $notice->link !== null ? $notice->link : '' }}" target="_blank">
                    <img src="{{ asset($notice->image) }}" alt="" loading="lazy" />
                  </a>
                </div>
              @endif
            </div>
          </div>

          <div class="modal-foot">
            <span class="foot-note" id="footNote"></span>
          </div>

        </div>
      </div>
    @endforeach
  @endif
@endsection
@push('js')
  <script>
    function openModal() {
      document.querySelectorAll('.modal').forEach(modal => {
        modal.classList.add('open');
      });
      document.body.classList.add('modal-open');
    }

    function closeModal(modelClassName) {
      const modal = document.querySelector('.' + modelClassName);

      if (modal) modal.classList.remove('open');

      const anyOpen = document.querySelector('.modal.open');

      if (!anyOpen) {
        document.body.classList.remove('modal-open');
      }
    }

    window.addEventListener('DOMContentLoaded', () => {
      openModal();
    });
  </script>

  <script>
    const card = document.querySelectorAll('.card');
    card.forEach((item) => {
      item.addEventListener('click', () => {
        let type = item.getAttribute('data-type');
        localStorage.setItem('type', type);
      });
    });
  </script>
@endpush
