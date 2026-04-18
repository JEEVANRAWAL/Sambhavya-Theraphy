@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Report" />

    <x-admin.table-view :values="$report" canAdd="add_report" canEdit="edit_report" canDelete="delete_report" edit_route="report.edit"
        delete_route="report.delete" />
@endsection
