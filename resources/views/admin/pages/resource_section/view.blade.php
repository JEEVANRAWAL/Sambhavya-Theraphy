@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Resource" />

    <x-admin.table-view :values="$resource" canAdd="add_resource" canEdit="edit_resource" canDelete="delete_resource" edit_route="services_resource.edit"
        delete_route="services_resource.delete" />
@endsection
