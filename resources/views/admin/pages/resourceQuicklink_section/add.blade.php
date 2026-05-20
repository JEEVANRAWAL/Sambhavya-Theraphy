@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Resource Quick Link" />

  @isset($resourceQuickLink)
    <x-admin.card title="Edit Resource Quick Link">
      <form action="{{ route('resource-quick-links.update', $resourceQuickLink->id) }}" method="post">
        @csrf
        <x-admin.input name="title" label="Link Title" :oldvalue="$resourceQuickLink->title" placeholder="Enter Link Title" />
        <x-admin.input name="url" label="URL" :oldvalue="$resourceQuickLink->url" placeholder="Enter URL" />
        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </x-admin.card>
  @else
    <x-admin.card title="Add Resource Quick Link">
      <form action="{{ route('resource-quick-links.store') }}" method="post">
        @csrf
        <x-admin.input name="title" label="Link Title" placeholder="Enter Link Title" />
        <x-admin.input name="url" label="URL" placeholder="Enter URL" />
        <button type="submit" class="btn btn-primary">Add</button>
      </form>
    </x-admin.card>
  @endisset
@endsection
