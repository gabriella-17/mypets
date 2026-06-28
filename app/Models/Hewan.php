<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    protected $table = 'hewan';

    protected $fillable = [
        'customer_id',
        'nama_hewan',
        'jenis_hewan',
        'ras',
        'jenis_kelamin',
        'umur',
        'berat',
    ];

    protected $casts = [
        'berat' => 'float',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function grooming()
    {
        return $this->hasMany(Grooming::class);
    }

    public function petHotel()
    {
        return $this->hasMany(PetHotel::class);
    }

    /**
     * Tentukan kategori ukuran berdasarkan berat (untuk harga otomatis)
     * S: 1-4kg | M: 4-8kg | L: 8-15kg | XL: 15-25kg | XXL: >25kg
     */
    public function getKategoriUkuranAttribute(): string
    {
        if ($this->berat <= 4)  return 'S';
        if ($this->berat <= 8)  return 'M';
        if ($this->berat <= 15) return 'L';
        if ($this->berat <= 25) return 'XL';
        return 'XXL';
    }

    /**
     * Kategori pet hotel berdasarkan berat
     * Small: 1-8kg | Medium: 8-15kg | Large: >15kg
     */
    public function getKategoriHotelAttribute(): string
    {
        if ($this->berat <= 8)  return 'small';
        if ($this->berat <= 15) return 'medium';
        return 'large';
    }
}
