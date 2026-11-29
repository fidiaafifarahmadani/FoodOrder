<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'pelanggan_id',
        'nomor_pesanan',
        'tanggal_pesanan',
        'total_harga',
        'catatan',
        'status',
    ];

    protected $casts = [
        'tanggal_pesanan' => 'datetime',
        'total_harga' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'pelanggan_id');
    }

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class, 'pesanan_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'pesanan_id');
    }
}