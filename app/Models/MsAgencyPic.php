<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MsAgencyPic extends Model
{
    use HasFactory;

    protected $table = 'ms_agency_pics';

    protected $fillable = [
        'ms_agency_id',
        'user_id',
    ];

    public function agency()
    {
        return $this->belongsTo(MsAgency::class, 'ms_agency_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

