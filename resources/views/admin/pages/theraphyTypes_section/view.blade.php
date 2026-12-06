@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Theraphy Type" />

  <x-admin.table-view :values="$theraphy_type" canEdit="edit_theraphy_type" canDelete="delete_theraphy_type" edit_route="theraphy-type.edit" delete_route="theraphy-type.delete" />
@endsection
