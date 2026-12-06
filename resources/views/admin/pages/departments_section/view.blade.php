@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Department" />

    <x-admin.table-view :values="$department" canEdit="edit_department" canDelete="delete_department" edit_route="department.edit" delete_route="department.delete" />
@endsection
