<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_address',
        'customer_lat',
        'customer_lng',
        'delivery_option',
        'subtotal_amount',
        'delivery_fee',
        'total_amount',
        'payment_method',
        'payment_sub_method',
        'payment_details',
        'payment_status',
        'payment_proof',
        'payment_note',
        'status',
        'is_new',
        'admin_viewed_at',
        'notes',
        'cancellation_reason'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'payment_details' => 'array'
    ];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateOrderNumber(): string
    {
        return 'NG-' . date('Ymd') . '-' . str_pad(static::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        $method = match($this->payment_method) {
            'cod' => 'Bayar di Tempat (COD)',
            'bank_transfer' => 'Transfer Bank',
            'ewallet' => 'E-Wallet',
            default => 'Unknown'
        };
        
        if ($this->payment_sub_method) {
            $method .= ' - ' . $this->payment_sub_method;
        }
        
        return $method;
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match($this->payment_status) {
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Sudah Dibayar',
            'failed' => 'Pembayaran Gagal',
            default => 'Unknown'
        };
    }
}