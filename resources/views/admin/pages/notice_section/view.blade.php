@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Notice" />

  <x-admin.table-view :values="$notice" :htmlFields="['text']" canEdit="edit_notice" canDelete="delete_notice" edit_route="notice.edit" delete_route="notice.delete" />
@endsection
