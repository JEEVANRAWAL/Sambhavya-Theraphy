@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Users" />
    @component('components.admin.data-table', [
        'values' => $users,
        'canAdd' => 'add_user',
        'canEdit' => 'edit_user',
        'canDelete' => 'delete_user',
        'add_route' => 'user.add',
        'view_route' => 'user.show',
        'edit_route' => 'user.edit',
        'delete_route' => 'user.delete',
        'hidden_fields' => ['id', 'email_verified_at', 'password', 'remember_token', 'updated_at'],
        'columns' => [
            'roles' => 'Role',
            'created_at' => 'Created',
        ],
        'column_order' => ['name', 'email', 'roles', 'created_at'],
        'custom_render' => [
            'roles' => function ($value, $row) {
                $role = App\Enums\UserRole::tryFrom($row->roleName() ?? '');

                return $role
                    ? '<span class="badge ' . $role->badgeClass() . '">' . e($role->value) . '</span>'
                    : '<span class="badge bg-secondary">No role</span>';
            },
            'created_at' => fn($value) => $value?->format('d M Y'),
        ],
    ])
    @endcomponent
@endsection
