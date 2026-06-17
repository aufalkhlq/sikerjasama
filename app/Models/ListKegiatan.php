<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ListKegiatan extends Model
{
    use HasFactory;

    protected $table = 'list_kegiatans';

    protected $fillable = [
        'cooperation_proposal_id',
        'progress',
        'kegiatan',
        'file',
    ];

    public function cooperationProposal(): BelongsTo
    {
        return $this->belongsTo(CooperationProposal::class, 'cooperation_proposal_id');
    }
}
