@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Resource Categories" />
    @component('components.admin.data-table', [
        'values' => $resourceCategories,
        'canAdd' => 'add_resource_category',
        'canEdit' => 'edit_resource_category',
        'canDelete' => 'delete_resource_category',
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
