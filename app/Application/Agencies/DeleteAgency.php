<?php
// app/Application/Agencies/DeleteAgency.php
namespace App\Application\Agencies;

use App\Domain\Contracts\AgencyRepository;

final class DeleteAgency
{
    public function __construct(private AgencyRepository $agencies) {}

    public function handle(int $id): void
    {
        $this->agencies->delete($id);
    }
}
