<?php

namespace App\Services\Storage;

use Illuminate\Http\UploadedFile;

interface PhotoStorageInterface
{
    public function storeSelfie(UploadedFile $file): string;

    public function storeAttachment(UploadedFile $file): string;

    public function storeProfilePhoto(UploadedFile $file): string;

    public function path(string $relativePath): string;

    public function exists(string $relativePath): bool;
}