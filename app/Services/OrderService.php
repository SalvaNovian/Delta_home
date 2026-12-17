<?php

namespace App\Services;

use App\Models\Order;

class OrderService
{
    public function hitungSubtotal(int $qty, float $hargaSatuan): float
    {
        return round($qty * $hargaSatuan, 2);
    }

    public function hitungTotalHarga(Order $order): float
    {
        $jumlahSubtotal = (float) $order->orderLayanan()->sum('subtotal');
        $diskon = (float) $order->diskon;

        return max(0, round($jumlahSubtotal - $diskon, 2));
    }

    public function tentukanStatusBayar(Order $order): string
    {
        $totalDibayar = (float) $order->kasTransaksi()
            ->whereHas('kategori', fn ($q) => $q->where('jenis', 'Masuk'))
            ->sum('nominal');

        if ($totalDibayar <= 0) {
            return 'Belum Bayar';
        }

        if ($totalDibayar < (float) $order->total_harga) {
            return 'DP';
        }

        return 'Lunas';
    }

    public function sinkronkanStatusBayar(Order $order): Order
    {
        $order->status_bayar = $this->tentukanStatusBayar($order);
        $order->save();

        return $order;
    }
}
