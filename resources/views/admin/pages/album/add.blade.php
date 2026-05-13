@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Album" />

  @isset($album)
    <x-admin.card title="Edit Album">
      <form action="{{ route('album.update', $album->id) }}" method="post">
        @csrf
        <x-admin.input name="name" label="Name" :oldvalue="$album->name" placeholder="Enter Album Name" />
        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </x-admin.card>
  @else
    <x-admin.card title="Add Album">
      <form action="{{ route('album.store') }}" method="post">
        @csrf
        <x-admin.input name="name" label="Name" placeholder="Enter Album Name" />
        <button type="submit" class="btn btn-primary">Add</button>
      </form>
    </x-admin.card>
  @endisset
@endsection
