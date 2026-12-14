<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'Super admin';
    case Admin = 'Admin';
    case Editor = 'Editor';

    /**
     * Get every role name as a plain array.
     *
     * @return array<int, string>
     */
    public static function names(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get the bootstrap badge class used to colour the role in the admin tables.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::SuperAdmin => 'bg-danger',
            self::Admin => 'bg-primary',
            self::Editor => 'bg-info',
        };
    }

    /**
     * Get a short description of what the role is allowed to do.
     */
    public function description(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Full access, including user management.',
            self::Admin => 'Full access to every section except user management.',
            self::Editor => 'Can create and update content, including questionnaires, but cannot delete it or open bookings, contact messages and settings.',
        };
    }
}
