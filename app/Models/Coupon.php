<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'min_order',
        'expires_at',
        'usage_limit',
        'used_count',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_order'      => 'decimal:2',
        'expires_at'     => 'datetime',
        'usage_limit'    => 'integer',
        'used_count'     => 'integer',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
