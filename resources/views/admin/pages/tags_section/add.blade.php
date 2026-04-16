@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Tag" />

    @isset($tag)
        <x-admin.card title="Edit Tag">
            <form action="{{ route('tag.update', $tag->id) }}" method="post" >
                @csrf
                <x-admin.input name="name" label="Name" :oldvalue="$tag->name" placeholder="Enter Tag Name" />
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </x-admin.card>
    @else
        <x-admin.card title="Add Tag">
            <form action="{{ route('tag.store') }}" method="post" >
                @csrf
                <x-admin.input name="name" label="Name" placeholder="Enter Tag Name" />
                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </x-admin.card>
    @endisset
@endsection
