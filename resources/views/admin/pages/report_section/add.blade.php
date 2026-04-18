@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Report" />

    @isset($report)
        <x-admin.card title="Edit Report">
            <form action="{{ route('report.update', $report->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                <x-admin.input name="title" label="Title" :oldvalue="$report->title" placeholder="Enter Title" />
                <x-admin.input-select name="publication_id" label="Select Publication" :values="$publications" :oldvalue="$report->publication_id" />
                <x-admin.image-view :imageurl="$report->thumbnail" title="Existing Thumbnail" />
                <x-admin.input type="file" name="thumbnail" label="Choose Thumbnail" />
                <x-admin.pdf-view :pdfurl="$report->file" title="Existing Report File" />
                <x-admin.input type="file" name="file" label="Choose Report File" />
                <x-admin.input-textarea :ckeditor="true" name="description" label="Content" :oldvalue="$report->description" />
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </x-admin.card>
    @else
        <x-admin.card title="Add Report">

            <form action="{{ route('report.store') }}" class="form-sample mt-4" method="POST" enctype="multipart/form-data">
                @csrf
                <x-admin.input name="title" label="Title" placeholder="Enter Title" />
                <x-admin.input-select name="publication_id" label="Select Publication" :values="$publications" :oldvalue="old('publication_id')" />
                <x-admin.input type="file" name="thumbnail" label="Choose Thumbnail" />
                <x-admin.input type="file" name="file" label="Choose Report File" />
                <x-admin.input-textarea :ckeditor="true" name="description" label="Description" />

                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </x-admin.card>
    @endisset
@endsection
