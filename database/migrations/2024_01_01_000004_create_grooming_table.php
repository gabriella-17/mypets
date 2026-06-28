<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grooming', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice')->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('hewan_id')->constrained('hewan');
            $table->foreignId('kasir_id')->constrained('users'); // siapa yang input
            $table->json('layanan'); // bisa lebih dari 1 layanan: ['grooming','kuku','telinga']
            $table->enum('jenis_bulu', ['short_hair', 'long_hair'])->nullable();
            $table->enum('ukuran', ['S', 'M', 'L', 'XL', 'XXL'])->nullable();
            $table->decimal('total_harga', 12, 2);
            $table->enum('metode_bayar', ['BCA', 'QRIS', 'tunai']);
            $table->enum('status', ['menunggu', 'sedang', 'selesai'])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grooming');
    }
};
