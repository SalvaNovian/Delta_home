<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Payroll extends Model
{
    protected $table = 'payroll';

    protected $primaryKey = 'id_payroll';

    protected $fillable = [
        'id_karyawan',
        'periode_mulai',
        'periode_selesai',
        'jumlah_hari_penuh',
        'jumlah_setengah_hari',
        'total_upah',
        'total_komisi',
        'potongan',
        'total_gaji',
        'status_bayar',
        'tanggal_bayar',
    ];

    protected function casts(): array
    {
        return [
            'periode_mulai' => 'date',
            'periode_selesai' => 'date',
            'jumlah_hari_penuh' => 'integer',
            'jumlah_setengah_hari' => 'integer',
            'total_upah' => 'decimal:2',
            'total_komisi' => 'decimal:2',
            'potongan' => 'decimal:2',
            'total_gaji' => 'decimal:2',
            'tanggal_bayar' => 'date',
        ];
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }

    public function kasTransaksi(): HasOne
    {
        return $this->hasOne(KasTransaksi::class, 'id_payroll', 'id_payroll');
    }
}
