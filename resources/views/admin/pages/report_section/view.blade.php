@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Report" />

    <x-admin.table-view :values="$report" :htmlFields="['description']" canEdit="edit_report" canDelete="delete_report" edit_route="report.edit" delete_route="report.delete" />
@endsection
