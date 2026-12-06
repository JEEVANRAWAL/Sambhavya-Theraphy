@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Notices" />
  @component('components.admin.data-table', [
      'values' => $notices,
      'canAdd' => 'add_notice',
      'canEdit' => 'edit_notice',
      'canDelete' => 'delete_notice',
      'add_route' => 'notice.create',
      'view_route' => 'notice.show',
      'edit_route' => 'notice.edit',
      'delete_route' => 'notice.delete',
      'hidden_fields' => ['id', 'extra', 'image', 'created_at', 'updated_at'],
      'custom_render' => [
          'status' => function ($value, $row) {
              return view('components.admin.publish', [
                  'route' => route('notice.change-status', $row->id),
                  'data' => $row,
              ]);
          },
      ],
  ])
  @endcomponent
@endsection
