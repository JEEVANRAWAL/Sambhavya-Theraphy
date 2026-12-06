@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Album" />

  <x-admin.table-view :values="$album" canEdit="edit_album" canDelete="delete_album" edit_route="album.edit" delete_route="album.delete" />
@endsection
