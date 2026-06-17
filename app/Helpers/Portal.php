<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Google\Client as GoogleClient;

class Portal
{
    public static function saveFile(?UploadedFile $file, string $folder = 'photos'): ?string
    {
        if ($file && $file->isValid()) {
            return $file->store($folder, 'public');
        }

        return null;
    }
}
