@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Teams" />
  @component('components.admin.data-table', [
      'values' => $teams,
      'canAdd' => 'add_team',
      'canEdit' => 'edit_team',
      'canDelete' => 'delete_team',
      'add_route' => 'team.create',
      'view_route' => 'team.show',
      'edit_route' => 'team.edit',
      'delete_route' => 'team.delete',
      'hidden_fields' => [
          'id',
          'nmc_no',
          'qualifications',
          'expertise',
          'position',
          'description',
          'facebook',
          'linkedIn',
          'twitter',
          'instagram',
          'created_at',
          'updated_at',
      ],
      'columns' => [
          'department_id' => 'Department',
      ],
      'custom_render' => [
          'image' => function ($value, $row) {
              return view('components.image-render', ['path' => $value]);
          },
          'department_id' => function ($value, $row) {
              return $row->department?->name;
          },
      ],
  ])
  @endcomponent
@endsection
