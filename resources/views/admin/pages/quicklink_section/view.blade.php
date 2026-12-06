@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Quick Link" />

  <x-admin.quicklink-table-view :values="$quicklink" canEdit="edit_quicklink" canDelete="delete_quicklink" edit_route="quick-links.edit" delete_route="quick-links.delete" />
@endsection
