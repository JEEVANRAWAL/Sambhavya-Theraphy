@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Access denied" />
    <x-admin.card title="403 &mdash; Forbidden">
        <p class="text-muted">
            {{ (isset($exception) ? $exception->getMessage() : null) ?: 'Your role does not give you access to this page.' }}
        </p>
        <p class="text-muted">
            Ask a Super admin if you need this access.
        </p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary mt-2">Back to dashboard</a>
    </x-admin.card>
@endsection
