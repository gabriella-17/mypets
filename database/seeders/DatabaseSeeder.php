<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Akun SPV ───────────────────────────────────
        User::create([
            'nama_lengkap'        => 'Novika (SPV)',
            'username'            => 'spv_novika',
            'password'            => Hash::make('12345'),
            'role'                => 'spv',
            'is_active'           => true,
            'must_change_password'=> false,
        ]);

        // ─── Akun Kasir ─────────────────────────────────
        User::create([
            'nama_lengkap'        => 'Sari Wulandari',
            'username'            => 'kasir_sari',
            'password'            => Hash::make('12345'),
            'role'                => 'kasir',
            'is_active'           => true,
            'must_change_password'=> false,
        ]);

        User::create([
            'nama_lengkap'        => 'Dini Anggraini',
            'username'            => 'kasir_dini',
            'password'            => Hash::make('12345'),
            'role'                => 'kasir',
            'is_active'           => true,
            'must_change_password'=> false,
        ]);

        User::create([
            'nama_lengkap'        => 'Putri (eks-kasir)',
            'username'            => 'kasir_putri',
            'password'            => Hash::make('12345'),
            'role'                => 'kasir',
            'is_active'           => false,
            'must_change_password'=> false,
        ]);

        $this->call([
            CustomerSeeder::class,
            TransaksiSeeder::class,
        ]);
    }
}