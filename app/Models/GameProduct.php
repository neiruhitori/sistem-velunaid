<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameProduct extends Model
{
    protected $fillable = [
        'game_id',
        'product_type',
        'product_name',

        'price',
        'description',
        'is_active',
        'order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2'
    ];

    // Relasi ke game
    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    // Scope untuk produk aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}
