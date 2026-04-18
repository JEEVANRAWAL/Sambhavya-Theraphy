@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Resource Category" />

    @isset($resource_category)
        <x-admin.card title="Edit Resource Category">
            <form action="{{ route('resource-category.update', $resource_category->id) }}" method="post" >
                @csrf
                <x-admin.input name="name" label="Name" :oldvalue="$resource_category->name" placeholder="Enter Resource Category Name" />
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </x-admin.card>
    @else
        <x-admin.card title="Add Resource Category">
            <form action="{{ route('resource-category.store') }}" method="post" >
                @csrf
                <x-admin.input name="name" label="Name" placeholder="Enter Resource Category Name" />
                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </x-admin.card>
    @endisset
@endsection
