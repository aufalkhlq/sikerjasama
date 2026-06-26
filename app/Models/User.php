<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    use HasProfilePhoto;
    use HasRoles;
    use Notifiable;
    use TwoFactorAuthenticatable; // add role/permission handling

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'no_wa',
        'institution',
        'system_role',
        'employment_status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function agency()
    {
        return $this->belongsTo(MsAgency::class, 'institution', 'id');
    }

    public function plottedProposals()
    {
        return $this->hasMany(CooperationProposal::class, 'plotted_pic');
    }

    /**
     * Attribute "load" = total proposal yang ditugaskan ke user ini
     */
    public function getLoadAttribute(): int
    {
        // kalau sudah pakai withCount('plottedProposals'), pakai itu supaya hemat query
        if (array_key_exists('plotted_proposals_count', $this->attributes)) {
            return (int) $this->attributes['plotted_proposals_count'];
        }

        // fallback: hitung langsung (bisa N+1 kalau banyak user)
        return $this->plottedProposals()->count();
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            // default properties for sso users
            $user->system_role = 'dosen';
            $user->employment_status = 'verified';
            $user->email_verified_at = now();
        });
    }
}
