@props(['pdfurl' => null, 'id' => null, 'delete_route' => null, 'title' => 'Existing Image'])
@if ($pdfurl != '')
    <p class="my-3 ">{{ $title }}</p>
    <span class="my-3 pe-3" style="position: relative;">
        {{-- <img src="{{ asset($imageurl) }}" alt="image" height="200px" width="auto" style="margin-bottom: 35px;"/> --}}
        <iframe 
        src="{{ asset($pdfurl) }}" 
        width="auto" 
        height="200px"
        style="border: 1px solid #ccc;">
        </iframe>
        @if ($delete_route != null)
            <a href="{{ route($delete_route, ['extra' => $id, 'image' => $pdfurl]) }}"
                style="position: absolute;top:-80px; right:20px; " class="btn btn-gradient-danger btn-sm "><span
                    class="mdi mdi-delete-forever"></span></a>
        @endif
    </span>
@endif
