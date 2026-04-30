@extends('layout.main')
@push('css')
  <style>
    .blog-detail-content-wrapper img {
      width: 600px !important;
      height: 400px !important;
    }
  </style>
@endpush
@section('content')
  <div id="main-content" class="site-main clearfix blog-detail-content-wrapper" style="margin: 60px 0px;">
    <div id="themesflat-content" class="page-wrap sidebar-right">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div id="primary" class="content-area">
              <main id="main" class="post-wrap" role="main">
                @if (!empty($blog))
                  <article id="post-1327"
                    class="blog-post blog-single post-1327 post type-post status-publish format-standard has-post-thumbnail hentry category-therapy tag-therapy">
                    <!-- begin feature-post single  -->
                    <div class="content-post-sigle-title">
                      <div class=" post-categories"><a rel="category tag">{{ $blog->tag->name }}</a></div>
                      <h1 class="entry-title">{{ $blog->title }}</h1>
                    </div>
                    <div class="content-post-single">
                      <div class="meta">
                        <span class="item-meta post-date"><i class="meta-icon icon-healingy-date"
                            aria-hidden="true"></i><a
                            class="meta-text">{{ Date::parse($blog->created_at)->format('M d, Y') }}</a></span><span
                          class="item-meta post-author"><i class="meta-icon icon-healingy-user" aria-hidden="true"></i><a
                            class="meta-text" title="View all posts by admin" rel="author">by: admin</a></span>
                      </div>
                    </div>

                    <div class="featured-post"><img fetchpriority="high" width="820" height="616"
                        src="{{ asset($blog->thumbnail) }}"
                        class="attachment-themesflat-blog size-themesflat-blog wp-post-image" alt=""
                        decoding="async" /></div> <!-- end feature-post single-->




                    <div class="main-post">
                      <div class="entry-content clearfix">
                        <p>{!! $blog->description !!}</p>
                      </div><!-- .entry-content -->
                    </div><!-- /.main-post -->
                  </article><!-- #post-## -->
                @endif
              </main><!-- #main -->
            </div><!-- #primary -->


            @if (isset($blogs) && count($blogs) > 0)
              <div id="secondary" class="widget-area" role="complementary">
                <div class="sidebar">
                  <div id="widget_recent_post-6" class="widget widget-recent-new">
                    <h4 class="widget-title">Recent News</h4>
                    <ul class="recent-posts-widget  clearfix">
                      @if (isset($blogs[0]))
                        <li class="clearfix thumb-first">
                          <div class="thumb">
                            <span class="overlay-pop"></span>
                            <a href="{{ route('web.blog.details', $blogs[0]->slug) }}">
                              <img width="150" height="113" src="{{ asset($blogs[0]->thumbnail) }}"
                                class="attachment-thumbnail size-thumbnail wp-post-image" alt=""
                                decoding="async" />
                              <time class="post-date date updated"
                                datetime="2024-11-03T08:23:04+00:00">{{ Date::parse($blogs[0]->created_at)->format('d M') }}</time>
                            </a>
                          </div>

                          <div class="text">
                            <div class="inner-meta">

                              <div class="posts-category"><a rel="category tag">{{ $blogs[0]->tag->name }}</a></div>

                            </div>
                            <h6><a href="{{ route('web.blog.details', $blogs[0]->slug) }}"
                                rel="bookmark">{{ $blogs[0]->title }}</a></h6>


                          </div><!-- /.text -->
                        </li>
                      @endif
                      @if (isset($blogs[1]))
                        <li class="clearfix thumb-2nd">
                          <div class="thumb">
                            <span class="overlay-pop"></span>
                            <a href="{{ route('web.blog.details', $blogs[1]->slug) }}">
                              <img width="150" height="113" src="{{ asset($blogs[1]->thumbnail) }}"
                                class="attachment-thumbnail size-thumbnail wp-post-image" alt=""
                                decoding="async" />
                            </a>
                          </div>

                          <div class="text">
                            <div class="inner-meta">
                              <div class="post-date date updated">
                                {{ Date::parse($blogs[1]->created_at)->format('M d, Y') }}
                              </div>


                              <div class="posts-category"><a rel="category tag">{{ $blogs[1]->tag->name }}</a></div>

                            </div>
                            <h6><a href="{{ route('web.blog.details', $blogs[1]->slug) }}"
                                rel="bookmark">{{ $blogs[1]->title }}</a></h6>


                          </div><!-- /.text -->
                        </li>
                      @endif
                      @if (isset($blogs[2]))
                        <li class="clearfix thumb-2nd">
                          <div class="thumb">
                            <span class="overlay-pop"></span>
                            <a href="{{ route('web.blog.details', $blogs[2]->slug) }}">
                              <img width="150" height="113" src="{{ asset($blogs[2]->thumbnail) }}"
                                class="attachment-thumbnail size-thumbnail wp-post-image" alt=""
                                decoding="async" />
                            </a>
                          </div>

                          <div class="text">
                            <div class="inner-meta">
                              <div class="post-date date updated">
                                {{ Date::parse($blogs[2]->created_at)->format('M d, Y') }}</div>


                              <div class="posts-category"><a rel="category tag">{{ $blogs[2]->tag->name }}</a></div>

                            </div>
                            <h6><a href="{{ route('web.blog.details', $blogs[2]->slug) }}"
                                rel="bookmark">{{ $blogs[2]->title }}</a></h6>


                          </div><!-- /.text -->
                        </li>
                      @endif
                      @if (isset($blogs[3]))
                        <li class="clearfix thumb-2nd">
                          <div class="thumb">
                            <span class="overlay-pop"></span>
                            <a href="{{ route('web.blog.details', $blogs[3]->slug) }}">
                              <img width="150" height="113" src="{{ asset($blogs[3]->thumbnail) }}"
                                class="attachment-thumbnail size-thumbnail wp-post-image" alt=""
                                decoding="async" /> </a>
                          </div>

                          <div class="text">
                            <div class="inner-meta">
                              <div class="post-date date updated">
                                {{ Date::parse($blogs[3]->created_at)->format('M d, Y') }}</div>


                              <div class="posts-category"><a rel="category tag">{{ $blogs[3]->tag->name }}</a></div>

                            </div>
                            <h6><a href="{{ route('web.blog.details', $blogs[3]->slug) }}"
                                rel="bookmark">{{ $blogs[3]->title }}</a></h6>


                          </div><!-- /.text -->
                        </li>
                      @endif
                    </ul>
                  </div>
                </div>
              </div><!-- #secondary -->
            @endif



          </div><!-- /.col-md-12 -->
          <div class="col-md-12">
            <div class="related-post related-posts-box">
              <div class="box-wrapper">
                <h3 class="box-title">Related articles</h3>
                {{-- <p>Your go-to source for mental health insights, tools, and advice.</p> --}}
                <div class="box-content">
                  <div class="blog-grid columns-3 has-carousel">
                    @if (isset($related_blogs) && count($related_blogs) > 0)
                      @foreach ($related_blogs as $related_blog)
                        <div class="item">
                          <article
                            class="entry post-1324 post type-post status-publish format-video has-post-thumbnail hentry category-emotional-healing tag-emotional-healing post_format-post-format-video">
                            <div class="entry-border">
                              <div class="featured-post">
                                <div class="post-meta"><span class="item-meta post-date"><a
                                      class="meta-text">{{ Date::parse($related_blog->created_at)->format('d M') }}
                                    </a></span></div> <a href="{{ route('web.blog.details', $related_blog->slug) }}">
                                  <img width="594" height="446" src="{{ asset($related_blog->thumbnail) }}"
                                    class="attachment-themesflat-blog-grid size-themesflat-blog-grid wp-post-image"
                                    alt="" decoding="async" /> </a>
                              </div>

                              <div class="content-post">
                                <div class="post-meta"><span class="item-meta post-categories"><a
                                      rel="category tag">{{ $related_blog->tag->name }}</a></span></div>
                                <h2 class="entry-title">
                                  <a href="{{ route('web.blog.details', $related_blog->slug) }}"
                                    title="Strengthening Relationships Through Communication">
                                    {{ $related_blog->title }} </a>
                                </h2>
                                <div class="post-content post-excerpt clearfix">
                                  <p>{!! Str::limit($related_blog->description, 80) !!}</p>
                                </div>
                              </div>
                            </div>
                          </article><!-- /.entry -->
                        </div>
                      @endforeach
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div><!-- /.row -->
      </div><!-- /.container -->

    </div><!-- #content -->
  </div><!-- #main-content -->
@endsection
