@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Resource Categories" />
    @component('components.admin.data-table', [
        'values' => $resourceCategories,
        'add_route' => 'resource-category.create',
        'view_route' => 'resource-category.show',
        'edit_route' => 'resource-category.edit',
        'delete_route' => 'resource-category.delete',
        'hidden_fields' => [
            'id',
            'created_at',
            'updated_at',
        ]
    ])
    @endcomponent
@endsection
