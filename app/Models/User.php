<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nama_lengkap',
        'username',
        'password',
        'role',
        'is_active',
        'must_change_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active'            => 'boolean',
        'must_change_password' => 'boolean',
    ];

    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    public function isSpv(): bool
    {
        return in_array($this->role, ['spv', 'admin']);
    }

    public function groomingTransaksi()
    {
        return $this->hasMany(Grooming::class, 'kasir_id');
    }

    public function petHotelTransaksi()
    {
        return $this->hasMany(PetHotel::class, 'kasir_id');
    }
}