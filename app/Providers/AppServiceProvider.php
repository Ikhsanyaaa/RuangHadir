<?php

namespace App\Providers;

use App\Models\User;
use App\Services\Storage\LocalPrivatePhotoStorage;
use App\Services\Storage\PhotoStorageInterface;
use App\Support\RolePermissions;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Swap this binding to add Google Drive / S3 later without
        // changing attendance business logic.
        $this->app->bind(PhotoStorageInterface::class, LocalPrivatePhotoStorage::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach (RolePermissions::abilities() as $ability) {
            Gate::define($ability, fn (User $user): bool => RolePermissions::allows($user->role, $ability));
        }
    }
}
