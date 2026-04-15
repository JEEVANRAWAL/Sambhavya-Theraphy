@extends('admin.layout.admin-layout')

@section('body')
    <x-admin.page-header title="How We Work Steps" />

    @isset($howWeWork_step)
        <x-admin.card title="Edit How We Work Step">
            <form action="{{ route('how_we_work_step.update', $howWeWork_step->id) }}" method="post">
                @csrf
                <x-admin.input name="step_title" label="Title" :oldvalue="$howWeWork_step->step_title" placeholder="Enter Title" />
                <x-admin.simple-textarea name="step_description" label="Description" :oldvalue="$howWeWork_step->step_description" />
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </x-admin.card>
    @else
        <x-admin.card title="Add How We Work Step">

            <form action="{{ route('how_we_work_step.store') }}" class="form-sample mt-4" method="POST">
                @csrf
                <x-admin.input name="step_title" label="Title" placeholder="Enter Title" />
                <x-admin.simple-textarea name="step_description" label="Description" />

                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </x-admin.card>
    @endisset
@endsection
