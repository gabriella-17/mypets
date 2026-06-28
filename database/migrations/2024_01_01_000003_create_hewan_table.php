<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hewan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->string('nama_hewan');
            $table->enum('jenis_hewan', ['kucing', 'anjing']);
            $table->string('ras')->nullable();
            $table->enum('jenis_kelamin', ['jantan', 'betina']);
            $table->integer('umur')->nullable(); // dalam tahun
            $table->decimal('berat', 5, 2); // dalam kg - penting untuk kategori harga
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hewan');
    }
};
