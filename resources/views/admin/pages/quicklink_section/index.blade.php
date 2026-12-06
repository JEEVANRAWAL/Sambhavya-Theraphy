@extends('admin.layout.admin-layout')
@push('css')
  <style>
    .form-switch {
      padding: none !important;
    }
  </style>
@endpush
@section('body')
  <x-admin.page-header title="Quick Links" />
  @component('components.admin.data-table', [
      'values' => $quicklinks,
      'canAdd' => 'add_quicklink',
      'canEdit' => 'edit_quicklink',
      'canDelete' => 'delete_quicklink',
      'add_route' => 'quick-links.create',
      'view_route' => 'quick-links.show',
      'edit_route' => 'quick-links.edit',
      'delete_route' => 'quick-links.delete',
      'hidden_fields' => ['id', 'url', 'created_at', 'updated_at'],
      'custom_render' => [
          'highlighted' => function ($value, $row) {
              return view('components.admin.highlight-toggle', [
                  'route' => route('quick-links.change-highlight', $row->id),
                  'data' => $row,
              ]);
          },
      ],
  ])
  @endcomponent

  <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <form id="submitform" action="" method="get">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Update Highlighted Link</h5>
            <button type="button" onclick="document.location.reload()" class="close" data-dismiss="modal"
              aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            Are you sure you want to update highlighted link?
            <div class="modal-footer">
              <button type="button" onclick="document.location.reload()" class="btn btn-secondary"
                data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
          </div>
      </form>
    </div>
  </div>
@endsection
@push('js')
  <script>
    function openModal(route) {
      document.getElementById('submitform').action = route;
    }
  </script>
@endpush
