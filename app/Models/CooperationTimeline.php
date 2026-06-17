<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CooperationTimeline extends Model
{
    use HasFactory;

    protected $table = 'cooperation_proposal_timelines';

    protected $fillable = [
        'cooperation_proposal_id',
        'judul',
        'start_date',
        'end_date',
        'file',
        'description',
        'status',
    ];

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(CooperationProposal::class, 'cooperation_proposal_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(TimelineDetail::class, 'timeline_id');
    }
}
