@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Album" />

  <x-admin.table-view :values="$album" canAdd="add_blog" canEdit="edit_blog" canDelete="delete_blog"
    edit_route="services_blog.edit" delete_route="services_blog.delete" />
@endsection
