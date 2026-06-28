<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grooming;
use App\Models\PetHotel;
use App\Models\Customer;
use App\Models\User;
use Carbon\Carbon;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $sari = User::where('username', 'kasir_sari')->first();
        $dini = User::where('username', 'kasir_dini')->first();

        // Ambil semua customer
        $vania   = Customer::where('nama_pemilik', 'Vania Gabriella')->first();
        $budi    = Customer::where('nama_pemilik', 'Budi Santoso')->first();
        $rina    = Customer::where('nama_pemilik', 'Rina Marlina')->first();
        $andi    = Customer::where('nama_pemilik', 'Andi Wijaya')->first();
        $citra   = Customer::where('nama_pemilik', 'Citra Lestari')->first();
        $ahmad   = Customer::where('nama_pemilik', 'Ahmad Hidayat')->first();
        $dewi    = Customer::where('nama_pemilik', 'Dewi Sartika')->first();
        $eko     = Customer::where('nama_pemilik', 'Eko Prasetyo')->first();
        $fitri   = Customer::where('nama_pemilik', 'Fitriani')->first();
        $guntur  = Customer::where('nama_pemilik', 'Guntur Wibowo')->first();
        $indah   = Customer::where('nama_pemilik', 'Indah Permata')->first();
        $joko    = Customer::where('nama_pemilik', 'Joko Susilo')->first();
        $kartika = Customer::where('nama_pemilik', 'Kartika Putri')->first();
        $lukman  = Customer::where('nama_pemilik', 'Lukman Hakim')->first();
        $mega    = Customer::where('nama_pemilik', 'Mega Utami')->first();
        $nugroho = Customer::where('nama_pemilik', 'Nugroho Adi')->first();
        $olivia  = Customer::where('nama_pemilik', 'Olivia Wijaya')->first();
        $rizky   = Customer::where('nama_pemilik', 'Rizky Pratama')->first();
        $siti    = Customer::where('nama_pemilik', 'Siti Aminah')->first();
        $tommy   = Customer::where('nama_pemilik', 'Tommy Setiawan')->first();

        // Helper ambil hewan pertama
        $h = fn($c) => $c?->hewan()->first();

        $inv = 1; // counter invoice
        $mkInv = fn(&$inv, $tgl) => 'INV-' . Carbon::parse($tgl)->format('Ymd') . '-' . str_pad($inv++, 3, '0', STR_PAD_LEFT);

        // ════════════════════════════════════════════════
        // MEI 2026
        // ════════════════════════════════════════════════

        // --- 3 Mei ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-03'), 'customer_id' => $andi->id,    'hewan_id' => $h($andi)->id,    'kasir_id' => $sari->id, 'layanan' => ['Grooming'],         'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 50000,  'metode_bayar' => 'tunai', 'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-05-03 09:00:00', 'updated_at' => '2026-05-03 09:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-03'), 'customer_id' => $citra->id,   'hewan_id' => $h($citra)->id,   'kasir_id' => $dini->id, 'layanan' => ['Grooming','Kuku'],  'jenis_bulu' => 'short_hair', 'ukuran' => 'M',   'total_harga' => 95000,  'metode_bayar' => 'QRIS',  'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-05-03 10:30:00', 'updated_at' => '2026-05-03 10:30:00']);

        // --- 7 Mei ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-07'), 'customer_id' => $rina->id,    'hewan_id' => $h($rina)->id,    'kasir_id' => $sari->id, 'layanan' => ['Grooming','Telinga'],'jenis_bulu' => 'long_hair',  'ukuran' => 'S',   'total_harga' => 85000,  'metode_bayar' => 'BCA',   'status' => 'selesai', 'catatan' => 'Hewan sensitif',             'created_at' => '2026-05-07 09:15:00', 'updated_at' => '2026-05-07 09:15:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-07'), 'customer_id' => $ahmad->id,   'hewan_id' => $h($ahmad)->id,   'kasir_id' => $dini->id, 'layanan' => ['Cukur'],            'jenis_bulu' => 'long_hair',  'ukuran' => 'S',   'total_harga' => 50000,  'metode_bayar' => 'tunai', 'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-05-07 11:00:00', 'updated_at' => '2026-05-07 11:00:00']);

        // --- 10 Mei ---
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-05-10'), 'customer_id' => $eko->id,     'hewan_id' => $h($eko)->id,     'kasir_id' => $sari->id, 'kategori' => 'large',  'tgl_masuk' => '2026-05-10', 'tgl_keluar' => '2026-05-14', 'tarif_per_malam' => 150000, 'total_harga' => 600000, 'dp_dibayar' => 300000, 'metode_bayar_dp' => 'BCA',   'status_bayar' => 'lunas', 'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-05-10 08:30:00', 'updated_at' => '2026-05-10 08:30:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-10'), 'customer_id' => $dewi->id,    'hewan_id' => $h($dewi)->id,    'kasir_id' => $dini->id, 'layanan' => ['Mandi Kutu'],       'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 40000,  'metode_bayar' => 'tunai', 'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-05-10 13:00:00', 'updated_at' => '2026-05-10 13:00:00']);

        // --- 14 Mei ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-14'), 'customer_id' => $fitri->id,   'hewan_id' => $h($fitri)->id,   'kasir_id' => $sari->id, 'layanan' => ['Grooming','Sisip'], 'jenis_bulu' => 'short_hair', 'ukuran' => 'M',   'total_harga' => 105000, 'metode_bayar' => 'QRIS',  'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-05-14 09:45:00', 'updated_at' => '2026-05-14 09:45:00']);
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-05-14'), 'customer_id' => $joko->id,    'hewan_id' => $h($joko)->id,    'kasir_id' => $dini->id, 'kategori' => 'large',  'tgl_masuk' => '2026-05-14', 'tgl_keluar' => '2026-05-17', 'tarif_per_malam' => 150000, 'total_harga' => 450000, 'dp_dibayar' => 225000, 'metode_bayar_dp' => 'tunai', 'status_bayar' => 'lunas', 'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-05-14 10:00:00', 'updated_at' => '2026-05-14 10:00:00']);

        // --- 18 Mei ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-18'), 'customer_id' => $guntur->id,  'hewan_id' => $h($guntur)->id,  'kasir_id' => $sari->id, 'layanan' => ['Grooming'],         'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 50000,  'metode_bayar' => 'tunai', 'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-05-18 09:00:00', 'updated_at' => '2026-05-18 09:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-18'), 'customer_id' => $kartika->id, 'hewan_id' => $h($kartika)->id, 'kasir_id' => $dini->id, 'layanan' => ['Grooming','Kuku'],  'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 65000,  'metode_bayar' => 'QRIS',  'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-05-18 11:30:00', 'updated_at' => '2026-05-18 11:30:00']);
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-05-18'), 'customer_id' => $indah->id,   'hewan_id' => $h($indah)->id,   'kasir_id' => $sari->id, 'kategori' => 'small',  'tgl_masuk' => '2026-05-18', 'tgl_keluar' => '2026-05-21', 'tarif_per_malam' => 70000,  'total_harga' => 210000, 'dp_dibayar' => 105000, 'metode_bayar_dp' => 'QRIS',  'status_bayar' => 'lunas', 'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-05-18 14:00:00', 'updated_at' => '2026-05-18 14:00:00']);

        // --- 21 Mei ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-21'), 'customer_id' => $lukman->id,  'hewan_id' => $h($lukman)->id,  'kasir_id' => $dini->id, 'layanan' => ['Grooming','Telinga'],'jenis_bulu' => 'short_hair', 'ukuran' => 'M',   'total_harga' => 90000,  'metode_bayar' => 'BCA',   'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-05-21 10:00:00', 'updated_at' => '2026-05-21 10:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-21'), 'customer_id' => $mega->id,    'hewan_id' => $h($mega)->id,    'kasir_id' => $sari->id, 'layanan' => ['Grooming'],         'jenis_bulu' => 'long_hair',  'ukuran' => 'L',   'total_harga' => 140000, 'metode_bayar' => 'QRIS',  'status' => 'selesai', 'catatan' => 'Bulu panjang, minta rapi',   'created_at' => '2026-05-21 13:30:00', 'updated_at' => '2026-05-21 13:30:00']);

        // --- 25 Mei ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-25'), 'customer_id' => $nugroho->id, 'hewan_id' => $h($nugroho)->id, 'kasir_id' => $dini->id, 'layanan' => ['Cukur','Kuku'],     'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 45000,  'metode_bayar' => 'tunai', 'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-05-25 09:30:00', 'updated_at' => '2026-05-25 09:30:00']);
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-05-25'), 'customer_id' => $olivia->id,  'hewan_id' => $h($olivia)->id,  'kasir_id' => $sari->id, 'kategori' => 'small',  'tgl_masuk' => '2026-05-25', 'tgl_keluar' => '2026-05-28', 'tarif_per_malam' => 70000,  'total_harga' => 210000, 'dp_dibayar' => 105000, 'metode_bayar_dp' => 'BCA',   'status_bayar' => 'lunas', 'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-05-25 11:00:00', 'updated_at' => '2026-05-25 11:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-25'), 'customer_id' => $vania->id,   'hewan_id' => $h($vania)->id,   'kasir_id' => $sari->id, 'layanan' => ['Grooming','Kuku'],  'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 65000,  'metode_bayar' => 'QRIS',  'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-05-25 14:00:00', 'updated_at' => '2026-05-25 14:00:00']);

        // --- 28 Mei ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-28'), 'customer_id' => $rizky->id,   'hewan_id' => $h($rizky)->id,   'kasir_id' => $dini->id, 'layanan' => ['Grooming','Telinga'],'jenis_bulu' => 'short_hair', 'ukuran' => 'M',   'total_harga' => 90000,  'metode_bayar' => 'BCA',   'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-05-28 10:00:00', 'updated_at' => '2026-05-28 10:00:00']);
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-05-28'), 'customer_id' => $tommy->id,   'hewan_id' => $h($tommy)->id,   'kasir_id' => $sari->id, 'kategori' => 'large',  'tgl_masuk' => '2026-05-28', 'tgl_keluar' => '2026-06-02', 'tarif_per_malam' => 150000, 'total_harga' => 750000, 'dp_dibayar' => 375000, 'metode_bayar_dp' => 'QRIS',  'status_bayar' => 'lunas', 'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-05-28 13:00:00', 'updated_at' => '2026-05-28 13:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-05-28'), 'customer_id' => $siti->id,    'hewan_id' => $h($siti)->id,    'kasir_id' => $dini->id, 'layanan' => ['Grooming'],         'jenis_bulu' => 'long_hair',  'ukuran' => 'S',   'total_harga' => 70000,  'metode_bayar' => 'tunai', 'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-05-28 15:00:00', 'updated_at' => '2026-05-28 15:00:00']);

        // ════════════════════════════════════════════════
        // JUNI 2026
        // ════════════════════════════════════════════════

        // --- 2 Juni ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-02'), 'customer_id' => $budi->id,    'hewan_id' => $h($budi)->id,    'kasir_id' => $sari->id, 'layanan' => ['Mandi Kutu'],       'jenis_bulu' => 'long_hair',  'ukuran' => 'XXL', 'total_harga' => 180000, 'metode_bayar' => 'BCA',   'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-02 09:00:00', 'updated_at' => '2026-06-02 09:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-02'), 'customer_id' => $andi->id,    'hewan_id' => $h($andi)->id,    'kasir_id' => $dini->id, 'layanan' => ['Cukur','Sisip'],    'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 50000,  'metode_bayar' => 'tunai', 'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-02 11:00:00', 'updated_at' => '2026-06-02 11:00:00']);
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-06-02'), 'customer_id' => $citra->id,   'hewan_id' => $h($citra)->id,   'kasir_id' => $sari->id, 'kategori' => 'small',  'tgl_masuk' => '2026-06-02', 'tgl_keluar' => '2026-06-05', 'tarif_per_malam' => 70000,  'total_harga' => 210000, 'dp_dibayar' => 105000, 'metode_bayar_dp' => 'QRIS',  'status_bayar' => 'lunas', 'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-06-02 13:30:00', 'updated_at' => '2026-06-02 13:30:00']);

        // --- 5 Juni ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-05'), 'customer_id' => $ahmad->id,   'hewan_id' => $h($ahmad)->id,   'kasir_id' => $dini->id, 'layanan' => ['Grooming','Kuku'],  'jenis_bulu' => 'long_hair',  'ukuran' => 'S',   'total_harga' => 85000,  'metode_bayar' => 'QRIS',  'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-05 09:30:00', 'updated_at' => '2026-06-05 09:30:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-05'), 'customer_id' => $fitri->id,   'hewan_id' => $h($fitri)->id,   'kasir_id' => $sari->id, 'layanan' => ['Grooming'],         'jenis_bulu' => 'short_hair', 'ukuran' => 'M',   'total_harga' => 75000,  'metode_bayar' => 'tunai', 'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-05 14:00:00', 'updated_at' => '2026-06-05 14:00:00']);

        // --- 9 Juni ---
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-06-09'), 'customer_id' => $eko->id,     'hewan_id' => $h($eko)->id,     'kasir_id' => $dini->id, 'kategori' => 'large',  'tgl_masuk' => '2026-06-09', 'tgl_keluar' => '2026-06-12', 'tarif_per_malam' => 150000, 'total_harga' => 450000, 'dp_dibayar' => 225000, 'metode_bayar_dp' => 'BCA',   'status_bayar' => 'lunas', 'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-06-09 08:00:00', 'updated_at' => '2026-06-09 08:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-09'), 'customer_id' => $dewi->id,    'hewan_id' => $h($dewi)->id,    'kasir_id' => $sari->id, 'layanan' => ['Grooming','Telinga'],'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 65000,  'metode_bayar' => 'QRIS',  'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-09 10:00:00', 'updated_at' => '2026-06-09 10:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-09'), 'customer_id' => $mega->id,    'hewan_id' => $h($mega)->id,    'kasir_id' => $dini->id, 'layanan' => ['Grooming'],         'jenis_bulu' => 'long_hair',  'ukuran' => 'L',   'total_harga' => 140000, 'metode_bayar' => 'BCA',   'status' => 'selesai', 'catatan' => 'Minta potongan pendek',      'created_at' => '2026-06-09 13:00:00', 'updated_at' => '2026-06-09 13:00:00']);

        // --- 12 Juni ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-12'), 'customer_id' => $guntur->id,  'hewan_id' => $h($guntur)->id,  'kasir_id' => $sari->id, 'layanan' => ['Cukur','Kuku'],     'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 45000,  'metode_bayar' => 'tunai', 'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-12 09:00:00', 'updated_at' => '2026-06-12 09:00:00']);
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-06-12'), 'customer_id' => $lukman->id,  'hewan_id' => $h($lukman)->id,  'kasir_id' => $dini->id, 'kategori' => 'medium', 'tgl_masuk' => '2026-06-12', 'tgl_keluar' => '2026-06-15', 'tarif_per_malam' => 100000, 'total_harga' => 300000, 'dp_dibayar' => 150000, 'metode_bayar_dp' => 'tunai', 'status_bayar' => 'lunas', 'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-06-12 11:00:00', 'updated_at' => '2026-06-12 11:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-12'), 'customer_id' => $nugroho->id, 'hewan_id' => $h($nugroho)->id, 'kasir_id' => $sari->id, 'layanan' => ['Grooming'],         'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 50000,  'metode_bayar' => 'QRIS',  'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-12 14:30:00', 'updated_at' => '2026-06-12 14:30:00']);

        // --- 16 Juni ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-16'), 'customer_id' => $kartika->id, 'hewan_id' => $h($kartika)->id, 'kasir_id' => $dini->id, 'layanan' => ['Grooming','Sisip'], 'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 70000,  'metode_bayar' => 'BCA',   'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-16 09:00:00', 'updated_at' => '2026-06-16 09:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-16'), 'customer_id' => $siti->id,    'hewan_id' => $h($siti)->id,    'kasir_id' => $sari->id, 'layanan' => ['Grooming','Kuku'],  'jenis_bulu' => 'long_hair',  'ukuran' => 'S',   'total_harga' => 85000,  'metode_bayar' => 'QRIS',  'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-16 11:30:00', 'updated_at' => '2026-06-16 11:30:00']);
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-06-16'), 'customer_id' => $rizky->id,   'hewan_id' => $h($rizky)->id,   'kasir_id' => $dini->id, 'kategori' => 'medium', 'tgl_masuk' => '2026-06-16', 'tgl_keluar' => '2026-06-19', 'tarif_per_malam' => 100000, 'total_harga' => 300000, 'dp_dibayar' => 150000, 'metode_bayar_dp' => 'BCA',   'status_bayar' => 'lunas', 'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-06-16 14:00:00', 'updated_at' => '2026-06-16 14:00:00']);

        // --- 19 Juni ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-19'), 'customer_id' => $olivia->id,  'hewan_id' => $h($olivia)->id,  'kasir_id' => $sari->id, 'layanan' => ['Grooming'],         'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 50000,  'metode_bayar' => 'tunai', 'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-19 09:00:00', 'updated_at' => '2026-06-19 09:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-19'), 'customer_id' => $joko->id,    'hewan_id' => $h($joko)->id,    'kasir_id' => $dini->id, 'layanan' => ['Mandi Kutu'],       'jenis_bulu' => 'long_hair',  'ukuran' => 'XXL', 'total_harga' => 180000, 'metode_bayar' => 'BCA',   'status' => 'selesai', 'catatan' => 'Anjing besar, perlu 2 orang', 'created_at' => '2026-06-19 11:00:00', 'updated_at' => '2026-06-19 11:00:00']);
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-06-19'), 'customer_id' => $indah->id,   'hewan_id' => $h($indah)->id,   'kasir_id' => $sari->id, 'kategori' => 'small',  'tgl_masuk' => '2026-06-19', 'tgl_keluar' => '2026-06-22', 'tarif_per_malam' => 70000,  'total_harga' => 210000, 'dp_dibayar' => 105000, 'metode_bayar_dp' => 'QRIS',  'status_bayar' => 'lunas', 'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-06-19 13:00:00', 'updated_at' => '2026-06-19 13:00:00']);

        // --- 22 Juni ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-22'), 'customer_id' => $rina->id,    'hewan_id' => $h($rina)->id,    'kasir_id' => $dini->id, 'layanan' => ['Grooming','Telinga'],'jenis_bulu' => 'long_hair',  'ukuran' => 'S',   'total_harga' => 85000,  'metode_bayar' => 'tunai', 'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-22 10:00:00', 'updated_at' => '2026-06-22 10:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-22'), 'customer_id' => $tommy->id,   'hewan_id' => $h($tommy)->id,   'kasir_id' => $sari->id, 'layanan' => ['Mandi Kutu'],       'jenis_bulu' => 'short_hair', 'ukuran' => 'XL',  'total_harga' => 100000, 'metode_bayar' => 'QRIS',  'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-22 13:00:00', 'updated_at' => '2026-06-22 13:00:00']);
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-06-22'), 'customer_id' => $mega->id,    'hewan_id' => $h($mega)->id,    'kasir_id' => $dini->id, 'kategori' => 'large',  'tgl_masuk' => '2026-06-22', 'tgl_keluar' => '2026-06-26', 'tarif_per_malam' => 150000, 'total_harga' => 600000, 'dp_dibayar' => 300000, 'metode_bayar_dp' => 'BCA',   'status_bayar' => 'dp',    'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-06-22 15:00:00', 'updated_at' => '2026-06-22 15:00:00']);

        // --- 25 Juni (kemarin) ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-25'), 'customer_id' => $vania->id,   'hewan_id' => $h($vania)->id,   'kasir_id' => $sari->id, 'layanan' => ['Grooming','Kuku'],  'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 65000,  'metode_bayar' => 'QRIS',  'status' => 'selesai', 'catatan' => null,                          'created_at' => '2026-06-25 09:15:00', 'updated_at' => '2026-06-25 09:15:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-25'), 'customer_id' => $rina->id,    'hewan_id' => $h($rina)->id,    'kasir_id' => $sari->id, 'layanan' => ['Grooming','Telinga'],'jenis_bulu' => 'long_hair',  'ukuran' => 'S',   'total_harga' => 85000,  'metode_bayar' => 'tunai', 'status' => 'selesai', 'catatan' => 'Hewan sensitif di telinga',   'created_at' => '2026-06-25 10:30:00', 'updated_at' => '2026-06-25 10:30:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-25'), 'customer_id' => $budi->id,    'hewan_id' => $budi->hewan()->where('nama_hewan','Max')->first()->id,   'kasir_id' => $dini->id, 'layanan' => ['Cukur','Sisip'], 'jenis_bulu' => 'short_hair', 'ukuran' => 'M', 'total_harga' => 75000, 'metode_bayar' => 'BCA', 'status' => 'selesai', 'catatan' => null, 'created_at' => '2026-06-25 13:00:00', 'updated_at' => '2026-06-25 13:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-25'), 'customer_id' => $budi->id,    'hewan_id' => $budi->hewan()->where('nama_hewan','Buddy')->first()->id, 'kasir_id' => $dini->id, 'layanan' => ['Mandi Kutu'],   'jenis_bulu' => 'long_hair',  'ukuran' => 'XXL','total_harga' => 180000,'metode_bayar' => 'BCA', 'status' => 'selesai', 'catatan' => null, 'created_at' => '2026-06-25 15:45:00', 'updated_at' => '2026-06-25 15:45:00']);
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-06-25'), 'customer_id' => $vania->id,   'hewan_id' => $h($vania)->id,   'kasir_id' => $sari->id, 'kategori' => 'small',  'tgl_masuk' => '2026-06-25', 'tgl_keluar' => '2026-06-28', 'tarif_per_malam' => 70000,  'total_harga' => 210000, 'dp_dibayar' => 105000, 'metode_bayar_dp' => 'QRIS',  'status_bayar' => 'dp',    'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-06-25 11:00:00', 'updated_at' => '2026-06-25 11:00:00']);
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-06-25'), 'customer_id' => $budi->id,    'hewan_id' => $budi->hewan()->where('nama_hewan','Buddy')->first()->id, 'kasir_id' => $dini->id, 'kategori' => 'large', 'tgl_masuk' => '2026-06-25', 'tgl_keluar' => '2026-06-27', 'tarif_per_malam' => 150000, 'total_harga' => 300000, 'dp_dibayar' => 150000, 'metode_bayar_dp' => 'BCA', 'status_bayar' => 'dp', 'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-06-25 14:20:00', 'updated_at' => '2026-06-25 14:20:00']);

        // --- 26 Juni (hari ini) — status bervariasi menunggu/sedang ---
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-26'), 'customer_id' => $fitri->id,   'hewan_id' => $h($fitri)->id,   'kasir_id' => $sari->id, 'layanan' => ['Grooming','Kuku'],  'jenis_bulu' => 'short_hair', 'ukuran' => 'M',   'total_harga' => 95000,  'metode_bayar' => 'QRIS',  'status' => 'selesai',  'catatan' => null,                         'created_at' => '2026-06-26 09:00:00', 'updated_at' => '2026-06-26 09:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-26'), 'customer_id' => $guntur->id,  'hewan_id' => $h($guntur)->id,  'kasir_id' => $dini->id, 'layanan' => ['Cukur'],            'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 30000,  'metode_bayar' => 'tunai', 'status' => 'sedang',   'catatan' => null,                         'created_at' => '2026-06-26 10:00:00', 'updated_at' => '2026-06-26 10:00:00']);
        Grooming::create(['no_invoice' => $mkInv($inv,'2026-06-26'), 'customer_id' => $kartika->id, 'hewan_id' => $h($kartika)->id, 'kasir_id' => $sari->id, 'layanan' => ['Grooming'],         'jenis_bulu' => 'short_hair', 'ukuran' => 'S',   'total_harga' => 50000,  'metode_bayar' => 'BCA',   'status' => 'menunggu', 'catatan' => null,                         'created_at' => '2026-06-26 11:30:00', 'updated_at' => '2026-06-26 11:30:00']);
        PetHotel::create(['no_invoice' => $mkInv($inv,'2026-06-26'), 'customer_id' => $nugroho->id, 'hewan_id' => $h($nugroho)->id, 'kasir_id' => $dini->id, 'kategori' => 'small',  'tgl_masuk' => '2026-06-26', 'tgl_keluar' => '2026-06-29', 'tarif_per_malam' => 70000,  'total_harga' => 210000, 'dp_dibayar' => 105000, 'metode_bayar_dp' => 'tunai', 'status_bayar' => 'dp',    'sudah_vaksin' => true, 'sudah_ttd_surat' => true, 'dp_diterima' => true, 'created_at' => '2026-06-26 08:30:00', 'updated_at' => '2026-06-26 08:30:00']);
    }
}