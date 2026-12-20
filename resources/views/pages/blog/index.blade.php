@extends('layout.main')
@section('title', 'Blog')
@section('description', 'Articles on mental health, therapy and everyday wellbeing from the team at Sambhavya Wellness Clinic.')
@section('canonical', $blogs->currentPage() > 1 ? $blogs->url($blogs->currentPage()) : route('web.blog.index'))

@push('css')
  <style>
    @media(max-width: 767px) {

      .blog-grid-simple.blog-three-columns>.item,
      .blog-grid-simple.columns-3>.item,
      .blog-grid.blog-three-columns>.item,
      .blog-grid.columns-3>.item {
        float: left;
        width: 100% !important;
      }
    }
  </style>
@endpush

@section('content')
  <header class="page-header">
    <div class="page-title default center " style="display: block">

      <div class="overlay"></div>
      <div class="container">
        <div class="row">
          <div class="page-title-container">
            <h1 class="page-title-heading">Blogs</h1>
            <div role="navigation" aria-label="Breadcrumbs" class="breadcrumb-trail breadcrumbs">
              <div class="trail-items"><span class="trail-item trail-begin"><a href="{{ route('home.index') }}"
                    rel="home"><span>Home</span></a></span><span class="sep">/</span><span
                  class="trail-item trail-end"><span><span>Blogs</span></span></span></div>
            </div>
          </div><!-- /.col-md-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </div><!-- /.page-title -->
  </header><!-- /.page-header -->

  <div id="main-content" class="site-main clearfix" style="margin-top: 90px; margin-bottom: 90px;">
    <div id="themesflat-content" class="page-wrap fullwidth">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="wrap-content-area clearfix">
              <div id="primary" class="content-area">
                <main id="main" class="post-wrap" role="main">
                  <div class="wrap-blog-article blog-archive blog-grid blog-three-columns has-post-content">
                    @if (isset($blogs) && count($blogs) > 0)
                      @foreach ($blogs as $blog)
                        <div class="item">
                          <article id="post-1327"
                            class="blog-post post-1327 post type-post status-publish format-standard has-post-thumbnail hentry category-therapy tag-therapy">
                            <div class="main-post entry-border">
                              <div class="featured-post"><img fetchpriority="high" width="594" height="446"
                                  src="{{ asset($blog->thumbnail) }}"
                                  class="attachment-themesflat-blog-grid size-themesflat-blog-grid wp-post-image"
                                  alt="" decoding="async" />
                                <div class="overlay"></div>
                              </div>
                              <div class="content-post">
                                <div class="post-meta"><span class="item-meta post-categories"><a
                                      rel="category tag">{{ $blog->tag->name }}</a></span></div>
                                <div class="entry-box-title clearfix">
                                  <div class="wrap-entry-title">
                                    <h2 class="entry-title"><a
                                        href="{{ route('web.blog.details', ['slug' => $blog->slug]) }}"
                                        rel="bookmark">{{ $blog->title }}</a></h2>
                                  </div><!-- /.wrap-entry-title -->
                                </div>
                                <div class="post-content post-excerpt clearfix">
                                  <p>{!! Str::limit($blog->description, 80) !!}</p>
                                </div>
                              </div><!-- /.entry-post -->

                            </div><!-- /.main-post -->
                          </article><!-- #post-## -->
                        </div>
                      @endforeach
                    @else
                      <div class="photos"
                        style="display: flex; align-items: center; justify-content: center; width: 100%; height: 400px; flex-direction: column;">
                        <div style="height: 35px; width: 35px; margin-bottom: 10px;">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" fill="none"
                            stroke="currentColor" stroke-width="32" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M144 208V432A96 96 0 1 0 240 336" />
                            <path d="M312 184A144 144 0 0 1 456 328" />
                            <path d="M312 88A240 240 0 0 1 552 328" />
                          </svg>
                        </div>
                        <div>
                          <p>No blogs in this section yet.</p>
                        </div>
                      </div>
                    @endif

                  </div>
                </main><!-- #main -->
                @if (isset($blogs) && count($blogs) > 0)
                  <div class="clearfix">


                    <nav class="navigation paging-navigation pager-numeric blog" role="navigation"
                      style="text-align: center;">
                      <div class="pagination loop-pagination">
                        {{-- Previous Page --}}
                        @if ($blogs->onFirstPage())
                          <span class="page-numbers current">{{ $blogs->currentPage() }}</span>
                        @else
                          <a class="page-numbers"
                            href="{{ $blogs->previousPageUrl() }}">{{ $blogs->currentPage() - 1 }}</a>
                          <span aria-current="page" class="page-numbers current">{{ $blogs->currentPage() }}</span>
                        @endif

                        {{-- Next Pages --}}
                        @for ($i = $blogs->currentPage() + 1; $i <= min($blogs->currentPage() + 2, $blogs->lastPage()); $i++)
                          <a class="page-numbers" href="{{ $blogs->url($i) }}">{{ $i }}</a>
                        @endfor

                        {{-- Next Arrow --}}
                        @if ($blogs->hasMorePages())
                          <a class="next page-numbers" href="{{ $blogs->nextPageUrl() }}">
                            <i class="icon-healingy-chev-right"></i>
                          </a>
                        @endif
                      </div>
                    </nav>


                  </div>
                @endif
              </div><!-- #primary -->

            </div><!-- /.wrap-content-area -->
          </div><!-- /.col-md-12 -->
        </div><!-- /.row -->
      </div>



    </div><!-- #content -->
  </div><!-- #main-content -->
@endsection
