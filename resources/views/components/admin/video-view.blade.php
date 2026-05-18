@props(['url', 'width', 'height'])

<div style="width: {{ $width ?? '' }}; height: {{ $height ?? '' }};">
  @php
    $videoLink = $url ?? '';
    $videoId = null;

    // Common patterns: youtube.com/watch?v=ID, youtu.be/ID, /embed/ID, /shorts/ID
    if ($videoLink) {
        // Try parse query (watch?v=)
        $parts = parse_url($videoLink);
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $qs);
            if (!empty($qs['v'])) {
                $videoId = $qs['v'];
            }
        }

        // If not found, try path-based IDs
        if (!$videoId && !empty($parts['path'])) {
            // examples: /watch, /embed/ID, /shorts/ID, /ID (for youtu.be host)
            $path = trim($parts['path'], '/');
            // If host is youtu.be the first segment is the ID
            if (!empty($parts['host']) && str_contains($parts['host'], 'youtu.be')) {
                $videoId = $path;
            } else {
                // segments like embed/ID or shorts/ID or just ID at end
                $segments = explode('/', $path);
                $videoId = end($segments);
            }
        }

        // sanitize: remove extra params such as t=, ? etc
        if ($videoId) {
            $videoId = preg_replace('/[^0-9A-Za-z_-]/', '', $videoId);
        }
    }

    $embedUrl = $videoId ? "https://www.youtube.com/embed/{$videoId}" : $videoLink;
  @endphp

  @if ($videoId)
    <iframe src="{{ $embedUrl }}?rel=0&showinfo=0" title="YouTube video player" frameborder="0"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      referrerpolicy="strict-origin-when-cross-origin" allowfullscreen style="width: 100%; height: 100%;"></iframe>
  @else
    {{-- fallback: show a friendly message or the raw link for debugging --}}
    <p>Video cannot be embedded. <a href="{{ $videoLink }}" target="_blank" rel="noopener">Open on YouTube</a></p>
  @endif
</div>
