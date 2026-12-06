<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\Employee;
use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    /**
     * Notify every active admin-level account (Super Admin, HRD, Supervisor).
     */
    public function notifyAdmins(string $title, ?string $message = null, ?string $type = null): void
    {
        $adminIds = User::query()
            ->where('is_active', true)
            ->whereIn('role', [Role::SuperAdmin->value, Role::Hrd->value, Role::Supervisor->value])
            ->pluck('id');

        foreach ($adminIds as $id) {
            Notification::create([
                'user_id' => $id,
                'title' => $title,
                'message' => $message,
                'notification_type' => $type,
            ]);
        }
    }

    /**
     * Notify all login accounts linked to an employee.
     */
    public function notifyEmployee(Employee $employee, string $title, ?string $message = null, ?string $type = null): void
    {
        $userIds = $employee->user()->pluck('id');

        foreach ($userIds as $id) {
            Notification::create([
                'user_id' => $id,
                'title' => $title,
                'message' => $message,
                'notification_type' => $type,
            ]);
        }
    }
}