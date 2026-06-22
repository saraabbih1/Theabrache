<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
    protected $fillable = ['order_number', 'customer_id', 'subtotal', 'shipping', 'total', 'status', 'payment_method', 'notes'];
    protected $casts = ['subtotal' => 'decimal:2', 'shipping' => 'decimal:2', 'total' => 'decimal:2'];

    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
}
