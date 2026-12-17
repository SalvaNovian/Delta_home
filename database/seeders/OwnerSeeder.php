<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        $username = env('OWNER_USERNAME', 'owner');
        $nama = env('OWNER_NAME', 'Owner Delta Home');
        $password = env('OWNER_PASSWORD');

        $existing = Pengguna::where('username', $username)->first();
        if ($existing) {
            return;
        }

        if (empty($password)) {
            $password = Str::random(16);
            $this->command?->warn("OWNER_PASSWORD tidak diset di .env. Password sementara untuk '{$username}': {$password}");
        }

        Pengguna::create([
            'nama_pengguna' => $nama,
            'username' => $username,
            'password_hash' => Hash::make($password),
            'role' => 'Owner',
            'status_aktif' => 'Aktif',
        ]);
    }
}
