@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Services Blog" />

    @isset($service)
        <x-admin.card title="Edit Blog">
            <form action="{{ route('services_blog.update', $service->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <x-admin.input name="title" label="Title" :oldvalue="$service->title" placeholder="Enter Title" />
                <x-admin.image-view :imageurl="$service->thumbnail" title="Existing Thumbnail" />
                <x-admin.input type="file" name="thumbnail" label="Choose Thumbnail" />
                <x-admin.input-textarea :ckeditor="true" name="description" label="Content" :oldvalue="$service->description" />
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </x-admin.card>
    @else
        <x-admin.card title="Add Service Blog">

            <form action="{{ route('services_blog.store') }}" class="form-sample mt-4" method="POST" enctype="multipart/form-data">
                @csrf
                <x-admin.input name="title" label="Title" placeholder="Enter Title" />
                <x-admin.input type="file" name="thumbnail" label="Choose Image" />
                <x-admin.input-textarea :ckeditor="true" name="description" label="Description" />

                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </x-admin.card>
    @endisset
@endsection
