@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Theraphy Type" />

  @isset($theraphy_type)
    <x-admin.card title="Edit Tag">
      <form action="{{ route('theraphy-type.update', $theraphy_type->id) }}" method="post">
        @csrf
        <x-admin.input name="name" label="Name" :oldvalue="$theraphy_type->name" placeholder="Enter Tag Name" />
        <x-admin.input name="label" label="Label" :oldvalue="$theraphy_type->label" placeholder="Enter Label" />
        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </x-admin.card>
  @else
    <x-admin.card title="Add Theraphy Type">
      <form action="{{ route('theraphy-type.store') }}" method="post">
        @csrf
        <x-admin.input name="name" label="Name" placeholder="Enter Tag Name" />
        <x-admin.input name="label" label="Label" placeholder="Enter Label" />
        <button type="submit" class="btn btn-primary">Add</button>
      </form>
    </x-admin.card>
  @endisset
@endsection
