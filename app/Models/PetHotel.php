<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetHotel extends Model
{
    protected $table = 'pet_hotel';

    protected $fillable = [
        'no_invoice', 'customer_id', 'hewan_id', 'kasir_id',
        'kategori', 'tgl_masuk', 'tgl_keluar',
        'tarif_per_malam', 'total_harga',
        'dp_dibayar', 'metode_bayar_dp', 'status_bayar',
        'sudah_vaksin', 'sudah_ttd_surat', 'dp_diterima',
    ];

    protected $casts = [
        'tgl_masuk'      => 'date',
        'tgl_keluar'     => 'date',
        'total_harga'    => 'float',
        'tarif_per_malam'=> 'float',
        'dp_dibayar'     => 'float',
        'sudah_vaksin'   => 'boolean',
        'sudah_ttd_surat'=> 'boolean',
        'dp_diterima'    => 'boolean',
    ];

    public function customer()  { return $this->belongsTo(Customer::class); }
    public function hewan()     { return $this->belongsTo(Hewan::class); }
    public function kasir()     { return $this->belongsTo(User::class, 'kasir_id'); }

    public function getJumlahHariAttribute(): int
    {
        return $this->tgl_masuk->diffInDays($this->tgl_keluar);
    }

    public function getSisaPembayaranAttribute(): float
    {
        return $this->total_harga - $this->dp_dibayar;
    }

    public static function generateNoInvoice(): string
    {
        $prefix = 'INV-' . now()->format('Ymd') . '-';
        $last   = static::where('no_invoice', 'like', $prefix . '%')
                        ->orderByDesc('no_invoice')
                        ->value('no_invoice');
        $urutan = $last ? (int) substr($last, -3) + 1 : 1;
        return $prefix . str_pad($urutan, 3, '0', STR_PAD_LEFT);
    }
}
