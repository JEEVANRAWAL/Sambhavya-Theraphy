@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Resource Category" />

    <x-admin.table-view :values="$resource_category" canEdit="edit_resource_category" canDelete="delete_resource_category" edit_route="resource-category.edit" delete_route="resource-category.delete" />
@endsection
