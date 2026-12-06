@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Blogs" />
    @component('components.admin.data-table', [
        'values' => $blogs,
        'canAdd' => 'add_blog',
        'canEdit' => 'edit_blog',
        'canDelete' => 'delete_blog',
        'add_route' => 'blog.add',
        'view_route' => 'blog.show',
        'edit_route' => 'blog.edit',
        'delete_route' => 'blog.delete',
        'hidden_fields' => [
            'id',
            'description',
            'created_at',
            'updated_at',
        ],
        'columns' => [
            'tag_id' => 'Tag',
        ],
        'custom_render' => [
            'thumbnail' => function ($value, $row) {
                return view('components.image-render', ['path' => $value]);
            },
            'tag_id' => function ($value, $row) {
                return $row->tag?->name;
            },
        ],
    ])
    @endcomponent
@endsection
