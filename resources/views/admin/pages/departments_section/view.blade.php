@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Department" />

    <x-admin.table-view :values="$department" canAdd="add_blog" canEdit="edit_blog" canDelete="delete_blog" edit_route="services_blog.edit"
        delete_route="services_blog.delete" />
@endsection
