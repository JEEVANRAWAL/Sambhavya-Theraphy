@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Blogs" />

    <x-admin.table-view :values="$service" :htmlFields="['description']" canEdit="edit_services_blog" canDelete="delete_services_blog" edit_route="services_blog.edit" delete_route="services_blog.delete" />
@endsection
