@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Gallery" />

  <x-admin.table-view :values="$gallery" canDelete="delete_gallery" delete_route="gallery.delete" />
@endsection
