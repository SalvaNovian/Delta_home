<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $primaryKey = 'id_layanan';

    protected $fillable = [
        'kategori',
        'nama_layanan',
        'tarif_jasa',
        'komisi_standar',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'tarif_jasa' => 'decimal:2',
            'komisi_standar' => 'decimal:2',
        ];
    }

    public function orderLayanan(): HasMany
    {
        return $this->hasMany(OrderLayanan::class, 'id_layanan', 'id_layanan');
    }
}
