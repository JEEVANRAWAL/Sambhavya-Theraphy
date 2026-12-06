@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Homepage Section Info" />
  @component('components.admin.data-table', [
      'values' => $sectionInfos,
      'canAdd' => 'add_homepage_section_info',
      'canEdit' => 'edit_homepage_section_info',
      'canDelete' => 'delete_homepage_section_info',
      'add_route' => 'homepage-section-info.create',
      'view_route' => 'homepage-section-info.show',
      'edit_route' => 'homepage-section-info.edit',
      'delete_route' => 'homepage-section-info.delete',
      'hidden_fields' => ['id', 'sub_title', 'button_text', 'description', 'created_at', 'updated_at'],
  ])
  @endcomponent
@endsection
