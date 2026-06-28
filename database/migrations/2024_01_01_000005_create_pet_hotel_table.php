<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pet_hotel', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice')->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('hewan_id')->constrained('hewan');
            $table->foreignId('kasir_id')->constrained('users');
            $table->enum('kategori', ['small', 'medium', 'large']); // berdasarkan berat hewan
            $table->date('tgl_masuk');
            $table->date('tgl_keluar');
            $table->integer('jumlah_hari')->virtualAs('DATEDIFF(tgl_keluar, tgl_masuk)');
            $table->decimal('tarif_per_malam', 12, 2);
            $table->decimal('total_harga', 12, 2);
            $table->decimal('dp_dibayar', 12, 2)->default(0);
            $table->enum('metode_bayar_dp', ['BCA', 'QRIS', 'tunai'])->nullable();
            $table->enum('status_bayar', ['dp', 'lunas'])->default('dp');
            // Syarat penitipan
            $table->boolean('sudah_vaksin')->default(false);
            $table->boolean('sudah_ttd_surat')->default(false);
            $table->boolean('dp_diterima')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pet_hotel');
    }
};
