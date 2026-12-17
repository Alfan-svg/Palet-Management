<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['code' => 'CST-001', 'name' => 'PT Maju Jaya Abadi',   'phone' => '021-5551234', 'address' => 'Jl. Industri No. 1, Jakarta'],
            ['code' => 'CST-002', 'name' => 'CV Berkah Sentosa',    'phone' => '022-5559876', 'address' => 'Jl. Raya Bandung No. 5, Bandung'],
            ['code' => 'CST-003', 'name' => 'PT Sumber Rejeki',     'phone' => '024-5554321', 'address' => 'Jl. Pemuda No. 10, Semarang'],
        ];

        foreach ($customers as $data) {
            Customer::firstOrCreate(['code' => $data['code']], array_merge($data, ['status' => 'active']));
        }
    }
}
