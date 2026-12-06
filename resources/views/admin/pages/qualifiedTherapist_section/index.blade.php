@extends('admin.layout.admin-layout')
@push('css')
  <link rel="stylesheet" href="{{ asset('admin/css/banner_section.css') }}">
@endpush
@section('body')
  <div class="page">

    <div class="page-header">
      <div>
        <p class="page-title">Qualified Therapist section</p>
        <p class="page-subtitle">Manage your homepage qualified therapist content</p>
      </div>
      <span class="badge"><span class="badge-dot"></span>Live</span>
    </div>

    <p class="section-label">Current content</p>

    @if (isset($qalifiedTherapist_content) && Count($qalifiedTherapist_content) > 0)
      @foreach ($qalifiedTherapist_content as $therapist_content)
        <div class="card">
          <div class="content-row">
            <div style="flex: 1">
              <p class="content-label">Title</p>
              <div style="margin-top: 4px">
                <span class="content-value heading">{{ $therapist_content->title }}</span>
              </div>
            </div>
            @can('edit_qualified_therapist')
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
            <p class="content-label">Description</p>
            <p class="content-value" id="view-heading">
              {{ $therapist_content->description }}
            </p>
          </div>
        </div>
      @endforeach
    @else
      <p style="margin-top: 1rem; color: var(--color-text-secondary)">No content found. Please add banner section content.
      </p>
    @endif
  </div>

  {{-- modal --}}
  <div class="modal" id="overlay" onclick="handleOverlayClick(event)">
    @if (isset($qalifiedTherapist_content) && Count($qalifiedTherapist_content) > 0)
      <form action="{{ route('qualified-therapist.update', $qalifiedTherapist_content[0]->id) }}" method="POST">
        @csrf
        <div class="modal-content" id="modal-content">
          <div class="modal-header">
            <p class="modal-title">Edit banner section</p>
            <button type="button" class="modal-close" onclick="closeModal()">&#x2715;</button>
          </div>
          @foreach ($qalifiedTherapist_content as $therapist_content)
            <div class="modal-body">
              <div class="modal-section">
                <p class="modal-section-title">Qualified Therapist</p>
                <div class="field">
                  <label>Title</label>
                  <input type="text" id="edit-eyebrow" placeholder="Short intro line above heading" name="title"
                    value="{{ $therapist_content->title }}" />
                </div>
                <div class="field">
                  <label>Description</label>
                  <textarea id="edit-heading" rows="8" placeholder="banner description" name="description">{{ $therapist_content->description }}</textarea>
                </div>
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
