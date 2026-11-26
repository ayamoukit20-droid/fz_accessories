<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'old_price',
        'image',
        'images',
        'stock',
        'is_active',
        'is_featured',
        'rating',
        'reviews_count',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'images' => 'array',
        'stock' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'rating' => 'float',
        'reviews_count' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name, '-', null) ?: 'prod-' . time() . '-' . rand(100, 999);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getHasDiscountAttribute(): bool
    {
        return !is_null($this->old_price) && $this->old_price > $this->price;
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->has_discount && $this->old_price > 0) {
            return round((($this->old_price - $this->price) / $this->old_price) * 100);
        }
        return null;
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            if (str_starts_with($this->image, 'http') || str_starts_with($this->image, '/')) {
                return $this->image;
            }
            return asset('storage/' . $this->image);
        }
        return asset('images/products/placeholder.svg');
    }
}
