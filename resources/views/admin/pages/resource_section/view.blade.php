@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Resource" />

    <x-admin.table-view :values="$resource" :htmlFields="['description']" canEdit="edit_resource" canDelete="delete_resource" edit_route="resource.edit" delete_route="resource.delete" />
@endsection
