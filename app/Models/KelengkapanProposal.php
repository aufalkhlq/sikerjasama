<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KelengkapanProposal extends Model
{
    use HasFactory;

    protected $table = 'kelengkapan_proposals';

    protected $fillable = [
        'cooperation_proposal_id',
        'judul',
        'is_checked',
    ];

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(CooperationProposal::class, 'cooperation_proposal_id');
    }
}

