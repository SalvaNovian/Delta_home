<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KasTransaksi extends Model
{
    protected $table = 'kas_transaksi';

    protected $primaryKey = 'id_kas';

    protected $fillable = [
        'id_kategori',
        'id_order',
        'id_payroll',
        'tanggal',
        'nominal',
        'keterangan',
        'foto_nota',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'nominal' => 'decimal:2',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriKas::class, 'id_kategori', 'id_kategori');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'id_order', 'id_order');
    }

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(Payroll::class, 'id_payroll', 'id_payroll');
    }
}
