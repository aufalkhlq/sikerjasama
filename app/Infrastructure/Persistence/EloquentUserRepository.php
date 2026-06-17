<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Contracts\UserRepository;
use App\Domain\DTOs\UserPicData;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Hash;

final class EloquentUserRepository implements UserRepository
{
    public function findById(int $id): User
    {
        $user = User::find($id);
        if (!$user) {
            throw new ModelNotFoundException("User {$id} not found");
        }
        return $user;
    }

    public function updatePic(int $id, UserPicData $data): User
    {
        $user = $this->findById($id);

        $user->name  = $data->name;
        $user->email = $data->email;
        $user->no_wa = $data->no_wa ?? $user->no_wa;

        if (!empty($data->password)) {
            $user->password = Hash::make($data->password);
        }

        $user->save();

        return $user;
    }

    public function findAllByRole(string $role): \Illuminate\Support\Collection
    {
        return User::where('system_role', $role)->get();
    }

    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $q = User::where('email', $email);
        if ($ignoreId) {
            $q->where('id', '!=', $ignoreId);
        }
        return $q->exists();
    }

    public function delete(int $id): void
    {
        $user = $this->findById($id);
        $user->delete();
    }

    public function paginateByRole(string $role, int $perPage = 10): LengthAwarePaginator
    {
        return User::where('system_role', $role)
            ->orderBy('id', 'desc')
            ->paginate($perPage);
    }
}
