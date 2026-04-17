@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Publication" />

    @isset($publication)
        <x-admin.card title="Edit Publication">
            <form action="{{ route('publication.update', $publication->id) }}" method="post" >
                @csrf
                <x-admin.input name="name" label="Name" :oldvalue="$publication->name" placeholder="Enter Publication Name" />
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </x-admin.card>
    @else
        <x-admin.card title="Add Publication">
            <form action="{{ route('publication.store') }}" method="post" >
                @csrf
                <x-admin.input name="name" label="Name" placeholder="Enter Publication Name" />
                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </x-admin.card>
    @endisset
@endsection
