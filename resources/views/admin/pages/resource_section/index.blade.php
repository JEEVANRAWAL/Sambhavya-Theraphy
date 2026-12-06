@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Resources" />
    @component('components.admin.data-table', [
        'values' => $resources,
        'canAdd' => 'add_resource',
        'canEdit' => 'edit_resource',
        'canDelete' => 'delete_resource',
        'add_route' => 'resource.create',
        'view_route' => 'resource.show',
        'edit_route' => 'resource.edit',
        'delete_route' => 'resource.delete',
        'hidden_fields' => [
            'id',
            'description',
            'extra',
            'slug',
            'created_at',
            'updated_at',
        ],
        'columns' => [
            'resource__category_id' => 'Category',
        ],
        'custom_render' => [
            'thumbnail' => function ($value, $row) {
                return view('components.image-render', ['path' => $value]);
            },
            'resource__category_id' => function ($value, $row) {
                return $row->category?->name;
            },
        ],
    ])
    @endcomponent
@endsection
