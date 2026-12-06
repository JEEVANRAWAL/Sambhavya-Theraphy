@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Reports" />
    @component('components.admin.data-table', [
        'values' => $reports,
        'canAdd' => 'add_report',
        'canEdit' => 'edit_report',
        'canDelete' => 'delete_report',
        'add_route' => 'report.add',
        'view_route' => 'report.show',
        'edit_route' => 'report.edit',
        'delete_route' => 'report.delete',
        'hidden_fields' => [
            'id',
            'description',
            'file',
            'created_at',
            'updated_at',
        ],
        'columns' => [
            'publication_id' => 'publication',
        ],
        'custom_render' => [
            'thumbnail' => function ($value, $row) {
                return view('components.image-render', ['path' => $value]);
            },
            'publication_id' => function ($value, $row) {
                return $row->publication?->name;
            },
        ],
    ])
    @endcomponent
@endsection
