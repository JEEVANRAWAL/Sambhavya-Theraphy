@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Tag" />

    <x-admin.table-view :values="$tag" canEdit="edit_tag" canDelete="delete_tag" edit_route="tag.edit" delete_route="tag.delete" />
@endsection
