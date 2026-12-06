@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="User" />

    @php
        $role = App\Enums\UserRole::tryFrom($user->roleName() ?? '');
    @endphp

    {{-- Built by hand rather than with x-admin.table-view, which would print every
         attribute of the model, including the password hash and remember token. --}}
    <x-admin.card title="View">
        <table class="table table-hover">
            <thead>
                <th scope="col">Title</th>
                <th>Value</th>
            </thead>
            <tbody>
                <tr>
                    <td>Name</td>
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
                            <span class="text-muted d-block mt-1" style="font-size: 0.85rem;">{{ $role->description() }}</span>
                        @else
                            <span class="badge bg-secondary">No role</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Created</td>
                    <td>{{ $user->created_at?->format('d M Y, h:i A') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="d-flex justify-content-end mt-3">
            <a href="{{ route('user.index') }}" class="btn px-3 mx-2 btn-sm btn-info"><span
                    class="mdi mdi-arrow-left"></span></a>

            @can('edit_user')
                <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-secondary px-3 mx-2"><span
                        class="mdi mdi-pencil"></span></a>
            @endcan

            @can('delete_user')
                <button type="button" class="btn btn-danger btn-sm mx-2" data-bs-toggle="modal"
                    data-bs-target="#exampleModal">
                    <span class="mdi mdi-trash-can-outline"></span>
                </button>

                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content m-6">
                            <div class="modal-header">
                                <p class="modal-title">Confirmation</p>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body m-6">
                                <h5 class="text-dark">Are you sure you want to delete this user?</h5>
                            </div>
                            <div class="modal-footer p-4">
                                <a href="{{ route('user.delete', $user->id) }}" class="btn btn-danger">Delete</a>

                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan
        </div>
    </x-admin.card>
@endsection
