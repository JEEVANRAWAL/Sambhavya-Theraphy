@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Services Blog" />
    @component('components.admin.data-table', [
        'values' => $serviceBlogs,
        'canAdd' => 'add_services_blog',
        'canEdit' => 'edit_services_blog',
        'canDelete' => 'delete_services_blog',
        'add_route' => 'services_blog.add',
        'view_route' => 'services_blog.show',
        'edit_route' => 'services_blog.edit',
        'delete_route' => 'services_blog.delete',
        'hidden_fields' => [
            'id',
            'description',
            'created_at',
            'updated_at',
        ],
        'custom_render' => [
            'thumbnail' => function ($value, $row) {
                return view('components.image-render', ['path' => $value]);
            },
        ],
    ])
    @endcomponent
@endsection
