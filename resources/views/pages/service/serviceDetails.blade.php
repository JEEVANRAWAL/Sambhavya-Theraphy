@extends('layout.main')
@section('title', $service->title)
@section('description', $service->description ?? '')
@section('image', asset($service->thumbnail))
@section('content')
  <div id="main-content" class="site-main clearfix" style="margin-top: 50px; margin-bottom: 50px;">
    <div id="themesflat-content" class="page-wrap sidebar-right">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="wrap-content-area">
              @if (!empty($service))
                <div id="primary" class="content-area">
                  <main id="main" class="main-content" role="main">
                    <div class="entry-content">

                      <div class="featured-post" style="width: 100%; max-width: 704.72px;"><img fetchpriority="high"
                          width="100%" height="399" src="{{ asset($service->thumbnail) }}"
                          class="attachment-themesflat-service-single size-themesflat-service-single wp-post-image"
                          alt="" decoding="async" /></div>


                      <h1 class="post-title">{{ $service->title }}</h1>

                      <div data-elementor-type="wp-post" data-elementor-id="1500" class="elementor elementor-1500">
                        <div class="elementor-element elementor-element-1a3ecb29 e-flex e-con-boxed e-con e-parent"
                          data-id="1a3ecb29" data-element_type="container">
                          <div class="e-con-inner">
                            <div
                              class="elementor-element elementor-element-e05e21e elementor-widget elementor-widget-text-editor"
                              data-id="e05e21e" data-element_type="widget" data-widget_type="text-editor.default">
                              <div class="elementor-widget-container">

                                <p>{!! $service->description !!}</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                    </div><!-- ./entry-content -->
                  </main><!-- #main -->
                </div><!-- #primary -->
              @endif

              <div id="secondary" class="widget-area" role="complementary">
                <div class="sidebar">
                  <div id="widget_recent_services-7" class="widget widget-recent-services">
                    <div class="info" style="margin-bottom: 50px;">
                      <h5>Infomation</h5>
                      <ul class="list-info" style="margin-bottom: 20px;">
                        <li><i class="icon-healingy-mail"></i> <a href="#">{{ $global_organization[0]['email'] }}
                          </a></li>
                        <li><i class="icon-healingy-phone"></i>{{ $global_organization[0]['phone'] }}</li>
                        <li><i class="icon-healingy-map"></i>{{ $global_organization[0]['address'] }} </li>
                      </ul>
                      <a class="wpcf7-form-control wpcf7-submit has-spinner btn-submit"
                        style="color: white !important; cursor: pointer;" href="{{ route('web.funnel.types') }}">Get
                        Your
                        Consult </a>
                    </div>
                    <h4 class="widget-title">More Services</h4>
                    <ul class="recent-services clearfix">
                      @if (isset($services) && count($services) > 0)
                        @foreach ($services as $service)
                          <li class="item">
                            <div class="text">
                              <h6><a href="{{ route('web.service.show', $service->id) }}"
                                  rel="bookmark">{{ $service->title }}</a></h6>
                            </div><!-- /.text -->
                          </li>
                        @endforeach
                      @else
                        <li class="item">
                          <div class="text">
                            <h6><a href="{{ route('web.service.index') }}" rel="bookmark">No Services</a></h6>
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
