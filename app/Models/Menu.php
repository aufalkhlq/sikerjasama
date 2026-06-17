<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'key', // unique identifier, used in permission names
        'name',
        'route',
        'icon',
        'parent_id',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    protected static function booted()
    {
        static::created(function (Menu $menu) {
            // Auto create CRUD permissions for this menu key if not existing
            foreach (['view','create','update','delete'] as $action) {
                $name = $action.' '.$menu->key;
                Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            }
        });

        static::deleted(function (Menu $menu) {
            // Optionally keep permissions; comment out removal if you prefer history
            foreach (['view','create','update','delete'] as $action) {
                $perm = Permission::where(['name' => $action.' '.$menu->key, 'guard_name' => 'web'])->first();
                if ($perm) { $perm->delete(); }
            }
        });
    }

    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
    }
}
