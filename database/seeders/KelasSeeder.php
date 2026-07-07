<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 6; $i++) {
            Kelas::create([
                'nama' => 'Kelas ' . $i,
                'kode' => 'KLS-' . $i
            ]);
        }
    }
}
