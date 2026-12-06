@extends('admin.layout.admin-layout')
@push('css')
  <link rel="stylesheet" href="{{ asset('admin/css/about_section.css') }}">
@endpush
@section('body')
  <div class="page">

    <div class="page-header">
      <div>
        <p class="page-title">About Sambhavya section</p>
        <p class="page-subtitle">Manage your about us content</p>
      </div>
      <span class="badge"><span class="badge-dot"></span>Live</span>
    </div>

    <p class="section-label">Current content</p>

    @if (isset($about_contents) && Count($about_contents) > 0)
      @foreach ($about_contents as $aboutContent)
        <div class="card">
          <div class="content-row">
            <div style="flex: 1">
              <p class="content-label">About Heading</p>
              <div style="margin-top: 4px">
                <span class="content-value heading">{{ $aboutContent->about_heading }}</span>
              </div>
            </div>
            @can('edit_about_section')
              <button class="edit-btn" onclick="openModal()">
                <svg class="edit-icon" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M11.333 2a1.886 1.886 0 012.667 2.667L5.333 13.333H2.667v-2.666L11.333 2z" stroke="currentColor"
                    stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Edit section
              </button>
            @endcan
          </div>
          <div
            style="
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 0.5px solid var(--color-border-tertiary);
          ">
            <p class="content-label">About Description</p>
            <p class="content-value" id="view-heading">
              {{ $aboutContent->about_content }}
            </p>
          </div>

          <div
            style="
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 0.5px solid var(--color-border-tertiary);
          ">
            <p class="content-label">About Image</p>
            <x-admin.image-view :imageurl="$aboutContent->thumbnail" title="Existing Image" />
          </div>

          <div
            style="
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 0.5px solid var(--color-border-tertiary);
          ">
            <p class="content-label">Long Description</p>
            <p class="content-value" id="view-heading">
              {!! $aboutContent->longdescription !!}
            </p>
          </div>

          <div
            style="
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 0.5px solid var(--color-border-tertiary);
          ">
            <p class="content-label">our_mission</p>
            <p class="content-value" id="view-heading">
              {!! $aboutContent->our_mission !!}
            </p>
          </div>

          <div
            style="
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 0.5px solid var(--color-border-tertiary);
          ">
            <p class="content-label">our_vision</p>
            <p class="content-value" id="view-heading">
              {!! $aboutContent->our_vision !!}
            </p>
          </div>
        </div>
      @endforeach
    @else
      <p style="margin-top: 1rem; color: var(--color-text-secondary)">No content found. Please add about section content.
      </p>
    @endif
  </div>

  {{-- modal --}}
  <div class="modal" id="overlay" onclick="handleOverlayClick(event)">
    @if (isset($about_contents) && Count($about_contents) > 0)
      <form action="{{ route('about_section.update', $about_contents[0]->id) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <div class="modal-content" id="modal-content">
          <div class="modal-header">
            <p class="modal-title">Edit about section</p>
            <button type="button" class="modal-close" onclick="closeModal()">&#x2715;</button>
          </div>
          @foreach ($about_contents as $aboutContent)
            <div class="modal-body">
              <div class="modal-section">
                <p class="modal-section-title">About text</p>
                <div class="field">
                  <label>About Heading</label>
                  <input type="text" id="edit-eyebrow" placeholder="Short intro line above heading"
                    name="about_heading" value="{{ $aboutContent->about_heading }}" />
                </div>
                <div class="field">
                  <label>About Description</label>
                  <textarea id="edit-heading" rows="8" placeholder="about description" name="about_content">{{ $aboutContent->about_content }}</textarea>
                </div>

                <div class="field">
                  <x-admin.image-view :imageurl="$aboutContent->thumbnail" title="Existing Thumbnail" />
                  <x-admin.input type="file" name="thumbnail" label="Choose Thumbnail" />
                </div>

                <div class="field">
                  <x-admin.input-textarea :ckeditor="true" name="longdescription" label="Long Description"
                    :oldvalue="$aboutContent->longdescription" />
                </div>

                <div class="field">
                  <x-admin.input-textarea :ckeditor="true" name="our_mission" label="Our Mission" :oldvalue="$aboutContent->our_mission" />
                </div>

                <div class="field">
                  <x-admin.input-textarea :ckeditor="true" name="our_vision" label="Our Vision" :oldvalue="$aboutContent->our_vision" />
                </div>
              </div>
          @endforeach
          <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
            <button class="btn-save" type="submit">Save changes</button>
          </div>
        </div>
      </form>
    @else
      <p style="margin-top: 1rem; color: var(--color-text-secondary)">No content found.</p>
    @endif
  </div>

@endsection

@push('js')
  <script src="{{ asset('admin/js/modal_handler.js') }}"></script>
@endpush
