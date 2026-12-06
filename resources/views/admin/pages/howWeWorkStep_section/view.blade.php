@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="How We Work Steps" />

    <x-admin.table-view :values="$howWeWork_step" canEdit="edit_how_we_work_step" canDelete="delete_how_we_work_step" edit_route="how_we_work_step.edit" delete_route="how_we_work_step.delete" />
@endsection
