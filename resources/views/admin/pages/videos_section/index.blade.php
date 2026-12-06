@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Videos" />
  @component('components.admin.data-table', [
      'values' => $videos,
      'canAdd' => 'add_video',
      'canDelete' => 'delete_video',
      'add_route' => 'video.create',
      'view_route' => 'video.show',
      'delete_route' => 'video.delete',
      'hidden_fields' => ['id', 'created_at', 'updated_at'],
  ])
  @endcomponent
@endsection
