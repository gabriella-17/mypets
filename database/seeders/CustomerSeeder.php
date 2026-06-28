<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Hewan;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Data lama dari wireframe
            [
                'pemilik' => ['nama_pemilik' => 'Vania Gabriella', 'no_telepon' => '081200000001', 'alamat' => 'Jl. Contoh No. 1, Medan'],
                'hewan'   => [['nama_hewan' => 'Mochi', 'jenis_hewan' => 'kucing', 'ras' => 'Persia', 'jenis_kelamin' => 'betina', 'umur' => 2, 'berat' => 4]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Budi Santoso', 'no_telepon' => '082100000002', 'alamat' => 'Jl. Sudirman No. 12, Medan'],
                'hewan'   => [
                    ['nama_hewan' => 'Buddy', 'jenis_hewan' => 'anjing', 'ras' => 'Golden Retriever', 'jenis_kelamin' => 'jantan', 'umur' => 3, 'berat' => 28],
                    ['nama_hewan' => 'Max',   'jenis_hewan' => 'anjing', 'ras' => 'Shih Tzu',         'jenis_kelamin' => 'jantan', 'umur' => 1, 'berat' => 5],
                ],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Rina Marlina', 'no_telepon' => '087800000003', 'alamat' => 'Jl. Pahlawan No. 5, Medan'],
                'hewan'   => [['nama_hewan' => 'Luna', 'jenis_hewan' => 'kucing', 'ras' => 'Anggora', 'jenis_kelamin' => 'betina', 'umur' => 4, 'berat' => 3.5]],
            ],

            // Data baru
            [
                'pemilik' => ['nama_pemilik' => 'Andi Wijaya',    'no_telepon' => '081234567890', 'alamat' => 'Jl. Merdeka No. 10, Jakarta'],
                'hewan'   => [['nama_hewan' => 'Milo',   'jenis_hewan' => 'kucing', 'ras' => 'Persia',            'jenis_kelamin' => 'jantan', 'umur' => 2, 'berat' => 4]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Citra Lestari',  'no_telepon' => '082198765432', 'alamat' => 'Jl. Sudirman No. 45, Bandung'],
                'hewan'   => [['nama_hewan' => 'Bella',  'jenis_hewan' => 'anjing', 'ras' => 'Shih Tzu',          'jenis_kelamin' => 'betina', 'umur' => 3, 'berat' => 5]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Ahmad Hidayat',  'no_telepon' => '085711223344', 'alamat' => 'Jl. Diponegoro No. 12, Surabaya'],
                'hewan'   => [['nama_hewan' => 'Kiko',   'jenis_hewan' => 'kucing', 'ras' => 'Anggora',           'jenis_kelamin' => 'jantan', 'umur' => 1, 'berat' => 3]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Dewi Sartika',   'no_telepon' => '081955667788', 'alamat' => 'Jl. Gajah Mada No. 8, Yogyakarta'],
                'hewan'   => [['nama_hewan' => 'Luna',   'jenis_hewan' => 'kucing', 'ras' => 'Domestic (Kampung)', 'jenis_kelamin' => 'betina', 'umur' => 4, 'berat' => 3.5]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Eko Prasetyo',   'no_telepon' => '081399887766', 'alamat' => 'Jl. Hayam Wuruk No. 21, Semarang'],
                'hewan'   => [['nama_hewan' => 'Rocky',  'jenis_hewan' => 'anjing', 'ras' => 'Golden Retriever',  'jenis_kelamin' => 'jantan', 'umur' => 5, 'berat' => 28]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Fitriani',       'no_telepon' => '087812345678', 'alamat' => 'Jl. Pemuda No. 15, Medan'],
                'hewan'   => [['nama_hewan' => 'Oreo',   'jenis_hewan' => 'kucing', 'ras' => 'British Shorthair', 'jenis_kelamin' => 'jantan', 'umur' => 2, 'berat' => 5.2]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Guntur Wibowo',  'no_telepon' => '089677889900', 'alamat' => 'Jl. Gatot Subroto No. 33, Solo'],
                'hewan'   => [['nama_hewan' => 'Choco',  'jenis_hewan' => 'anjing', 'ras' => 'Poodle',            'jenis_kelamin' => 'jantan', 'umur' => 1, 'berat' => 4]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Indah Permata',  'no_telepon' => '085233445566', 'alamat' => 'Jl. Asia Afrika No. 7, Bandung'],
                'hewan'   => [['nama_hewan' => 'Mochi',  'jenis_hewan' => 'kucing', 'ras' => 'Munchkin',          'jenis_kelamin' => 'betina', 'umur' => 1, 'berat' => 2.5]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Joko Susilo',    'no_telepon' => '081122334455', 'alamat' => 'Jl. Ahmad Yani No. 50, Surabaya'],
                'hewan'   => [['nama_hewan' => 'Rex',    'jenis_hewan' => 'anjing', 'ras' => 'German Shepherd',   'jenis_kelamin' => 'jantan', 'umur' => 4, 'berat' => 32]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Kartika Putri',  'no_telepon' => '082266778899', 'alamat' => 'Jl. Kartini No. 14, Malang'],
                'hewan'   => [['nama_hewan' => 'Lily',   'jenis_hewan' => 'kucing', 'ras' => 'Sphinx',            'jenis_kelamin' => 'betina', 'umur' => 3, 'berat' => 3.8]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Lukman Hakim',   'no_telepon' => '081344556677', 'alamat' => 'Jl. Pahlawan No. 9, Sidoarjo'],
                'hewan'   => [['nama_hewan' => 'Bruno',  'jenis_hewan' => 'anjing', 'ras' => 'French Bulldog',    'jenis_kelamin' => 'jantan', 'umur' => 2, 'berat' => 11]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Mega Utami',     'no_telepon' => '087788990011', 'alamat' => 'Jl. Sisingamangaraja, Medan'],
                'hewan'   => [['nama_hewan' => 'Simba',  'jenis_hewan' => 'kucing', 'ras' => 'Maine Coon',        'jenis_kelamin' => 'jantan', 'umur' => 3, 'berat' => 8.5]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Nugroho Adi',    'no_telepon' => '085699001122', 'alamat' => 'Jl. Imam Bonjol No. 25, Bekasi'],
                'hewan'   => [['nama_hewan' => 'Cleo',   'jenis_hewan' => 'kucing', 'ras' => 'Siamese',           'jenis_kelamin' => 'betina', 'umur' => 2, 'berat' => 3.2]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Olivia Wijaya',  'no_telepon' => '081288990011', 'alamat' => 'Jl. Boulevard Raya No. 3, Jakarta'],
                'hewan'   => [['nama_hewan' => 'Toffee', 'jenis_hewan' => 'anjing', 'ras' => 'Pomeranian',        'jenis_kelamin' => 'betina', 'umur' => 1, 'berat' => 2.8]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Rizky Pratama',  'no_telepon' => '089511223344', 'alamat' => 'Jl. Raden Saleh No. 40, Depok'],
                'hewan'   => [['nama_hewan' => 'Bailey', 'jenis_hewan' => 'anjing', 'ras' => 'Beagle',            'jenis_kelamin' => 'jantan', 'umur' => 3, 'berat' => 10.5]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Siti Aminah',    'no_telepon' => '081822334455', 'alamat' => 'Jl. KH Ahmad Dahlan, Yogyakarta'],
                'hewan'   => [['nama_hewan' => 'Nala',   'jenis_hewan' => 'kucing', 'ras' => 'Ragdoll',           'jenis_kelamin' => 'betina', 'umur' => 2, 'berat' => 4.5]],
            ],
            [
                'pemilik' => ['nama_pemilik' => 'Tommy Setiawan', 'no_telepon' => '082155667788', 'alamat' => 'Jl. Pemuda No. 88, Bogor'],
                'hewan'   => [['nama_hewan' => 'Max',    'jenis_hewan' => 'anjing', 'ras' => 'Siberian Husky',    'jenis_kelamin' => 'jantan', 'umur' => 4, 'berat' => 24]],
            ],
        ];

        foreach ($data as $item) {
            $customer = Customer::create($item['pemilik']);
            foreach ($item['hewan'] as $h) {
                Hewan::create(array_merge($h, ['customer_id' => $customer->id]));
            }
        }
    }
}