@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Blog" />

    @isset($blog)
        <x-admin.card title="Edit Blog">
            <form action="{{ route('blog.update', $blog->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <x-admin.input name="title" label="Title" :oldvalue="$blog->title" placeholder="Enter Title" />
                <x-admin.input-select name="tag_id" label="Select Tag" :values="$tags" :oldvalue="$blog->tag_id" />
                <x-admin.image-view :imageurl="$blog->thumbnail" title="Existing Thumbnail" />
                <x-admin.input type="file" name="thumbnail" label="Choose Thumbnail" />
                <x-admin.input-textarea :ckeditor="true" name="description" label="Content" :oldvalue="$blog->description" />
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </x-admin.card>
    @else
        <x-admin.card title="Add Blog">

            <form action="{{ route('blog.store') }}" class="form-sample mt-4" method="POST" enctype="multipart/form-data">
                @csrf
                <x-admin.input name="title" label="Title" placeholder="Enter Title" />
                <x-admin.input-select name="tag_id" label="Select Tag" :values="$tags" />
                <x-admin.input type="file" name="thumbnail" label="Choose Image" />
                <x-admin.input-textarea :ckeditor="true" name="description" label="Description" />

                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </x-admin.card>
    @endisset
@endsection
