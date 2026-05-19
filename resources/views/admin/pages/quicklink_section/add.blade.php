@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Quick Link" />

  @isset($quicklink)
    <x-admin.card title="Edit Quick Link">
      <form action="{{ route('quick-links.update', $quicklink->id) }}" method="post">
        @csrf
        <x-admin.input name="title" label="Link Title" :oldvalue="$quicklink->title" placeholder="Enter Link Title" />
        <x-admin.input name="url" label="URL" :oldvalue="$quicklink->url" placeholder="Enter URL" />
        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </x-admin.card>
  @else
    <x-admin.card title="Add Quick Link">
      <form action="{{ route('quick-links.store') }}" method="post">
        @csrf
        <x-admin.input name="title" label="Link Title" placeholder="Enter Link Title" />
        <x-admin.input name="url" label="URL" placeholder="Enter URL" />
        <button type="submit" class="btn btn-primary">Add</button>
      </form>
    </x-admin.card>
  @endisset
@endsection
