<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['nama_pemilik', 'no_telepon', 'alamat'];

    public function hewan()
    {
        return $this->hasMany(Hewan::class);
    }

    public function grooming()
    {
        return $this->hasMany(Grooming::class);
    }

    public function petHotel()
    {
        return $this->hasMany(PetHotel::class);
    }

    // Gabungan semua transaksi (untuk riwayat di detail customer)
    public function totalTransaksi(): int
    {
        return $this->grooming()->count() + $this->petHotel()->count();
    }
}
