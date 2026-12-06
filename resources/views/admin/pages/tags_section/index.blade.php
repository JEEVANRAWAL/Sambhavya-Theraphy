@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Tags" />
    @component('components.admin.data-table', [
        'values' => $tags,
        'canAdd' => 'add_tag',
        'canEdit' => 'edit_tag',
        'canDelete' => 'delete_tag',
        'add_route' => 'tag.add',
        'view_route' => 'tag.show',
        'edit_route' => 'tag.edit',
        'delete_route' => 'tag.delete',
        'hidden_fields' => [
            'id',
            'created_at',
            'updated_at',
        ]
    ])
    @endcomponent
@endsection
