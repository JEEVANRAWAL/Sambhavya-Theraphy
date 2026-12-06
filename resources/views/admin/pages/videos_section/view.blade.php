@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Videos" />

  <x-admin.table-view :values="$video" canDelete="delete_video" delete_route="video.delete" />
@endsection
