@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Videos" />

  <x-admin.card title="Add Video">

    <form action="{{ route('video.store') }}" class="form-sample mt-4" method="POST">
      @csrf
      <x-admin.input type="text" name="title" label="Video Title" />
      <x-admin.input type="url" name="url" label="Paste Video Url" />

      <button type="submit" class="btn btn-primary">Add</button>
    </form>
  </x-admin.card>
@endsection
