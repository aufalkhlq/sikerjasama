<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CooperationProposalStatus extends Model
{
    use HasFactory;

    protected $table = 'cooperation_proposals_status';

    protected $fillable = [
        'cooperation_proposal_id',
        'status',
        'notes',
        'created_by',
    ];

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(CooperationProposal::class, 'cooperation_proposal_id');
    }
}

