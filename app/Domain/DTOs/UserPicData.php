<?php

namespace App\Domain\DTOs;

final class UserPicData
{
    public function __construct(
        public string $name,
        public string $email,
        public ?string $no_wa = null,
        public ?string $password = null
    ) {}
}
