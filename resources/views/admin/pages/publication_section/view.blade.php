@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Publication" />

    <x-admin.table-view :values="$publication" canEdit="edit_publication" canDelete="delete_publication" edit_route="publication.edit" delete_route="publication.delete" />
@endsection
