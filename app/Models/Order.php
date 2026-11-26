<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_name',
        'phone',
        'email',
        'city',
        'address',
        'note',
        'subtotal',
        'delivery_fee',
        'total',
        'status',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $lastOrder = static::latest('id')->first();
                $nextId = $lastOrder ? $lastOrder->id + 1 : 1;
                $order->order_number = '#' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'جديد' => 'status-badge status-new',
            'قيد المعالجة' => 'status-badge status-processing',
            'تم التواصل' => 'status-badge status-contacted',
            'مؤكد' => 'status-badge status-confirmed',
            'قيد التجهيز' => 'status-badge status-preparing',
            'تم الشحن' => 'status-badge status-shipped',
            'تم التسليم' => 'status-badge status-delivered',
            'ملغى' => 'status-badge status-cancelled',
            default => 'status-badge status-default',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'جديد' => '#e85d88',
            'قيد المعالجة' => '#e85d88',
            'تم التواصل' => '#48bb78',
            'مؤكد' => '#3b82f6',
            'قيد التجهيز' => '#f59e0b',
            'تم الشحن' => '#8b5cf6',
            'تم التسليم' => '#10b981',
            'ملغى' => '#ef4444',
            default => '#6b7280',
        };
    }
}
