<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'alamat_pengiriman_id',
        'nomor_pesanan',
        'nama_penerima',
        'telepon_penerima',
        'alamat_lengkap',
        'metode_pembayaran',
        'status_pembayaran',
        'status_pesanan',
        'subtotal',
        'diskon',
        'ongkir',
        'total',
        'nama_ekspedisi',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
