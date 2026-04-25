@extends('layout.main')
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
                          alt="" decoding="async" /></div>


                      <h4 class="post-title">{{ $resource->title }}</h4>

                      <div data-elementor-type="wp-post" data-elementor-id="1500" class="elementor elementor-1500">
                        <div class="elementor-element elementor-element-1a3ecb29 e-flex e-con-boxed e-con e-parent"
                          data-id="1a3ecb29" data-element_type="container">
                          <div class="e-con-inner">
                            <div
                              class="elementor-element elementor-element-e05e21e elementor-widget elementor-widget-text-editor"
                              data-id="e05e21e" data-element_type="widget" data-widget_type="text-editor.default">
                              <div class="elementor-widget-container">
                                @if ($resource->type == 'detail')
                                  <p>{!! $resource->description !!}</p>
                                @endif

                                @if ($resource->type == 'file')
                                  <iframe src="{{ asset($resource->extra['file']) }}" width="auto" height="900px"
                                    style="border: 1px solid #ccc; margin-top: 100px;">
                                  </iframe>
                                @elseif ($resource->type == 'image')
                                  <img src="{{ asset($resource->extra['image']) }}" alt="image" height="200px"
                                    width="auto" style="margin-bottom: 35px; margin-top: 100px;" />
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
                        <li><i class="icon-healingy-mail"></i> <a href="#">{{ $global_organization[0]['email'] }}
                          </a></li>
                        <li><i class="icon-healingy-phone"></i>{{ $global_organization[0]['phone'] }}</li>
                        <li><i class="icon-healingy-map"></i>{{ $global_organization[0]['address'] }} </li>
                      </ul>
                      <a class="wpcf7-form-control wpcf7-submit has-spinner btn-submit"
                        style="color: white !important; cursor: pointer;">Get
                        Your
                        Consult </a>
                    </div>
                    <h4 class="widget-title">More Services</h4>
                    <ul class="recent-services clearfix">
                      <li class="item">
                        <div class="text">
                          <h6><a href="index.html" rel="bookmark">Trauma Counseling</a></h6>
                        </div><!-- /.text -->
                      </li>
                      <li class="item">
                        <div class="text">
                          <h6><a href="../child-adolescent-therapy-2/index.html" rel="bookmark">Child &#038; Adolescent
                              Therapy</a></h6>
                        </div><!-- /.text -->
                      </li>
                      <li class="item">
                        <div class="text">
                          <h6><a href="../group-therapy-2/index.html" rel="bookmark">Group Therapy</a></h6>
                        </div><!-- /.text -->
                      </li>
                      <li class="item">
                        <div class="text">
                          <h6><a href="../couples-therapy-2/index.html" rel="bookmark">Couples Therapy</a></h6>
                        </div><!-- /.text -->
                      </li>
                      <li class="item">
                        <div class="text">
                          <h6><a href="../family-therapy-2/index.html" rel="bookmark">Family Therapy</a></h6>
                        </div><!-- /.text -->
                      </li>
                      <li class="item">
                        <div class="text">
                          <h6><a href="../individual-counseling-2/index.html" rel="bookmark">Individual Counseling</a>
                          </h6>
                        </div><!-- /.text -->
                      </li>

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
