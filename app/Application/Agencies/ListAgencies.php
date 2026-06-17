<?php

namespace App\Application\Agencies;

use App\Domain\Contracts\AgencyRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ListAgencies
{
    public function __construct(private AgencyRepository $agencies) {}

    /** @param array{search?:string,status?:string,sort?:string,dir?:'asc'|'desc',per_page?:int} $filters */
    public function handle(array $filters = []): LengthAwarePaginator
    {
        $filters['system_role'] = 'rekanan';
        $per = (int)($filters['per_page'] ?? 10);
        return $this->agencies->paginate($filters, $per);
    }

    public function listAgency(array $filters = []): LengthAwarePaginator
    {
        $per = (int)($filters['per_page'] ?? 10);
        return $this->agencies->listAgency($filters, $per);
    }
}
