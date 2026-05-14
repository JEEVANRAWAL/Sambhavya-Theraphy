@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Videos" />

  <x-admin.table-view :values="$video" canAdd="add_video" canEdit="edit_video" canDelete="delete_video"
    edit_route="video.edit" delete_route="video.delete" />
@endsection
