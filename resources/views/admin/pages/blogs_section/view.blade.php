@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Blog" />

    <x-admin.table-view :values="$blog" :htmlFields="['description']" canEdit="edit_blog" canDelete="delete_blog" edit_route="blog.edit" delete_route="blog.delete" />
@endsection
