<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'user_id',
        'game_id',
        'game_product_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'account_data',
        'payment_method',
        'snap_token',
        'total_price',
        'status',
        'paid_at'
    ];

    protected $casts = [
        'account_data' => 'array',
        'total_price' => 'decimal:2',
        'paid_at' => 'datetime'
    ];

    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function product()
    {
        return $this->belongsTo(GameProduct::class, 'game_product_id');
    }

    // Generate order code
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($order) {
            if (empty($order->order_code)) {
                $order->order_code = 'ORD-' . strtoupper(uniqid());
            }
        });
    }
}
