@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Publications" />
    @component('components.admin.data-table', [
        'values' => $publications,
        'canAdd' => 'add_publication',
        'canEdit' => 'edit_publication',
        'canDelete' => 'delete_publication',
        'add_route' => 'publication.add',
        'view_route' => 'publication.show',
        'edit_route' => 'publication.edit',
        'delete_route' => 'publication.delete',
        'hidden_fields' => [
            'id',
            'created_at',
            'updated_at',
        ]
    ])
    @endcomponent
@endsection
