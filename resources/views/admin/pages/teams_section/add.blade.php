@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Team Member" />

    @isset($team)
        <x-admin.card title="Edit Team Member">
            <form action="{{ route('team.update', $team->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <x-admin.input name="name" label="Name" :oldvalue="$team->name" placeholder="Enter Name" />
                <x-admin.input-select name="department_id" label="Select Department" :values="$departments" :oldvalue="$team->department_id" />
                <x-admin.image-view :imageurl="$team->image" title="Existing Image" />
                <x-admin.input type="file" name="image" label="Choose Profile Image" />
                <x-admin.input name="email" label="Email" :oldvalue="$team->email" placeholder="Enter Email" />
                <x-admin.input name="phone" label="Phone" :oldvalue="$team->phone" placeholder="Enter Phone" />
                <x-admin.input name="position" label="Position" :oldvalue="$team->position" placeholder="Enter Position" />
                <x-admin.simple-textarea name="expertise" label="Expertise" :oldvalue="$team->expertise" placeholder="Enter Expertise" />

                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </x-admin.card>
    @else
        <x-admin.card title="Add Team Member">

            <form action="{{ route('team.store') }}" class="form-sample mt-4" method="POST" enctype="multipart/form-data">
                @csrf
                <x-admin.input name="name" label="Name" placeholder="Enter Name" />
                <x-admin.input-select name="department_id" label="Select Department" :values="$departments" :oldvalue="old('department_id')" />
                <x-admin.input type="file" name="image" label="Choose Profile Image" />
                <x-admin.input name="email" label="Email" placeholder="Enter Email" />
                <x-admin.input name="phone" label="Phone" placeholder="Enter Phone" />
                <x-admin.input name="position" label="Position" placeholder="Enter Position" />
                <x-admin.simple-textarea name="expertise" label="Expertise" placeholder="Enter Expertise" />
                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </x-admin.card>
    @endisset
@endsection
