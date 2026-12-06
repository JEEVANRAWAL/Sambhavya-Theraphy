@extends('admin.layout.admin-layout')

@section('body')
    <x-admin.page-header title="My Profile" />

    @php
        $role = App\Enums\UserRole::tryFrom($user->roleName() ?? '');
    @endphp

    <x-admin.card title="Account Details">
        <table class="table table-hover">
            <tbody>
                <tr>
                    <td style="width: 30%;">Name</td>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <td>Role</td>
                    <td>
                        @if ($role)
                            <span class="badge {{ $role->badgeClass() }}">{{ $role->value }}</span>
                            <span class="text-muted d-block mt-1" style="font-size: 0.85rem;">
                                {{ $role->description() }}
                            </span>
                        @else
                            <span class="badge bg-secondary">No role</span>
                            <span class="text-muted d-block mt-1" style="font-size: 0.85rem;">
                                Ask a Super admin to assign you a role.
                            </span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Member since</td>
                    <td>{{ $user->created_at?->format('d M Y') }}</td>
                </tr>
            </tbody>
        </table>

        <a href="{{ route('change.password') }}" class="btn btn-gradient-success mt-2">Change Password</a>
    </x-admin.card>
@endsection
