@extends('layout.main')
@section('title', 'Search Results')
@section('robots', 'noindex, follow')

@section('content')
  <div id="main-content" class="site-main clearfix">
    <div id="themesflat-content" class="page-wrap">
      <div class="search-container" style="padding: 60px 20px; max-width: 1200px; margin: 0 auto;">
        <div class="search-header" style="text-align: center; margin-bottom: 40px;">
          <h1 class="search-title" style="font-size: 2.5rem; margin-bottom: 10px;">Search Results</h1>
          <p class="search-query">Showing results for: <strong>"{{ $query }}"</strong></p>
        </div>

        <div class="search-tabs"
          style="display: flex; justify-content: center; gap: 10px; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
          <button class="tab-btn active" onclick="openTab(event, 'blogs')"
            style="padding: 10px 20px; cursor: pointer; border: none; background: none; font-weight: bold; color: #333; border-bottom: 3px solid #C5A267;">Blogs</button>
          <button class="tab-btn" onclick="openTab(event, 'reports')"
            style="padding: 10px 20px; cursor: pointer; border: none; background: none; color: #777; border-bottom: 3px solid transparent;">Reports</button>
          <button class="tab-btn" onclick="openTab(event, 'resources')"
            style="padding: 10px 20px; cursor: pointer; border: none; background: none; color: #777; border-bottom: 3px solid transparent;">Resources</button>
        </div>

        <div id="blogs" class="tab-content active" style="display: block;">
          <div class="results-grid"
            style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
            @forelse($results['blogs'] as $blog)
              <div class="result-card"
                style="border: 1px solid #eee; padding: 20px; border-radius: 10px; background: #fff; transition: box-shadow 0.3s ease;">
                <img src="{{ $blog->thumbnail }}" alt="{{ $blog->title }}"
                  style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px; margin-bottom: 15px;">
                <h3 style="font-size: 1.2rem; margin-bottom: 10px;">
                  <a href="{{ route('web.blog.details', $blog->slug) }}"
                    style="text-decoration: none; color: #333;">{{ $blog->title }}</a>
                </h3>
                <p style="font-size: 0.9rem; color: #666; margin-bottom: 15px;">{!! Str::limit($blog->description, 100) !!}
                </p>
                <a href="{{ route('web.blog.details', $blog->slug) }}" class="read-more"
                  style="color: #C5A267; font-weight: bold; text-decoration: none;">Read More →</a>
              </div>
            @empty
              <p style="text-align: center; grid-column: 1 / -1; color: #999; padding: 40px;">No blogs found for this
                search.</p>
            @endforelse
          </div>
        </div>

        <div id="reports" class="tab-content" style="display: none;">
          <div class="results-grid"
            style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
            @forelse($results['reports'] as $report)
              <div class="result-card"
                style="border: 1px solid #eee; padding: 20px; border-radius: 10px; background: #fff;">
                <img src="{{ $report->thumbnail }}" alt="{{ $report->title }}"
                  style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px; margin-bottom: 15px;">
                <h3 style="font-size: 1.2rem; margin-bottom: 10px;">
                  <a href="{{ route('web.report.show', $report->slug) }}"
                    style="text-decoration: none; color: #333;">{{ $report->title }}</a>
                </h3>
                <p style="font-size: 0.9rem; color: #666; margin-bottom: 15px;">{!! Str::limit($report->content, 100) !!}
                </p>
                <a href="{{ route('web.report.show', $report->slug) }}" class="read-more"
                  style="color: #C5A267; font-weight: bold; text-decoration: none;">View Report →</a>
              </div>
            @empty
              <p style="text-align: center; grid-column: 1 / -1; color: #999; padding: 40px;">No reports found for this
                search.</p>
            @endforelse
          </div>
        </div>

        <div id="resources" class="tab-content" style="display: none;">
          <div class="results-grid"
            style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
            @forelse($results['resources'] as $resource)
              <div class="result-card"
                style="border: 1px solid #eee; padding: 20px; border-radius: 10px; background: #fff;">
                <img src="{{ $resource->thumbnail }}" alt="{{ $resource->title }}"
                  style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px; margin-bottom: 15px;">
                <h3 style="font-size: 1.2rem; margin-bottom: 10px;">
                  <a href="{{ route('web.resource.show', $resource->slug) }}"
                    style="text-decoration: none; color: #333;">{{ $resource->title }}</a>
                </h3>
                <p style="font-size: 0.9rem; color: #666; margin-bottom: 15px;">{!! Str::limit($resource->content, 100) !!}
                </p>
                <a href="{{ route('web.resource.show', $resource->slug) }}" class="read-more"
                  style="color: #C5A267; font-weight: bold; text-decoration: none;">Explore Resource →</a>
              </div>
            @empty
              <p style="text-align: center; grid-column: 1 / -1; color: #999; padding: 40px;">No resources found for this
                search.</p>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('js')
  <script>
    function openTab(evt, tabName) {
      var i, tabcontent, tablinks;

      tabcontent = document.getElementsByClassName("tab-content");
      for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
      }

      tablinks = document.getElementsByClassName("tab-btn");
      for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
        tablinks[i].style.color = "#777";
        tablinks[i].style.borderBottom = "3px solid transparent";
      }

      document.getElementById(tabName).style.display = "block";

      evt.currentTarget.className += " active";
      evt.currentTarget.style.color = "#333";
      evt.currentTarget.style.borderBottom = "3px solid #C5A267";
    }
  </script>
@endpush
