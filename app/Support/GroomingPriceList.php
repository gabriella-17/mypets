<?php

namespace App\Support;

class GroomingPriceList
{
    /**
     * Price list ini HARUS selalu sama dengan tabel `harga` di
     * resources/views/kasir/grooming/create.blade.php (script hitungHarga()).
     * Dipakai untuk merekonstruksi rincian harga per-item di Invoice,
     * karena tabel `grooming` hanya menyimpan total_harga gabungan.
     */
    protected static array $harga = [
        'Grooming' => ['S' => 50000, 'M' => 75000, 'L' => 100000, 'XL' => 130000, 'XXL' => 160000],
        'Cukur' => ['S' => 30000, 'M' => 45000, 'L' => 60000, 'XL' => 80000, 'XXL' => 100000],
        'Mandi Kutu' => ['S' => 40000, 'M' => 60000, 'L' => 80000, 'XL' => 100000, 'XXL' => 120000],
        'Sisip' => ['S' => 20000, 'M' => 30000, 'L' => 40000, 'XL' => 50000, 'XXL' => 60000],
        'Kuku' => ['S' => 15000, 'M' => 20000, 'L' => 25000, 'XL' => 30000, 'XXL' => 35000],
        'Telinga' => ['S' => 15000, 'M' => 20000, 'L' => 25000, 'XL' => 30000, 'XXL' => 35000],
    ];

    protected static array $longHairAdd = [
        'S' => 20000, 'M' => 30000, 'L' => 40000, 'XL' => 50000, 'XXL' => 60000,
    ];

    public static function hargaLayanan(string $layanan, ?string $ukuran): ?int
    {
        if (! $ukuran) {
            return null;
        }

        return self::$harga[$layanan][$ukuran] ?? null;
    }

    public static function biayaLongHair(?string $ukuran): ?int
    {
        if (! $ukuran) {
            return null;
        }

        return self::$longHairAdd[$ukuran] ?? null;
    }

    /**
     * Mapping nama layanan teknis -> nama tampilan di invoice (lebih natural, sesuai wireframe).
     */
    protected static array $namaTampilan = [
        'Kuku' => 'Gunting Kuku',
        'Telinga' => 'Bersihkan Telinga',
        'Sisip' => 'Sisip',
        'Cukur' => 'Cukur',
        'Mandi Kutu' => 'Mandi Kutu',
    ];

    /**
     * Rekonstruksi rincian per-item dari daftar layanan + ukuran + jenis bulu.
     * Mengembalikan array of ['nama' => ..., 'deskripsi' => ..., 'harga' => int|null].
     * Item "Long Hair (tambahan bulu panjang)" hanya ditambahkan sekali, bukan per layanan,
     * mengikuti logic hitungHarga() di grooming/create.blade.php.
     */
    public static function rincian(array $layananList, ?string $ukuran, ?string $jenisBulu): array
    {
        $items = [];

        foreach ($layananList as $layanan) {
            $harga = self::hargaLayanan($layanan, $ukuran);
            $isGrooming = $layanan === 'Grooming';
            $items[] = [
                'nama' => $isGrooming ? "Grooming {$ukuran}" : (self::$namaTampilan[$layanan] ?? $layanan),
                'deskripsi' => self::deskripsi($ukuran, $jenisBulu, $isGrooming),
                'harga' => $harga,
            ];
        }

        if ($jenisBulu === 'long_hair') {
            $tambahan = self::biayaLongHair($ukuran);
            if ($tambahan) {
                $items[] = [
                    'nama' => 'Tambahan Long Hair',
                    'deskripsi' => "Ukuran {$ukuran}",
                    'harga' => $tambahan,
                ];
            }
        }

        return $items;
    }

    protected static function deskripsi(?string $ukuran, ?string $jenisBulu, bool $sertakanJenisBulu): string
    {
        $parts = [];

        if ($jenisBulu && $sertakanJenisBulu) {
            $parts[] = $jenisBulu === 'long_hair' ? 'Long Hair — Bulu tebal' : 'Short Hair — Bulu tipis';
        } elseif ($ukuran) {
            $parts[] = self::ukuranLabel($ukuran);
        }

        return $parts ? implode(' — ', $parts) : ($ukuran ? self::ukuranLabel($ukuran) : '-');
    }

    protected static function ukuranLabel(string $ukuran): string
    {
        return match ($ukuran) {
            'S' => 'Small',
            'M' => 'Small / Medium',
            'L' => 'Medium / Large',
            'XL' => 'Large',
            'XXL' => 'Extra Large',
            default => $ukuran,
        };
    }
}
