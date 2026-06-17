<?php

namespace App\Infrastructure\Storage;

use App\Domain\Contracts\FileStorage;
use SplFileInfo;
use App\Helpers\Portal;

final class PortalFileStorage implements FileStorage
{
    public function store(SplFileInfo $file, string $folder): string
    {
        /** @var \Illuminate\Http\UploadedFile $file */
        return Portal::saveFile($file, $folder); // mengembalikan relative path
    }

    public function delete(string $path): void
    {
        // Jika Portal punya delete sendiri, pakai itu.
        // Kalau tidak, sesuaikan ke Storage::disk('public')->delete($path);
        if (method_exists(Portal::class, 'deleteFile')) {
            Portal::deleteFile($path);
        }
    }
}
