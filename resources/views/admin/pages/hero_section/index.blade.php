@extends('admin.layout.admin-layout')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/css/hero_section.css') }}">
@endpush

@section('body')
<div class="page">

  <div class="page-header">
    <div>
      <p class="page-title">Hero section</p>
      <p class="page-subtitle">Manage your homepage hero content</p>
    </div>
    <span class="badge"><span class="badge-dot"></span>Live</span>
  </div>

  <p class="section-label">Current content</p>

  @if(isset($heroContents) && Count($heroContents) > 0)
    @foreach ( $heroContents as $heroContent )
      <div class="card">
        <div class="content-row">
          <div style="flex: 1">
            <p class="content-label">Eyebrow</p>
            <div style="margin-top: 4px">
              <span class="preview-pill"
                ><span class="preview-dot"></span
                ><span id="view-eyebrow"
                  >{{ $heroContent->hero_eyebrow }}</span
                ></span
              >
            </div>
          </div>
          @can('edit_hero_section')
            <button class="edit-btn" onclick="openModal()">
              <svg
                class="edit-icon"
                viewBox="0 0 16 16"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
              >
                <path
                  d="M11.333 2a1.886 1.886 0 012.667 2.667L5.333 13.333H2.667v-2.666L11.333 2z"
                  stroke="currentColor"
                  stroke-width="1.2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                />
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
          "
        >
          <p class="content-label">Heading</p>
          <p class="content-value heading" id="view-heading">
            {{ $heroContent->hero_heading }}
          </p>
        </div>
      </div>

      <div class="card" style="margin-top: 1rem">
        <p class="content-label" style="margin-bottom: 12px">Featured Doctor</p>
        <div class="doc-card">
          <div class="avatar" id="v-avatar">SM</div>
          <div style="flex: 1">
            <p class="doc-name" id="v-name">{{ $heroContent->highlighted_doctor[0]['name'] }}</p>
            <p class="doc-pos" id="v-position">{{ $heroContent->highlighted_doctor[0]['position'] }}</p>
            <p class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
            <div class="doc-avail">
              <span class="preview-dot" style="width: 6px; height: 6px"></span>
              <span id="v-avail">Available now</span>
            </div>
            <div class="tags" id="v-tags">
              @foreach ( explode(',', $heroContent->highlighted_doctor[0]['expertise']) as $expertise )
                <span class="tag">{{ $expertise }}</span>
              @endforeach
            </div>
            <div class="matched-badge" style="margin-top: 8px">
              <svg
                style="width: 14px; height: 14px; color: #e9a800"
                viewBox="0 0 16 16"
                fill="currentColor"
              >
                <path
                  d="M8 1l1.545 4.752H15L10.727 8.82l1.545 4.75L8 10.5l-4.273 3.07 1.546-4.75L1 5.752h5.455z"
                />
              </svg>
              <span
                >Matched in 48hrs &mdash;
                <span id="v-match-note">Fast therapist match</span></span
              >
            </div>
          </div>
        </div>
      </div>
    @endforeach
  @else
    <p style="margin-top: 1rem; color: var(--color-text-secondary)">No content found. Please add hero section content.</p>
  @endif
</div>

{{-- modal --}}
<div class="modal" id="overlay" onclick="handleOverlayClick(event)">
  @if(isset($heroContents) && Count($heroContents) > 0)
  <form action="{{ route('hero_section.update', $heroContents[0]->id) }}" method="POST">
  @csrf
  <div class="modal-content" id="modal-content">
    <div class="modal-header">
      <p class="modal-title">Edit hero section</p>
      <button type="button" class="modal-close" onclick="closeModal()">&#x2715;</button>
    </div>
      @foreach ( $heroContents as $heroContent)
        <div class="modal-body">
          <div class="modal-section"> 
            <p class="modal-section-title">Hero text</p>
            <div class="field">
              <label>Eyebrow text</label>
              <input
                type="text"
                id="edit-eyebrow"
                placeholder="Short intro line above heading"
                name="hero_eyebrow"
                value="{{ $heroContent->hero_eyebrow }}"
              />
            </div>
            <div class="field">
              <label>Heading</label>
              <textarea
                id="edit-heading"
                rows="2"
                placeholder="Main hero heading"
                name="hero_heading"
              >{{ $heroContent->hero_heading }}</textarea>
            </div>
          </div>
          <div class="modal-section">
            <p class="modal-section-title">Featured doctor</p>
            <div class="doctor-edit-block">
              <p class="doctor-edit-label">Doctor details</p>
              <div class="field-row">
                <div class="field">
                  <label>Full name</label>
                  <input
                    type="text"
                    id="edit-doc-name"
                    placeholder="Dr. Jane Smith"
                    name="highlighted_doctor[0][name]"
                    value="{{ $heroContent->highlighted_doctor[0]['name'] }}"
                  />
                </div>
                <div class="field">
                  <label>Position / title</label>
                  <input type="text" id="edit-doc-pos" placeholder="Cardiologist" name="highlighted_doctor[0][position]" value="{{ $heroContent->highlighted_doctor[0]['position'] }}" />
                </div>
              </div>
              <div class="field">
                <label>Expertise / specialisation</label>
                <textarea
                  rows="4"
                  type="text"
                  id="edit-doc-expertise"
                  placeholder="Heart failure, Preventive cardiology"
                  name="highlighted_doctor[0][expertise]"
                >{{ $heroContent->highlighted_doctor[0]['expertise'] }}</textarea>
              </div>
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