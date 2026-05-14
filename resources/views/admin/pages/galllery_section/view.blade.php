@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Gallery" />

  <x-admin.table-view :values="$gallery" canAdd="add_gallery" canEdit="edit_gallery" canDelete="delete_gallery"
    edit_route="gallery.edit" delete_route="gallery.delete" />
@endsection
