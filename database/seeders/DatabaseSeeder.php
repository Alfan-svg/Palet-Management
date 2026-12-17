<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default
        User::firstOrCreate(
            ['email' => 'admin@pallet.test'],
            [
                'name'      => 'Administrator',
                'password'  => Hash::make('password'),
                'role'      => 'admin',
                'is_active' => true,
            ]
        );

        // Staff contoh
        User::firstOrCreate(
            ['email' => 'staff@pallet.test'],
            [
                'name'      => 'Staff Operasional',
                'password'  => Hash::make('password'),
                'role'      => 'staff',
                'is_active' => true,
            ]
        );

        $this->call([
            CustomerSeeder::class,
            PalletTypeSeeder::class,
        ]);
    }
}
