@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Departments" />
    @component('components.admin.data-table', [
        'values' => $departments,
        'canAdd' => 'add_department',
        'canEdit' => 'edit_department',
        'canDelete' => 'delete_department',
        'add_route' => 'department.create',
        'view_route' => 'department.show',
        'edit_route' => 'department.edit',
        'delete_route' => 'department.delete',
        'hidden_fields' => [
            'id',
            'created_at',
            'updated_at',
        ]
    ])
    @endcomponent
@endsection
