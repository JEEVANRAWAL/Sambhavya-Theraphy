@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Gallery" />
  @component('components.admin.data-table', [
      'values' => $galleries,
      'canAdd' => 'add_gallery',
      'canDelete' => 'delete_gallery',
      'add_route' => 'gallery.create',
      'view_route' => 'gallery.show',
      'delete_route' => 'gallery.delete',
      'hidden_fields' => ['id', 'created_at', 'updated_at'],
      'columns' => [
          'album_id' => 'album',
      ],
      'custom_render' => [
          'image' => function ($value, $row) {
              return view('components.image-render', ['path' => $value]);
          },
          'album_id' => function ($value, $row) {
              return $row->album?->name;
          },
      ],
  ])
  @endcomponent
@endsection
