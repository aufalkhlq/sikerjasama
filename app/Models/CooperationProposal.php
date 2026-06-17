<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CooperationProposal extends Model
{
    use HasFactory;

    protected $table = 'cooperation_proposals';

    protected $fillable = [
        'code',
        'name',
        'field_cooperation',
        'university',
        'rekanan',
        'description',
        'proposal_file',
        'draft_file',
        'status',
        'created_by',
        'plotted_pic',
        'total',
        'note_keuangan',
        'file_pendukung',
        'step'
    ];

    public function statuses(): HasMany
    {
        return $this->hasMany(CooperationProposalStatus::class, 'cooperation_proposal_id');
    }

    public function creator()
    {
        // kolom foreign key = created_by
        return $this->belongsTo(User::class, 'created_by');
    }

    public function pic()
    {
        return $this->belongsTo(User::class, 'plotted_pic');
    }

    public function timelines(): HasMany
    {
        return $this->hasMany(CooperationTimeline::class, 'cooperation_proposal_id');
    }

    public function rincianPenggunaan(): HasMany
    {
        return $this->hasMany(RincianPenggunaan::class, 'cooperation_proposal_id');
    }

    public function listKegiatan()
    {
        return $this->hasMany(ListKegiatan::class, 'cooperation_proposal_id');
    }
}
