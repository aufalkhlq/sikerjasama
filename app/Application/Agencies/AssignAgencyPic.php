<?php

namespace App\Application\Agencies;

use App\Domain\Contracts\AgencyRepository;

final class AssignAgencyPic
{
    public function __construct(private AgencyRepository $agencies) {}

    public function handle(int $agencyId, int $userId, int $byUserId): void
    {
        $this->agencies->assignPicToAgency($agencyId, $userId, $byUserId);
    }
}

