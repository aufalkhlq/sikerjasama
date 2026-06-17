<?php

namespace App\Domain\Contracts;

use App\Domain\DTOs\CooperationProposalData;
use App\Models\CooperationProposal;
use Illuminate\Pagination\LengthAwarePaginator;

interface CooperationProposalRepository
{
    public function create(CooperationProposalData $data): CooperationProposal;
    /** Return paginated proposals created by a specific user */
    public function listByUser(int $userId, int $perPage = 10): LengthAwarePaginator;

    public function listAllNullPlotted(int $perPage = 10): LengthAwarePaginator;
    public function listAll(int $perPage = 10,string|array|null $status = null): LengthAwarePaginator;

    public function listByPlottedPic(int $userId, int $perPage = 10): LengthAwarePaginator;
    /** Delete proposal by id ensuring ownership */
    public function delete(int $id, int $userId): void;

    /**
     * Return total counts for all proposals by status groups for a specific user.
     * Keys: diajukan, direvisi, disetujui, ditolak, program berjalan, audit keuangan
     */
    public function countsByStatusForUser(int $userId): array;

    /** Assign a PIC (dosen) to proposal if not already assigned */
    public function assignPic(int $proposalId, int $picUserId, int $actorUserId): void;
    // You can add more methods as needed (find, update, etc)

    public function findById(int $id): CooperationProposal;
}
