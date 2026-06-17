<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CooperationProposalAudit extends Model
{
    use HasFactory;

    protected $table = 'cooperation_proposal_audits';

    protected $fillable = [
        'cooperation_proposal_id',
        'no_va',
        'file_faktur_pajak_1',
        'file_bukti_tf',
        'file_faktur_pajak_2',
    ];

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(CooperationProposal::class, 'cooperation_proposal_id');
    }
}
