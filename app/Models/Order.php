<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $table = 'orders';

    protected $primaryKey = 'id_order';

    protected $fillable = [
        'nama_pelanggan',
        'no_telepon_pelanggan',
        'lokasi_pengerjaan',
        'waktu_mulai',
        'waktu_selesai',
        'status_pengerjaan',
        'diskon',
        'total_harga',
        'status_bayar',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime',
            'waktu_selesai' => 'datetime',
            'diskon' => 'decimal:2',
            'total_harga' => 'decimal:2',
        ];
    }

    public function orderLayanan(): HasMany
    {
        return $this->hasMany(OrderLayanan::class, 'id_order', 'id_order');
    }

    public function penugasan(): HasMany
    {
        return $this->hasMany(Penugasan::class, 'id_order', 'id_order');
    }

    public function kasTransaksi(): HasMany
    {
        return $this->hasMany(KasTransaksi::class, 'id_order', 'id_order');
    }
}
