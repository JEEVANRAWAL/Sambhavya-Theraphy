@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Resource Quick Links" />
  @component('components.admin.data-table', [
      'values' => $resourceQuickLinks,
      'canAdd' => 'add_resource_quicklink',
      'canEdit' => 'edit_resource_quicklink',
      'canDelete' => 'delete_resource_quicklink',
      'add_route' => 'resource-quick-links.create',
      'view_route' => 'resource-quick-links.show',
      'edit_route' => 'resource-quick-links.edit',
      'delete_route' => 'resource-quick-links.delete',
      'hidden_fields' => ['id', 'created_at', 'updated_at'],
  ])
  @endcomponent
@endsection
