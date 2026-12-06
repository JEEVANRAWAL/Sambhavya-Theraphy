@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Albums" />
  @component('components.admin.data-table', [
      'values' => $albums,
      'canAdd' => 'add_album',
      'canEdit' => 'edit_album',
      'canDelete' => 'delete_album',
      'add_route' => 'album.create',
      'view_route' => 'album.show',
      'edit_route' => 'album.edit',
      'delete_route' => 'album.delete',
      'hidden_fields' => ['id', 'created_at', 'updated_at'],
  ])
  @endcomponent
@endsection
