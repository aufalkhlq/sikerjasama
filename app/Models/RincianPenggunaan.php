<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RincianPenggunaan extends Model
{
    use HasFactory;

    protected $table = 'rincian_penggunaans';

    protected $fillable = [
        'cooperation_proposal_id',
        'keterangan',
        'file',
    ];

    public function cooperationProposal(): BelongsTo
    {
        return $this->belongsTo(CooperationProposal::class, 'cooperation_proposal_id');
    }
}

