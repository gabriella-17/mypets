<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grooming extends Model
{
    protected $table = 'grooming';

    protected $fillable = [
        'no_invoice', 'customer_id', 'hewan_id', 'kasir_id',
        'layanan', 'jenis_bulu', 'ukuran',
        'total_harga', 'metode_bayar', 'status', 'catatan',
    ];

    protected $casts = [
        'layanan'     => 'array',
        'total_harga' => 'float',
    ];

    public function customer()  { return $this->belongsTo(Customer::class); }
    public function hewan()     { return $this->belongsTo(Hewan::class); }
    public function kasir()     { return $this->belongsTo(User::class, 'kasir_id'); }

    public static function generateNoInvoice(): string
    {
        $prefix = 'INV-' . now()->format('Ymd') . '-';
        $last   = static::where('no_invoice', 'like', $prefix . '%')
                        ->orderByDesc('no_invoice')
                        ->value('no_invoice');
        $urutan = $last ? (int) substr($last, -3) + 1 : 1;
        return $prefix . str_pad($urutan, 3, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): array
    {
        return match($this->status) {
            'menunggu' => ['label' => 'Menunggu', 'class' => 'badge-warning'],
            'sedang'   => ['label' => 'Sedang',   'class' => 'badge-orange'],
            'selesai'  => ['label' => 'Selesai',  'class' => 'badge-success'],
            default    => ['label' => '-',         'class' => ''],
        };
    }
}