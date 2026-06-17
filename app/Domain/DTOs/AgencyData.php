<?php

namespace App\Domain\DTOs;

final class AgencyData
{
    public function __construct(
        public readonly string $name,
        public readonly string $npwp,
        public readonly string $nib,
        public readonly string $address,
        public readonly string $scan_npwp,
        public readonly string $scan_nib,
        public readonly string $scan_akta,
        public readonly string $status = 'unverified',
    ) {}
}
