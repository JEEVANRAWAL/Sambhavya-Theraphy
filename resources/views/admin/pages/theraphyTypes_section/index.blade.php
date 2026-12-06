@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Theraphy Types" />
  @component('components.admin.data-table', [
      'values' => $theraphyTypes,
      'canAdd' => 'add_theraphy_type',
      'canEdit' => 'edit_theraphy_type',
      'canDelete' => 'delete_theraphy_type',
      'add_route' => 'theraphy-type.create',
      'view_route' => 'theraphy-type.show',
      'edit_route' => 'theraphy-type.edit',
      'delete_route' => 'theraphy-type.delete',
      'hidden_fields' => ['id', 'created_at', 'updated_at'],
      'custom_render' => [
          'status' => function ($value, $row) {
              return view('components.admin.publish', [
                  'route' => route('theraphy-type.change-status', $row->id),
                  'data' => $row,
              ]);
          },
      ],
  ])
  @endcomponent
@endsection
