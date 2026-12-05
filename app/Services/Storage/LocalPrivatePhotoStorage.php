<?php

namespace App\Services\Storage;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Stores evidence photos on the private local disk by default.
 * Swap the binding in AppServiceProvider to add Google Drive / S3 later
 * without touching attendance business logic.
 */
class LocalPrivatePhotoStorage implements PhotoStorageInterface
{
    private const DISK = 'local';

    public function storeSelfie(UploadedFile $file): string
    {
        return $this->store($file, 'attendance/selfies');
    }

    public function storeAttachment(UploadedFile $file): string
    {
        return $this->store($file, 'leave/attachments');
    }

    public function storeProfilePhoto(UploadedFile $file): string
    {
        return $this->store($file, 'employees/photos');
    }

    public function path(string $relativePath): string
    {
        return Storage::disk(self::DISK)->path($relativePath);
    }

    public function exists(string $relativePath): bool
    {
        return Storage::disk(self::DISK)->exists($relativePath);
    }

    private function store(UploadedFile $file, string $folder): string
    {
        $ext = $file->extension() ?: 'jpg';

        return $file->storeAs($folder, Str::uuid() . '.' . $ext, self::DISK);
    }
}