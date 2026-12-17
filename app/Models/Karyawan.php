<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected $primaryKey = 'id_karyawan';

    protected $fillable = [
        'nama_karyawan',
        'posisi',
        'no_telepon',
        'tarif_harian',
        'tarif_setengah_hari',
        'status_kerja',
    ];

    protected function casts(): array
    {
        return [
            'tarif_harian' => 'decimal:2',
            'tarif_setengah_hari' => 'decimal:2',
        ];
    }

    public function penugasan(): HasMany
    {
        return $this->hasMany(Penugasan::class, 'id_karyawan', 'id_karyawan');
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'id_karyawan', 'id_karyawan');
    }

    public function payroll(): HasMany
    {
        return $this->hasMany(Payroll::class, 'id_karyawan', 'id_karyawan');
    }
}
