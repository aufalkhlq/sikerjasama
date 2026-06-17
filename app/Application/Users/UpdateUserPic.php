<?php

namespace App\Application\Users;

use App\Domain\Contracts\UserRepository;
use App\Domain\DTOs\UserPicData;
use App\Models\User;
use RuntimeException;

final class UpdateUserPic
{
    public function __construct(private UserRepository $users) {}

    public function handle(int $userId, UserPicData $data): User
    {
        // Pastikan email unik
        if ($this->users->emailExists($data->email, $userId)) {
            throw new RuntimeException('Email sudah digunakan.');
        }

        return $this->users->updatePic($userId, $data);
    }
}
