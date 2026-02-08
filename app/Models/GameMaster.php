<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GameMaster extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'transaction_type',
        'description',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // Auto generate slug
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($gameMaster) {
            if (empty($gameMaster->slug)) {
                $gameMaster->slug = Str::slug($gameMaster->name);
            }
        });
        
        static::updating(function ($gameMaster) {
            if ($gameMaster->isDirty('name') && empty($gameMaster->slug)) {
                $gameMaster->slug = Str::slug($gameMaster->name);
            }
        });
    }

    // Relasi ke games
    public function games()
    {
        return $this->hasMany(Game::class);
    }

    // Scope untuk game aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}
