@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Resource Category" />

    <x-admin.table-view :values="$resource_category" canAdd="add_blog" canEdit="edit_blog" canDelete="delete_blog" edit_route="services_blog.edit"
        delete_route="services_blog.delete" />
@endsection
