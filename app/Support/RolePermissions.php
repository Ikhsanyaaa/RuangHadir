<?php

namespace App\Support;

use App\Enums\Role;

/**
 * Central role-permission matrix for RuangHadir.
 *
 * This is the single source of truth for administrative abilities. Gates are
 * registered from {@see self::abilities()} in AppServiceProvider, controllers
 * enforce them with $this->authorize(), and Blade views mirror them with @can.
 *
 * Matrix (see docs/ACCESS_MATRIX.md):
 *   manageUsers        Super Admin
 *   manageEmployees    Super Admin, HRD
 *   manageOrganization Super Admin, HRD   (departments, positions, shifts, locations)
 *   manageSchedules    Super Admin, HRD, Supervisor
 *   correctAttendance  Super Admin, HRD
 *   approveLeave       Super Admin, HRD, Supervisor
 *   viewAudit          Super Admin
 *   manageSettings     Super Admin
 *
 * Read access to the admin panel (dashboard, employees, attendance, leave,
 * reports, schedules) is granted to every admin role by the `admin` middleware.
 */
class RolePermissions
{
    /** @return list<string> */
    public static function abilities(): array
    {
        return [
            'manageUsers',
            'manageEmployees',
            'manageOrganization',
            'manageSchedules',
            'correctAttendance',
            'approveLeave',
            'viewAudit',
            'manageSettings',
        ];
    }

    /**
     * @return array<string, list<Role>>
     */
    public static function matrix(): array
    {
        return [
            'manageUsers' => [Role::SuperAdmin],
            'manageEmployees' => [Role::SuperAdmin, Role::Hrd],
            'manageOrganization' => [Role::SuperAdmin, Role::Hrd],
            'manageSchedules' => [Role::SuperAdmin, Role::Hrd, Role::Supervisor],
            'correctAttendance' => [Role::SuperAdmin, Role::Hrd],
            'approveLeave' => [Role::SuperAdmin, Role::Hrd, Role::Supervisor],
            'viewAudit' => [Role::SuperAdmin],
            'manageSettings' => [Role::SuperAdmin],
        ];
    }

    public static function allows(?Role $role, string $ability): bool
    {
        if ($role === null) {
            return false;
        }

        return in_array($role, self::matrix()[$ability] ?? [], true);
    }
}