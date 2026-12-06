@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Users" />
    <x-admin.card title="Add User">
        <form id="UserForm" method="POST" action="{{ route('user.store') }}">
            @csrf
            <x-admin.input name="name" label="Name" placeholder="Enter Name" required />
            <x-admin.input type="email" name="email" label="Email" placeholder="Enter Email" required />
            <x-admin.input type="password" name="password" label="Password" placeholder="Enter Password" required />
            <x-admin.input type="password" name="password_confirmation" label="Confirm Password"
                placeholder="Repeat Password" required />

            <div class="form-group mt-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" name="role" id="role" required>
                    <option value="">Select Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->name }}" @selected(old('role') === $role->name)>{{ $role->name }}</option>
                    @endforeach
                </select>
                @error('role')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

            <ul class="mt-3 text-muted" style="font-size: 0.85rem;">
                @foreach (App\Enums\UserRole::cases() as $case)
                    <li><strong>{{ $case->value }}</strong> &mdash; {{ $case->description() }}</li>
                @endforeach
            </ul>

            <button type="submit" class="btn btn-primary mt-2">Add</button>
        </form>
    </x-admin.card>
@endsection
