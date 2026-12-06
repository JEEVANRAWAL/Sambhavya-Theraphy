@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Resource Quick Link" />

  <x-admin.quicklink-table-view :values="$resourceQuickLink" canEdit="edit_resource_quicklink" canDelete="delete_resource_quicklink" edit_route="resource-quick-links.edit" delete_route="resource-quick-links.delete" />
@endsection
