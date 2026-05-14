@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Gallery" />

  <x-admin.card title="Add Image">

    <form action="{{ route('gallery.store') }}" class="form-sample mt-4" method="POST" enctype="multipart/form-data">
      @csrf
      <x-admin.input-select name="album_id" label="Select Album" :values="$albums" :oldvalue="old('album_id')" />
      <x-admin.input type="file" name="image" label="Choose Image" />

      <button type="submit" class="btn btn-primary">Add</button>
    </form>
  </x-admin.card>
@endsection
