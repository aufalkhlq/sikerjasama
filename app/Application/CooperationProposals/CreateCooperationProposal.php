<?php

namespace App\Application\CooperationProposals;

use App\Domain\Contracts\CooperationProposalRepository;
use App\Domain\DTOs\CooperationProposalData;
use App\Models\CooperationProposal;

class CreateCooperationProposal
{
    public function __construct(
        protected CooperationProposalRepository $repository
    ) {}

    public function handle(CooperationProposalData $data): CooperationProposal
    {
        return $this->repository->create($data);
    }
}

