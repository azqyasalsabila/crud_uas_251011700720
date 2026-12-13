<?php

namespace Database\Seeders;

use App\Models\Hewan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun login (password otomatis di-hash oleh cast 'hashed' di model User)
        if (! User::where('username', 'admin')->exists()) {
            User::forceCreate([
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@example.com',
                'password' => 'admin123',
            ]);
        }

        if (Hewan::count() === 0) {
            $data = [
                ['Mochi', 'Kucing', 2, 'Budi Santoso', 'Persia'],
                ['Bruno', 'Anjing', 4, 'Siti Aminah', 'Golden Retriever'],
                ['Kiki', 'Burung', 1, 'Andi Wijaya', 'Lovebird'],
                ['Thumper', 'Kelinci', 2, 'Rina Putri', 'Holland Lop'],
                ['Nemo', 'Ikan', 1, 'Dedi Kurniawan', 'Ikan Koi'],
                ['Luna', 'Kucing', 3, 'Maya Sari', 'Anggora'],
            ];
            foreach ($data as [$nama, $jenis, $usia, $pemilik, $ras]) {
                Hewan::create([
                    'nama_hewan' => $nama, 'jenis' => $jenis, 'usia' => $usia,
                    'pemilik' => $pemilik, 'ras_spesies' => $ras,
                ]);
            }
        }
    }
}
