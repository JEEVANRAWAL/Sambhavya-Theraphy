@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Homepage Section Info" />

  <x-admin.table-view :values="$homepageSectionInfo" :hideEmpty="true" canEdit="edit_homepage_section_info" canDelete="delete_homepage_section_info" edit_route="homepage-section-info.edit" delete_route="homepage-section-info.delete" />
@endsection
