@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="How We Work Steps" />
    @component('components.admin.data-table', [
        'values' => $howWeWorkSteps,
        'add_route' => 'how_we_work_step.add',
        'view_route' => 'how_we_work_step.show',
        'edit_route' => 'how_we_work_step.edit',
        'delete_route' => 'how_we_work_step.delete',
        'hidden_fields' => [
            'id',
            'created_at',
            'updated_at',
        ],
    ])
    @endcomponent
@endsection
