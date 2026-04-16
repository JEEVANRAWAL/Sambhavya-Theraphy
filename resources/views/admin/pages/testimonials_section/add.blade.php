@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Testimonial" />

    @isset($testimonial)
        <x-admin.card title="Edit Blog">
            <form action="{{ route('testimonial.update', $testimonial->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <x-admin.image-view :imageurl="$testimonial->image" title="Existing Profile Image" />
                <x-admin.input type="file" name="image" label="Choose Profile Image" />
                <x-admin.input name="name" label="Name" :oldvalue="$testimonial->name" placeholder="Enter Name" />
                <x-admin.input name="designation" label="Designation" :oldvalue="$testimonial->designation" placeholder="Enter Designation" />
                <x-admin.input name="organization" label="Company" :oldvalue="$testimonial->organization" placeholder="Enter Organization" />
                <x-admin.simple-textarea name="description" label="Description" :oldvalue="$testimonial->description" />
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </x-admin.card>
    @else
        <x-admin.card title="Add Testimonial">

            <form action="{{ route('testimonial.store') }}" class="form-sample mt-4" method="POST" enctype="multipart/form-data">
                @csrf
                <x-admin.input type="file" name="image" label="Choose Profile Image" />
                <x-admin.input name="name" label="Name" placeholder="Enter Name" />
                <x-admin.input name="designation" label="Designation" placeholder="Enter Designation" />
                <x-admin.input name="organization" label="Company" placeholder="Enter Organization" />
                <x-admin.simple-textarea name="description" label="Description" />

                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </x-admin.card>
    @endisset
@endsection
