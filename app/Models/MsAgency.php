<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MsAgency extends Model
{
    use HasFactory;

    protected $table = 'ms_agencies';

    protected $fillable = [
        'name',
        'npwp',
        'nib',
        'address',
        'scan_npwp',
        'scan_nib',
        'scan_akta',
        'created_by',
        'status',
        'status_note',
    ];

    protected $attributes = [
        'status' => 'unverified',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'institution', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function pics()
    {
        return $this->belongsToMany(User::class, 'ms_agency_pics', 'ms_agency_id', 'user_id');
    }

    public function agencyPics()
    {
        return $this->hasMany(MsAgencyPic::class, 'ms_agency_id');
    }
}
