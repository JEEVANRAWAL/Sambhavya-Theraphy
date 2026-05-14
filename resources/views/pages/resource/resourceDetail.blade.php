@extends('layout.main')
@push('css')
  <link href="https://cdn.jsdelivr.net/npm/lightbox2@2/dist/css/lightbox.min.css" rel="stylesheet">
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
                            <h6><a href="{{ route('web.resourceCategory.index') }}" rel="bookmark">No Resources</a></h6>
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
@endpush
