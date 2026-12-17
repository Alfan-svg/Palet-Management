<?php

namespace Database\Seeders;

use App\Models\PalletType;
use Illuminate\Database\Seeder;

class PalletTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['code' => 'PLT-KAYU',   'name' => 'Palet Kayu Standar',  'description' => 'Palet kayu ukuran 120x100 cm'],
            ['code' => 'PLT-PLASTIK','name' => 'Palet Plastik',        'description' => 'Palet plastik HDPE tahan lama'],
            ['code' => 'PLT-BESI',   'name' => 'Palet Besi',           'description' => 'Palet besi heavy duty'],
        ];

        foreach ($types as $data) {
            PalletType::firstOrCreate(['code' => $data['code']], array_merge($data, ['status' => 'active']));
        }
    }
}
