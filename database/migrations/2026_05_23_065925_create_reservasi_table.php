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
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pasien_id')
                  ->constrained('pasien')
                  ->onDelete('cascade');

            $table->foreignId('dokter_id')
                  ->constrained('dokter')
                  ->onDelete('cascade');

            $table->foreignId('layanan_id')
                  ->constrained('layanan')
                  ->onDelete('cascade');

            $table->date('tanggal_reservasi');
            $table->time('jam_reservasi');

            $table->text('keluhan');

            $table->enum('status', [
                'pending',
                'diterima',
                'selesai',
                'batal'
            ])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};