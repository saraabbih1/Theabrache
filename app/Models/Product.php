<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'is_featured', 'is_active'];
    protected $casts = ['price' => 'decimal:2', 'is_featured' => 'boolean', 'is_active' => 'boolean'];

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function orderItems(): HasMany { return $this->hasMany(OrderItem::class); }
    public function getRouteKeyName(): string { return 'slug'; }

    public function getImageAttribute(?string $value): ?string
    {
        if (! $value) return null;

        return Str::startsWith($value, ['http://', 'https://'])
            ? $value
            : asset('storage/'.$value);
    }

    public function getImageUrlAttribute(): ?string { return $this->image; }
}
