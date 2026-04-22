@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Department" />

    @isset($department)
        <x-admin.card title="Edit Department">
            <form action="{{ route('department.update', $department->id) }}" method="post" >
                @csrf
                <x-admin.input name="name" label="Name" :oldvalue="$department->name" placeholder="Enter Department Name" />
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </x-admin.card>
    @else
        <x-admin.card title="Add Department">
            <form action="{{ route('department.store') }}" method="post" >
                @csrf
                <x-admin.input name="name" label="Name" placeholder="Enter Department Name" />
                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </x-admin.card>
    @endisset
@endsection
