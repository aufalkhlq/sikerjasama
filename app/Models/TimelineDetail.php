<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimelineDetail extends Model
{
    use HasFactory;

    protected $table = 'timeline_details';

    protected $fillable = [
        'timeline_id',
        'content',
        'file',
    ];

    public function timeline()
    {
        return $this->belongsTo(CooperationTimeline::class, 'timeline_id');
    }
}
