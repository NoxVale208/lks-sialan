<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penyewaans', function (Blueprint $table) {
            $table->id();

        $table->foreignId('pelanggan_id')
        ->constrained('pelanggans')
        ->cascadeOnDelete();

    $table->foreignId('kendaraan_id')
        ->constrained('kendaraans')
        ->cascadeOnDelete();

    $table->date('tanggal_sewa');
    $table->date('tanggal_kembali');
    $table->integer('total_biaya');
    $table->enum('status', ['disewa', 'selesai'])->default('disewa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyewaans');
    }
};
