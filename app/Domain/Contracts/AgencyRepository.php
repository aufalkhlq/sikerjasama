<?php

namespace App\Domain\Contracts;

use App\Domain\DTOs\AgencyData;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface AgencyRepository
{
    public function create(AgencyData $data): void;
    public function update(int $id, AgencyData $data): void;
    /**
     * @param array{
     *   search?: string,
     *   status?: string,
     *   system_role?: string,
     *   sort?: string,
     *   dir?: string,
     *   per_page?: int
     * } $filters
     */
    public function paginate(array $filters, int $perPage = 15): LengthAwarePaginator;

    /**
     * List agency master with filters (used by Pengajuan Rekanan screen)
     * @param array{search?:string,status?:string,sort?:string,dir?:string,per_page?:int} $filters
     */
    public function listAgency(array $filters, int $perPage = 15): LengthAwarePaginator;

    /** Assign internal PIC (dosen) to an agency. */
    public function assignPicToAgency(int $agencyId, int $userId, int $byUserId): void;

    /** Update agency review status and status_note. */
    public function updateStatus(int $agencyId, string $status, ?string $statusNote): void;

    public function delete(int $id): void; // opsional
}
