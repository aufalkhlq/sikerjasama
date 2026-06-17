<?php

namespace App\Domain\DTOs;

class CooperationProposalData
{
    public function __construct(
        public ?string $code = null,
        public ?string $name = null,
        public ?string $field_cooperation = null,
        public ?float $university = null,
        public ?float $rekanan = null,
        public ?string $description = null,
        public ?string $proposal_file = null,
        public ?string $draft_file = null,
        public ?int $created_by = null,
    ) {}
}
