<?php

namespace App\Domain\Contracts;

use App\Domain\DTOs\UserPicData;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface UserRepository
{
    public function paginateByRole(string $role, int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): User;

    /** Update hanya field PIC (name, email, no_wa, optional password) */
    public function updatePic(int $id, UserPicData $data): User;

    /** Cek email unik (ignore id sendiri saat edit) */
    public function emailExists(string $email, ?int $ignoreId = null): bool;

    public function findAllByRole(string $role): Collection;

    /**
     * Delete user by id
     */
    public function delete(int $id): void;
}
