@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Resource Quick Link" />

  <x-admin.quicklink-table-view :values="$resourceQuickLink" canAdd="add_blog" canEdit="edit_blog" canDelete="delete_blog"
    edit_route="services_blog.edit" delete_route="services_blog.delete" />
@endsection
