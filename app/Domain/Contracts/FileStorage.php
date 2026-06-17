<?php

namespace App\Domain\Contracts;

use SplFileInfo;

interface FileStorage
{
    public function store(SplFileInfo $file, string $folder): string;

    public function delete(string $path): void;
}
