<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Game extends Model
{
    protected $fillable = [
        'game_master_id',
        'name',
        'slug',
        'image',
        'description',
        'is_popular',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_popular' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relasi ke game master
    public function gameMaster()
    {
        return $this->belongsTo(GameMaster::class);
    }

    // Relasi ke produk game
    public function products()
    {
        return $this->hasMany(GameProduct::class);
    }

    // Auto generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($game) {
            if (empty($game->slug)) {
                $game->slug = Str::slug($game->name);
            }
        });
    }

    // Scope untuk game popular
    public function scopePopular($query)
    {
        return $query->where('is_popular', true)
                     ->where('is_active', true)
                     ->orderBy('order', 'asc');
    }
}
