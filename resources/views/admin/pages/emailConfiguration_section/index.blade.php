@extends('admin.layout.admin-layout')
@push('css')
  <link rel="stylesheet" href="{{ asset('admin/css/banner_section.css') }}">
@endpush
@section('body')
  <div class="page">

    <div class="page-header">
      <div>
        <p class="page-title">Email Configuration</p>
        <p class="page-subtitle">Manage your email configurations</p>
      </div>
      <span class="badge"><span class="badge-dot"></span>Live</span>
    </div>

    <p class="section-label">Current Configuration</p>

    @if (isset($configurations) && Count($configurations) > 0)
      @foreach ($configurations as $configuration)
        <div class="card">
          <div class="content-row">
            <div style="flex: 1">
              <p class="content-label">Username</p>
              <div style="margin-top: 4px">
                <span class="content-value heading">{{ $configuration->username }}</span>
              </div>
            </div>
            @can('edit_email_configuration')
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
            <p class="content-label">App Password</p>
            <p class="content-value" id="view-heading">
              {{ filled($configuration->getRawOriginal('password')) ? '••••••••' : 'Not set' }}
            </p>
          </div>
          <div
            style="
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 0.5px solid var(--color-border-tertiary);
          ">
            <p class="content-label">Email</p>
            <p class="content-value" id="view-heading">
              {{ $configuration->email }}
            </p>
          </div>
        </div>
      @endforeach
    @else
      <p style="margin-top: 1rem; color: var(--color-text-secondary)">No content found. Please add email configuration
      </p>
    @endif
  </div>

  {{-- modal --}}
  <div class="modal" id="overlay" onclick="handleOverlayClick(event)">
    @if (isset($configurations) && Count($configurations) > 0)
      <form action="{{ route('email-configuration.update', $configurations[0]->id) }}" method="POST">
        @csrf
        <div class="modal-content" id="modal-content">
          <div class="modal-header">
            <p class="modal-title">Edit Email Configuration</p>
            <button type="button" class="modal-close" onclick="closeModal()">&#x2715;</button>
          </div>
          @foreach ($configurations as $configuration)
            <div class="modal-body">
              <div class="modal-section">
                <p class="modal-section-title">Email Configuration</p>
                <div class="field">
                  <label>Username</label>
                  <input type="text" id="edit-username" placeholder="e.g. clinic@gmail.com" name="username"
                    value="{{ old('username', $configuration->username) }}" required />
                </div>
                <div class="field">
                  <label>App Password</label>
                  <input type="password" id="edit-password" placeholder="Leave blank to keep the current password"
                    name="password" autocomplete="new-password" />
                </div>
                <div class="field">
                  <label>Email</label>
                  <input type="email" id="edit-email" placeholder="e.g. clinic@gmail.com" name="email"
                    value="{{ old('email', $configuration->email) }}" required />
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
      <p style="margin-top: 1rem; color: var(--color-text-secondary)">No Data found.</p>
    @endif
  </div>

@endsection

@push('js')
  <script src="{{ asset('admin/js/modal_handler.js') }}"></script>
@endpush
