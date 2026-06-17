<?php

namespace App\Application\Agencies;

use App\Domain\Contracts\AgencyRepository;

final class ReviewAgency
{
    public function __construct(private AgencyRepository $agencies) {}

    public function handle(int $agencyId, string $status, ?string $statusNote): void
    {
        $this->agencies->updateStatus($agencyId, $status, $statusNote);
    }
}

